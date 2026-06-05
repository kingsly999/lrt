<?php
require_once "Database/clsuser.php";

$obj = new user();
$mysqli = $obj->getConnection();

// Get invoice and user IDs from URL
$ind = $_GET['ino'] ?? 0;
$userid = $_GET['userid'] ?? 0;

// Fetch invoice
$stmt = $mysqli->prepare("SELECT * FROM add_invoice WHERE invoice_no=?");
$stmt->bind_param("i", $ind);
$stmt->execute();
$result = $stmt->get_result();
$invoice = $result->fetch_assoc();

if (!$invoice)
    die("Invoice not found.");

$id = $invoice['id'];
$inno = $invoice['invoice_no'];
$lno = strtoupper($invoice['lorry_no']);
$dname = strtoupper($invoice['driver_name']);
$dphone = $invoice['driver_phone'];
$to = $invoice['tocity'];
$from = $invoice['fromcity'];
$cid = $invoice['city_id'];
$code = $invoice['code'];
$date = $invoice['date'];
$freight = $invoice['freight_charges'];
$freight_balance = $invoice['freight_balance'];
$advance = $invoice['advance_given'];
$forward = $invoice['forward_freight'];

// Get subcities
$sub_stmt = $mysqli->prepare("SELECT sub_city FROM city WHERE main_city=?");
$sub_stmt->bind_param("i", $cid);
$sub_stmt->execute();
$sub_res = $sub_stmt->get_result();
$subc = $sub_res->fetch_assoc();
$subcity = !empty($subc['sub_city']) ? explode(",", $subc['sub_city']) : [];

// Fetch ALL assigned stocks for this invoice (no city filtering — assign_stock already controls which LRs belong here)
$sql_query = "SELECT stock.*, cd.client_name AS consignorname, cd.client_city AS consignorcity,
    cdd.client_name AS consigneename, cdd.client_city AS consigneecity, stock.pay_type AS pay
    FROM stock
    LEFT JOIN client_details cd  ON stock.consignor_id = cd.id
    LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
    WHERE stock.id IN (SELECT stock_id FROM assign_stock WHERE invoice_id=?)
    AND stock.code=?
    ORDER BY stock.stock_num ASC";

$stmt_stock = $mysqli->prepare($sql_query);
$stmt_stock->bind_param("is", $id, $code);
$stmt_stock->execute();
$stock_result = $stmt_stock->get_result();
$stocks = $stock_result->fetch_all(MYSQLI_ASSOC);

// Stock to pay
$stocktopay = $obj->gettopaystock($id, $code);
$paydetails = $stocktopay[0] ?? ['topay' => 0]; // fix TypeError

// Forward freight
$stockforwardfreight = $obj->gettoforwardfreight($id);
$forwardfreight = $stockforwardfreight[0] ?? ['topay' => 0];
$forwardfreightpercent = ($forwardfreight['topay'] * 25) / 100;

// Admin details
$admin_stmt = $mysqli->prepare("SELECT * FROM admin WHERE code=? LIMIT 1");
$admin_stmt->bind_param("s", $code);
$admin_stmt->execute();
$admin_res = $admin_stmt->get_result();
$adminuserdetails = $admin_res->fetch_assoc();

if (!$adminuserdetails) {
    die("Admin details not found in DB for code: " . htmlspecialchars($code));
}
// $admin_stmt = $mysqli->prepare("SELECT * FROM admin WHERE id=?");
// $admin_stmt->bind_param("i", $userid);
// $admin_stmt->execute();
// $admin_res = $admin_stmt->get_result();
// $adminuserdetails = $admin_res->fetch_assoc();


// Format invoice date
$dat = date('d-m-Y', strtotime($date));
?>

<head>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.min.css">
    <script>
        window.onload = function () { window.print(); }
    </script>
</head>

