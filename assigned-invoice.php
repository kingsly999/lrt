<?php
extract($_REQUEST);

require_once "header.php";
$obj = new user();

if(!isset($_SESSION['admin'])){
    header('Location:index.php');
    exit;
}

// Use mysqli connection via a public getter in user class
$mysqli = $obj->getConnection();

// Fetch stock data
$stock = $obj->getinstocks($id);
$stocktopay = $obj->gettopaystock($id);
$paydetails = !empty($stocktopay) ? $stocktopay[0] : ['topay' => 0];

$stockforwardfreight = $obj->gettoforwardfreight($id);
$forwardfreight = !empty($stockforwardfreight) ? $stockforwardfreight[0] : ['topay' => 0];
$forwardfreightpercent = ($forwardfreight['topay']*25)/100;

// Fetch invoice details safely
$stmt = $mysqli->prepare("SELECT * FROM add_invoice WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$invoice = $result->fetch_assoc();
$inno = $invoice['invoice_no'];
$lno = strtoupper($invoice['lorry_no']);
$dname = strtoupper($invoice['driver_name']);
$dphone = $invoice['driver_phone'];
$to = $invoice['tocity'];
$from = $invoice['fromcity'];
$cid = $invoice['city_id'];
$code = $invoice['code'];
$freight = $invoice['freight_charges'];
$freight_balance = $invoice['freight_balance'];
$advance = $invoice['advance_given'];

// Get subcities
$sub_stmt = $mysqli->prepare("SELECT sub_city FROM city WHERE id=?");
$sub_stmt->bind_param("i", $cid);
$sub_stmt->execute();
$sub_res = $sub_stmt->get_result();
$subc = $sub_res->fetch_assoc();
$subcity = explode(",", $subc['sub_city']);

// Forward freight calculation
$forward_query = "SELECT CONVERT((SUM(stock.amount))/4, UNSIGNED) AS total 
    FROM stock 
    LEFT JOIN client_details cd ON stock.consignor_id=cd.id 
    LEFT JOIN client_details cdd ON stock.consignee_id=cdd.id 
    WHERE stock.id IN (SELECT stock_id FROM assign_stock WHERE invoice_id=?) 
    AND stock.pay_type='1' 
    AND cdd.client_city IN ('".implode("','",$subcity)."') 
    AND stock.code=? 
    ORDER BY stock.stock_num DESC";
$f_stmt = $mysqli->prepare($forward_query);
$f_stmt->bind_param("is", $id, $code);
$f_stmt->execute();
$f_res = $f_stmt->get_result();
$forwar = $f_res->fetch_assoc();
$forward = $forwar['total'];

// Delete stock if requested
if(isset($del, $id)){
    $obj->delete_invoice_stock($del, $id);
}

// Add extra invoice (Print LR)
if(isset($addextra)){
    $obj->addinvoicee($inno);
}

?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
.invoiceli { background-color: #663399; }
.invoice { color: yellow !important; font-weight: bold !important; }
.textbox { width: 100% !important; padding: 5px; }
.button { padding: 5px 10px; background-color: #663399; color: #fff; border: none; cursor: pointer; }
</style>

<div class="wraper" style="width:100%;">
    <div class="col-sm-12"><br>
        <b class="pl-4">Invoice Number: </b><?= htmlspecialchars($inno) ?>
        <b class="pl-4">Lorry Number: </b><?= htmlspecialchars($lno) ?>
        <b class="pl-4">Driver Name: </b><?= htmlspecialchars($dname) ?>
        <b class="pl-4">Driver Phone No: </b><?= htmlspecialchars($dphone) ?>
        <b class="pl-4">From </b><?= htmlspecialchars($from) ?> <b class="p-2"> - </b><?= htmlspecialchars($to) ?>
    </div>

    <div class="w-100 float-left px-2"><br>
        <form action="" method="post" target="_blank">
            <div class="col-lg-2 col-xl-2 col-md-4 col-6 pl-4 p-2 float-left">
                Collection (To Pay)<br/>
                <input type="text" name="to_pay" class="textbox" required value="<?= $paydetails['topay'] ?>" readonly />
            </div>

            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
                Lorry Freight<br/>
                <input type="text" name="fcharges" class="textbox freight_charge" required value="<?= $freight ?>" onkeyup="freightchargefun()" />
            </div>

            <div class="col-lg-2 col-xl-2 col-md-4 col-6 pl-4 p-2 float-left">
                Lorry Advance<br/>
                <input type="text" name="adv_given" class="textbox freight_advance" required value="<?= $advance ?>" onkeyup="freightadvancefun()" />
            </div>

            <div class="col-lg-2 col-xl-2 col-md-4 col-6 pl-4 p-2 float-left">
                Lorry Balance<br/>
                <input type="text" name="freight_balance" class="textbox" id="freight_balance_id" required value="<?= $freight_balance ?>" readonly />
            </div>

            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
                Forward Freight<br/>
                <input type="text" name="forwardfreight" class="textbox" value="<?= $forwardfreightpercent ?: 0 ?>" readonly />
            </div>

            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left"><br>
                <input type="submit" name="addextra" value="Print LR" class="button" />
            </div>
        </form>
    </div>

    <div id="stockdetailAssign" class="w-100 float-left p-2 py-2">
        <table class="table table-striped">
            <tr>
                <th width="3%">#</th>
                <th width="5%">Edit</th>
                <th width="15%">LR # / Stock Date</th>
                <th>Consignor Details</th>
                <th>Consignee Details</th>
                <th width="5%">Item</th>
                <th width="10%">E-Way Bill #</th>
                <th width="5%">Amount</th>
                <th width="5%">Payment</th>
            </tr>

            <?php
            $count = count($stock);
            if ($count > 0) {
                $k = 1;
                foreach ($stock as $val) {
                    $date = date('d-m-Y', strtotime($val['created_on']));
                    $pay = match((int)$val['pay']) {
                        1 => 'To Pay',
                        2 => 'Paid',
                        3 => 'A/C',
                        default => 'Unknown'
                    };
                    $consignorcity_res = $obj->selectcity($val['consignorcity']);
                    $consignorcity = $consignorcity_res ? mysqli_fetch_assoc($consignorcity_res) : ['city'=>''];
                    
                    $consigneecity_res = $obj->selectcity($val['consigneecity']);
                    $consigneecity = $consigneecity_res ? mysqli_fetch_assoc($consigneecity_res) : ['city'=>''];
                    
                    $itemCount = array_sum(explode("~~~~", $val['desc_no_of_items']));
            ?>
            <tr>
                <td><?= $k ?></td>
                <td align="center">
                    <a href="assigned-invoice.php?id=<?= $id ?>&del=<?= $val['id'] ?>" onclick="return confirm('Are you sure want to delete?')">
                        <i class="fa fa-close" style="font-size:20px;color:red"></i>
                    </a>
                </td>
                <td><?= htmlspecialchars($val['stock_num']) ?> / <?= $date ?></td>
                <td><b><?= htmlspecialchars($val['consignorname']) ?></b><br/><i><?= htmlspecialchars($consignorcity['city'] ?? '') ?></i></td>
                <td><b><?= htmlspecialchars($val['consigneename']) ?></b><br/><i><?= htmlspecialchars($consigneecity['city'] ?? '') ?></i></td>
                <td><b><?= $itemCount ?></b></td>
                <td><?= htmlspecialchars($val['eway_bill']) ?></td>
                <td align="right"><?= htmlspecialchars($val['total']) ?></td>
                <td align="center"><?= $pay ?></td>
            </tr>
            <?php
                    $k++;
                }
            } else {
            ?>
                <tr><td colspan="9" align="center">No stocks assigned.</td></tr>
            <?php
            }
            ?>
        </table>
    </div>
</div>

<script>
function freightchargefun(){
    let freight_charge = parseFloat(document.querySelector(".freight_charge").value) || 0;
    let freight_advance = parseFloat(document.querySelector(".freight_advance").value) || 0;
    document.getElementById("freight_balance_id").value = (freight_charge - freight_advance).toFixed(2);
}

function freightadvancefun(){
    freightchargefun(); // Same logic
}
</script>
</body>
</html>