<body>
    <div class="col-lg-5 col-xl-5 col-md-5 col-5 float-left p-2" style="height: 120px;">
        <img src="images/LRT-Print-Logo.jpg" hspace=10 align="left">
        <b style="font-size:30px;">LRT Logistics</b><br>
        <?= htmlspecialchars($adminuserdetails['company_address']) ?><br>
        Phone: <?= htmlspecialchars($adminuserdetails['company_phone']) ?>

    </div>
    <div class="col-lg-7 col-xl-7 col-md-7 col-7 float-left p-2" style="height: 120px;">
        <table width="100%" cellspacing="2" cellpadding="2">
            <tr>
                <td width="20%" style="line-height: 30px; text-align:right;">
                    Invoice:<br>Lorry:<br>Date:
                </td>
                <td width="20%" style="line-height: 30px; font-weight: bold; text-transform:uppercase;">
                    <?= htmlspecialchars($inno) ?><br><?= htmlspecialchars($lno) ?><br><?= $dat ?>
                </td>
                <td width="30%" style="line-height: 30px; text-align:right;">
                    Driver Name:<br> Phone Number:<br>From-To:
                </td>
                <td width="30%" style="line-height: 30px; font-weight: bold;">
                    <b style="text-transform:uppercase;"><?= htmlspecialchars($dname) ?></b><br>
                    <?= htmlspecialchars($dphone) ?><br>
                    <?= htmlspecialchars($from) ?> - <?= htmlspecialchars($to) ?>
                </td>
            </tr>
        </table>
    </div>

    <div class="col-lg-12 col-xl-12 col-md-12 col-12 pl-12 p-2 float-left" style="border-top: 1px #666 solid;">
        <div class="col-lg-2 col-xl-2 col-md-2 col-2 pl-4 p-2 float-left">Total LRs<br>
            <b><?= count($stocks) ?></b>
        </div>
        <div class="col-lg-2 col-xl-2 col-md-2 col-2 pl-4 p-2 float-left">Collection (To Pay)<br />
            <b><?= htmlspecialchars($paydetails['topay']) ?></b>
        </div>
        <div class="col-lg-2 col-xl-2 col-md-2 col-2 pl-4 p-2 float-left">Lorry Freight<br />
            <b><?= htmlspecialchars($freight) ?></b>
        </div>
        <div class="col-lg-2 col-xl-2 col-md-2 col-2 pl-4 p-2 float-left">Lorry Advance<br />
            <b><?= htmlspecialchars($advance) ?></b>
        </div>
        <div class="col-lg-2 col-xl-2 col-md-2 col-2 pl-4 p-2 float-left">Lorry Balance<br />
            <b><?= htmlspecialchars($freight_balance) ?></b>
        </div>
        <div class="col-lg-2 col-xl-2 col-md-2 col-2 pl-4 p-2 float-left">Forward Freight<br />
            <b><?= htmlspecialchars($forward) ?></b>
        </div>
    </div>

    <div class="col-lg-12 col-xl-12 col-md-12 col-12 pl-12 p-1 float-left">
        <table align="center" class="table" style="width: 94% !important;">
            <tr>
                <th width="13%" style="padding: .40rem !important;">LR # / Date</th>
                <th width="28%" style="padding: .40rem !important;">Consignor Details</th>
                <th width="28%" style="padding: .40rem !important;">Consignee Details</th>
                <th width="5%" style="padding: .40rem !important;">Item</th>
                <th width="12%" style="padding: .40rem !important;">E-Way Bill</th>
                <th width="5%" style="text-align:right; padding: .40rem !important;">Amount</th>
                <th width="10%" style="text-align:right; padding: .40rem !important;">Pay</th>
            </tr>

            <?php if (empty($stocks)): ?>
                <tr>
                    <td align="center" colspan="7">No Stock Pending</td>
                </tr>
            <?php else: ?>
                <?php foreach ($stocks as $val):
                    $date_stock = date('d-m-Y', strtotime($val['created_on']));
                    $pay_text = match ($val['pay']) {
                        1 => 'To Pay',
                        2 => 'Paid',
                        3 => 'A/C',
                        default => 'Unknown'
                    };
                    $consignorcity = mysqli_fetch_assoc($obj->selectcity($val['consignorcity']));
                    $consigneecity = mysqli_fetch_assoc($obj->selectcity($val['consigneecity']));
                    $itemCount = array_sum(explode("~~~~", $val['desc_no_of_items']));
                    ?>
                    <tr>
                        <td style="padding: .40rem !important;"><?= $val['stock_num'] ?> /<br><?= $date_stock ?></td>
                        <td style="padding: .40rem !important;">
                            <b><?= htmlspecialchars($val['consignorname']) ?></b><br /><i><?= htmlspecialchars($consignorcity['city']) ?></i>
                        </td>
                        <td style="padding: .40rem !important;">
                            <b><?= htmlspecialchars($val['consigneename']) ?></b><br /><i><?= htmlspecialchars($consigneecity['city']) ?></i>
                        </td>
                        <td style="padding: .40rem !important;"><b><?= $itemCount ?></b></td>
                        <td style="padding: .40rem !important;"><?= htmlspecialchars($val['eway_bill']) ?></td>
                        <td style="padding: .40rem !important; text-align:right;"><?= htmlspecialchars($val['total']) ?></td>
                        <td style="text-align:right; padding: .40rem !important;"><?= $pay_text ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</body>

</html>