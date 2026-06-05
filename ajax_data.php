<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once "Database/clsuser.php";

$obj = new user();
$objj = new user();
extract($_REQUEST);

// Get mysqli connection from the user object
$conn = $obj->getConnection();

if ($action == 'getstockdate') {
    $lorry = $obj->getlorrybydate($date);
    $stock = $obj->getstockbydate($date);
    ?>

    <table class="table table-striped">
        <tr>
            <th>LR #</th>
            <th>Consignor Details</th>
            <th>Consignee Details</th>
            <th>Weight</th>
            <th>E-Way Bill #</th>
            <th>Amount</th>
            <th>Move Stock</th>
        </tr>
        <?php while ($val = mysqli_fetch_assoc($stock)) { ?>

            <tr>
                <td>
                    <?php echo htmlspecialchars($val['stock_num']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($val['consignorname']); ?><br />
                    <?php echo htmlspecialchars($val['consignoraddress']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($val['consigneename']); ?><br />
                    <?php echo htmlspecialchars($val['consigneeaddress']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($val['weight']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($val['eway_bill']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($val['amount']); ?>
                </td>
                <td>
                    <form method="post" action="assign-stock.php">
                        <input type="hidden" name="date" id="hiddate" value="" />
                        <input type="hidden" name="stock" value="<?php echo htmlspecialchars($val['id']); ?>">
                        <select name="lorry" id="lorryAssign" REQUIRED>
                            <option value="">Select Lorry</option>
                            <?php foreach ($lorry as $key => $val_lorry) {
                                echo "<option value=\"" . htmlspecialchars($key) . "\">" . htmlspecialchars($val_lorry) . "</option>";
                            } ?>
                        </select>
                        <input type="submit" name="assignstock" class="button p-1" value="Assign" />
                    </form>
                </td>
            </tr>

        <?php } ?>
    </table>
    <?php
}

if ($action == 'getlorrydet') {
    $lorry = $obj->getlorrydet2($id);
    ?>
    <div class="w-100 float-left">

        <table class="table table-striped">
            <tr>
                <th>lorry no</th>
                <th>Driver Name</th>
                <th>Driver phone</th>
                <th>From </th>
                <th>To</th>
            </tr>
            <?php while ($val = mysqli_fetch_assoc($lorry)) { ?>

                <tr>
                    <td>
                        <?php echo htmlspecialchars($val['lorry_no']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['driver_name']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['driver_phone']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['from']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['to']); ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
<?php }

if ($action == 'citystatus') {
    $city = $obj->citylist($fromdate, $todate, $deliverystatus);
    ?>
    City<br />
    <select name="city" id="city" onchange="citystock()" class="select2" style="width:95%;height:45px!important">
        <option value="0">Select city</option>
        <?php while ($val = mysqli_fetch_assoc($city)) { ?>
            <option value="<?php echo htmlspecialchars($val['client_city']); ?>">
                <?php echo ucfirst(htmlspecialchars($val['client_city'])); ?>
            </option>
        <?php } ?>
    </select>

<?php }

if ($action == 'getlorrydate') {
    $am = 0;
    $sql = $obj->getlorrybydate($date);
    $str = array();

    foreach ($sql as $key => $val) {
        $str[] = $key . "~~~" . $val;
    }

    echo json_encode($str);
}

if ($action == 'getstockdetailsAssign') {
    $sql = $obj->getstockbyid($id);
    $row = mysqli_fetch_row($sql);
    $consigorname = $row[0];
    $consigeename = $row[1];
    $amount = $row[2];
    $weight = $row[3];
    $result = $row[0] . '~~~' . $row[1] . '~~~' . $row[2] . '~~~' . $row[3];
    echo json_encode($result);
}

if ($action == 'getlorrystatus') {
    $sql = $obj->getlorrystatusbyid($id);
    $sqlcity = $obj->getlorrystatusbyid($id);
    $sqll = $obj->getlorrystatusbyidcity($id);
    $sql2 = $obj->getlorrybyid($id);
    $cityname = $obj->getlorryorder($id);
    $cityorder = mysqli_fetch_assoc($cityname);

    $citiesvalue = explode(",", $cityorder['sequence']);
    $lr = $id;
    ?>
    <div class="w-100 float-left " id="lorrystockdata">
        <div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left"><b>
                <?php echo htmlspecialchars($sql2['from']); ?> -
                <?php echo htmlspecialchars($sql2['to']); ?>
            </b></div>
        <div class="col-lg-9 col-xl-9 col-md-6 col-12 p-2 float-left">Driver: <b>
                <?php echo htmlspecialchars($sql2['driver_name']); ?> - <i>(
                    <?php echo htmlspecialchars($sql2['driver_phone']); ?>)
                </i>
            </b></div>
        <?php
        $city = array();
        while ($val = mysqli_fetch_assoc($sqlcity)) {
            $city[] = $val['city'];
        }

        $city = array_unique($city);
        $cities = array_values($city);
        $cit = array_values($city);

        $cityname = implode(",", $cities);
        echo '<form method="post">';
        for ($i = 0; $i < count($cities); $i++) {
            echo '<div style="width:100%;float:left;"><div style="width:20%;float:left;">' . htmlspecialchars($cities[$i]) . '<input type="hidden" name="citiesname[]" value="' . htmlspecialchars($cities[$i]) . '" /></div><div style="width:30%;float:left;"><input type="text" name="orderbox[]" value=""  /></div></div><br/>';
        }

        $open = '';
        $close = '';
        if ($cityorder['status'] == 0) {
            $open = 'checked';
        } else {
            $close = 'checked';
        }
        echo '<input type="hidden" name="lorryid" value="' . htmlspecialchars($id) . '" /><input type="radio" style="margin-left:20%;" name="status" value="0" ' . $open . ' >&nbsp;Open&nbsp;<input type="radio" name="status" value="1" ' . $close . ' >&nbsp;Close<br/><input type="submit" name="arrange" value="submit"/></form>';
        ?>
    </div>
<?php }

if ($action == 'getlorrydetailsbydate') {
    $lorry = $obj->getlorrydetailsbydate($date);
    ?>
    <table class="table table-striped">
        <tr>
            <th>Lorry #</th>
            <th>Driver Name</th>
            <th>Driver Phone</th>
            <th>From</th>
            <th>To</th>
        </tr>
        <?php
        $count = mysqli_num_rows($lorry);
        if (!$count) { ?>
            <tr>
                <td align="center" colspan="5">No Lorry added for this date!</td>
            </tr>
        <?php } else {
            while ($val = mysqli_fetch_assoc($lorry)) { ?>
                <tr>
                    <td>
                        <?php echo htmlspecialchars($val['lorry_no']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['driver_name']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['driver_phone']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['from']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['to']); ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php }
}

if ($action == 'getinvoicebydate') {
    $invoice = $obj->getinvoicebydate($date); ?>
    <table class="table table-striped">
        <tr>
            <th>Invoice #</th>
            <th>Lorry #</th>
            <th>Driver Name</th>
            <th>Driver Phone</th>
            <th>From</th>
            <th>To</th>
            <th></th>
        </tr>
        <?php
        $count = mysqli_num_rows($invoice);
        if (!$count) { ?>
            <tr>
                <td align="center" colspan="5">No Invoice added for this date!</td>
            </tr>
        <?php } else {
            while ($val = mysqli_fetch_assoc($invoice)) { ?>
                <tr>
                    <td>
                        <?php echo htmlspecialchars($val['invoice_no']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['lorry_no']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['driver_name']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['driver_phone']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['fromcity']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($val['tocity']); ?>
                    </td>
                    <td width="20%">
                        <a target="_blank" href="print_invoice.php?ino=<?php echo urlencode($val['invoice_no']); ?>"><button
                                class="button">View / Print LR</button></a>
                    </td>
                </tr>
            <?php }
        } ?>
    </table>
<?php }

if ($action == 'account') {
    $cityuser = $obj->filteruser($city, $fromdate, $todate, $consignor);
    ?>
    <form method="post">
        <table class="table table-striped" style="width:90% !important;" align="center">
            <tr>
                <th width=10%>Date</th>
                <th width=10%>LR-NO #</th>
                <th>Consignor Name</th>
                <th>Consignee Name</th>
                <th>Description</th>
                <th style="text-align:center;">No Of Items</th>
                <th width=10% style="text-align:right !important;">Rate</th>

                <input type="hidden" name="fromdate" value="<?php echo htmlspecialchars($fromdate); ?>">
                <input type="hidden" name="todate" value="<?php echo htmlspecialchars($todate); ?>">
                <input type="hidden" name="consignor" value="<?php echo htmlspecialchars($consignor ?? ''); ?>">
                <input type="hidden" name="totalrate" id="idtotalrate" value="">
                <input type="hidden" name="lr_id" id="lr_id" value="">
            </tr>
            <?php
            $count = ($cityuser) ? mysqli_num_rows($cityuser) : 0;
            $fulltotal = 0;
            $array_lr_id = [];

            // ── Pre-load ALL categories once → eliminates N queries per row ──
            $categoryCache = [];
            $cat_all = mysqli_query($conn, "SELECT id, goods_description FROM category");
            while ($cRow = mysqli_fetch_assoc($cat_all)) {
                $categoryCache[$cRow['id']] = $cRow['goods_description'];
            }

            if (!$count) { ?>
                <tr>
                    <td align="center" colspan="7">No LR added for this dates</td>
                </tr>
            <?php } else {
                $j = 1;
                while ($val = mysqli_fetch_assoc($cityuser)) {

                    $array_lr_id[] = $val['id'];
                    $lrdate = date("d-m-Y", strtotime($val['created_on']));
                    $items = explode("~~~~", $val['desc_no_of_items']);
                    $names = explode("~~~~", $val['desc_names']);
                    $item = array_sum($items);
                    $rowTotal = floatval($val['total'] ?? 0);
                    $fulltotal += $rowTotal;

                    // Names come from the JOIN — no extra queries needed
                    $consignorName = $val['consignor_name'] ?? '';
                    $consigneeName = $val['consignee_name'] ?? '';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($lrdate); ?></td>
                        <td><?php echo htmlspecialchars($val['code'] . ' ' . $val['stock_num']); ?></td>
                        <td><?php echo htmlspecialchars($consignorName); ?></td>
                        <td><?php echo htmlspecialchars($consigneeName); ?></td>
                        <td style="text-align:left;">
                            <?php
                            foreach ($names as $singlename) {
                                $desc = $categoryCache[trim($singlename)] ?? '';
                                echo htmlspecialchars($desc) . '<br>';
                            }
                            ?>
                        </td>
                        <td style="text-align:center;">
                            <?php foreach ($items as $itemnew) {
                                echo htmlspecialchars($itemnew) . '<br>';
                            } ?>
                        </td>
                        <input type="hidden" name="code[]" value="<?php echo htmlspecialchars($val['stock_num']); ?>">
                        <td align="right">
                            <input type="text" name="rate[]" class="rates" onkeyup="updateConsignorTotal()"
                                style="width:80px; text-align:right;" value="<?php echo htmlspecialchars($rowTotal); ?>">
                        </td>
                    </tr>
                    <?php $j++;
                }

                $array_ids = implode(",", $array_lr_id);
                ?>
                <tr>
                    <td colspan="5"></td>
                    <td>Total LR: <b><?php echo $count; ?></b></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                    <td align="right">Total Amount:</td>
                    <td align="right"><b><span id="grand_total_consignor"><?php echo number_format($fulltotal, 2); ?></span></b>
                    </td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                    <td align="center">
                        <input type="hidden" name="lr_id" value="<?php echo htmlspecialchars($array_ids); ?>">
                        <input type="submit" name="ratesave" value="Generate Bill">
                    </td>
                </tr>
            </table>
        </form>
        <script>
            function updateConsignorTotal() {
                var sum = 0;
                $('.rates').each(function () {
                    sum += parseFloat($(this).val()) || 0;
                });
                $('#grand_total_consignor').text(sum.toFixed(2));
                $('#idtotalrate').val(sum.toFixed(2));
            }
        </script>
    <?php }
}


if ($action == 'account2') {


    $cityuser = $obj->filteruser2($city, $fromdate, $todate, $consignee);
    ?>
    <form method="post">
        <table class="table table-striped" style="width:90% !important;" align="center">
            <tr>
                <th width=10%>LR-NO #</th>
                <th width=10%>Date</th>
                <th>Consignee Name</th>
                <th>Consignor Name</th>
                <th>Description</th>
                <th style="text-align:center;">No Of Items</th>
                <th width=10%>Rate</th>
                <input type="hidden" name="city" value="<?php echo htmlspecialchars($city); ?>">
                <input type="hidden" name="fromdate" value="<?php echo htmlspecialchars($fromdate); ?>">
                <input type="hidden" name="todate" value="<?php echo htmlspecialchars($todate); ?>">
                <input type="hidden" name="consignee" value="<?php echo htmlspecialchars($consignee ?? ''); ?>">
                <input type="hidden" name="lr_id" id="lr_id" value="">
            </tr>
            <?php
            $count = ($cityuser) ? mysqli_num_rows($cityuser) : 0;
            $fulltotal = 0;
            $array_lr_id = [];

            if (!$count) { ?>
                <tr>
                    <td align="center" colspan="7">No consignee added for this date!</td>
                </tr>
            <?php } else {
                $j = 1;
                while ($val = mysqli_fetch_assoc($cityuser)) {

                    $array_lr_id[] = $val['id'];
                    $lrdate = date("d-m-Y", strtotime($val['created_on']));
                    $items = explode("~~~~", $val['desc_no_of_items']);
                    $names = explode("~~~~", $val['desc_names']);
                    $item = array_sum($items);
                    $rowTotal = floatval($val['total'] ?? 0);
                    $fulltotal += $rowTotal;

                    $consigneeid = $val['consignee_id'];
                    $consignorid = $val['consignor_id'];

                    $consignee_q = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='$consigneeid'");
                    $consignee_r = mysqli_fetch_assoc($consignee_q);

                    $consignorr_q = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='$consignorid'");
                    $consignorr = mysqli_fetch_assoc($consignorr_q);
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($val['code'] . ' ' . $val['stock_num']); ?></td>
                        <td><?php echo htmlspecialchars($lrdate); ?></td>
                        <td><?php echo htmlspecialchars($consignee_r['client_name']); ?></td>
                        <td><?php echo htmlspecialchars($consignorr['client_name']); ?></td>
                        <td style="text-align:left;"><?php echo htmlspecialchars(implode(", ", $names)); ?></td>
                        <td style="text-align:center;"><?php echo htmlspecialchars($item); ?></td>
                        <input type="hidden" name="code[]" value="<?php echo htmlspecialchars($val['stock_num']); ?>">
                        <td>
                            <input type="text" name="rate[]" class="rates" onkeyup="updateTotal()"
                                value="<?php echo htmlspecialchars($rowTotal); ?>">
                        </td>
                    </tr>
                    <?php $j++;
                }

                $array_ids = implode(",", $array_lr_id);
                ?>
                <tr>
                    <td colspan="5"></td>
                    <td>Total LR: <b><?php echo $count; ?></b></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                    <td>Total Amount:</td>
                    <td><b><span id="grand_total"><?php echo number_format($fulltotal, 2); ?></span></b></td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                    <td align=center>
                        <input type="hidden" name="lr_id" value="<?php echo htmlspecialchars($array_ids); ?>">
                        <input type="submit" name="ratesave" value="Save Details">
                    </td>
                </tr>
            </table>
        </form>
        <script>
            // Live-update Total Amount as user edits rate inputs
            function updateTotal() {
                var sum = 0;
                $(".rates").each(function () {
                    sum += parseFloat($(this).val()) || 0;
                });
                $("#grand_total").text(sum.toFixed(2));
            }
        </script>
    <?php }
}

if ($action == 'consigneeselect') {

    $cityuser = $obj->filterconsignee($fromdate, $todate, $consigneeajaxid);
    ?>
    <form method="post">
        <div class="float-left px-2" style="margin: 0 5%; width:90%;">
            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left">
                <?php
                $sqlclient_query = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$consigneeajaxid'");
                $sqlclient = mysqli_fetch_assoc($sqlclient_query);

                $citydetails_query = mysqli_query($conn, "SELECT * FROM city_details WHERE id='" . $sqlclient["client_city"] . "'");
                $citydetails = mysqli_fetch_assoc($citydetails_query);

                echo "<b style='color: #663399;'>" . htmlspecialchars($sqlclient['client_name']) . "</b></br>" . htmlspecialchars($citydetails['city']) . " - " . htmlspecialchars($sqlclient['pin_code']);
                ?>
            </div>

            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left">GST Number</br><b style='color: #663399;'>
                    <?php echo htmlspecialchars($sqlclient['client_gst']); ?>
                </b></div>

            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left text-center">Select Bill Date</br>
                <input type="text" name="selecteddate" class="textbox date" id="selecteddate" required
                    style="width: 50% !important;" />
            </div>

            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left text-center">
                Bill Number<br /><b style='color: #663399; font-size: 16px;'>
                    <?php
                    $sql_query = mysqli_query($conn, "SELECT MAX(bill_no) AS maxid FROM billing_details");
                    $sql = mysqli_fetch_assoc($sql_query);
                    if ($sql["maxid"] != '') {
                        $bill_no = $sql["maxid"] + 1;
                    } else {
                        $bill_no = '1001';
                    }
                    echo $bill_no;
                    ?>
                </b></div>
        </div>

        <table class="table table-striped" style="width:90% !important;" align="center">
            <tr>
                <th width=10%>LR Number</th>
                <th width=10%>Date</th>
                <th>Consignor Name</th>
                <th>Description</th>
                <th style="text-align:center;">No Of Items</th>
                <th width=10% style="text-align:right !important;">Rate</th>

                <input type="hidden" name="fromdate" onkeyup="totalrate()"
                    value="<?php echo htmlspecialchars($fromdate); ?>">
                <input type="hidden" name="todate" onkeyup="totalrate()" value="<?php echo htmlspecialchars($todate); ?>">
                <input type="hidden" name="consignee" onkeyup="totalrate()"
                    value="<?php echo htmlspecialchars($consigneeajaxid); ?>">

                <input type="hidden" name="totalrate" id="idtotalrate" onkeyup="totalrate()" value="">
                <input type="hidden" name="lr_id" id="lr_id" value="">
            </tr>
            <?php
            $count = mysqli_num_rows($cityuser);
            $total = $count * 5;

            if (!$count) { ?>
                <tr>
                    <td align="center" colspan="6">No LR added for this dates</td>
                </tr>
            <?php } else {
                $j = 1;
                $array_lr_id = array();
                $fulltotal = 0;
                while ($val = mysqli_fetch_assoc($cityuser)) {

                    array_push($array_lr_id, $val['id']);
                    $lrdate = date("d-m-Y", strtotime($val['created_on']));
                    $items = explode("~~~~", $val['desc_no_of_items']);
                    $names = explode("~~~~", $val['desc_names']);
                    $name = implode(",", $names);
                    $item = array_sum($items);

                    $consigneeid = $val['consignee_id'];
                    $consignorid = $val['consignor_id'];

                    $consignee_query = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='$consigneeid'");
                    $consignee = mysqli_fetch_assoc($consignee_query);

                    $consignorr_query = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='$consignorid'");
                    $consignorr = mysqli_fetch_assoc($consignorr_query);

                    $fulltotal = $fulltotal + $val['total'];
                    ?>
                    <tr>
                        <input type="hidden" id="total" value="<?php echo $total; ?>">
                        <td>
                            <?php echo htmlspecialchars($val['code'] . ' ' . $val['stock_num']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($lrdate); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($consignorr['client_name']); ?>
                        </td>
                        <td style="text-align:left;">
                            <?php
                            foreach ($names as $singlename) {
                                $otherscategory_query = mysqli_query($conn, "SELECT * FROM category WHERE id='$singlename'");
                                $otherscategory = mysqli_fetch_assoc($otherscategory_query);
                                echo htmlspecialchars($otherscategory['goods_description']) . "</br>";
                            }
                            ?>
                        </td>
                        <td style="text-align:center;">
                            <?php foreach ($items as $itemnew) {
                                echo htmlspecialchars($itemnew) . "</br>";
                            } ?>
                        </td>
                        <input type="hidden" name="code[]" value="<?php echo htmlspecialchars($val['stock_num']); ?>">
                        <td align=right>
                            <?php echo htmlspecialchars($val['total']); ?>
                        </td>
                    </tr>
                    <?php $j++;
                }

                $array_ids = implode(",", $array_lr_id);
                ?>

                <tr>
                    <td colspan="4"></td>
                    <td align=right>Total Amount:</td>
                    <td align=right><b>
                            <div class="rate"></div>
                        </b></td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                    <td align=center><input type="submit" name="ratesave" value="Generate Bill"></td>
                </tr>
            </table>
        </form>
        <script>
            $(".date").datepicker({ maxDate: 0 });
            totalrate();
            function totalrate() {
                var sum = 0;
                var total = $("#total").val();
                var action = "useraccount";
                $(".rates").each(function () {
                    sum += +$(this).val();
                });
                $.ajax({
                    type: 'post',
                    url: 'ajax_lorry.php',
                    data: {
                        sum: sum,
                        total: total,
                        action: action
                    },
                    success: function (response) {
                        $('.rate').html('<?php echo $fulltotal; ?>');
                        $("#idtotalrate").val('<?php echo $fulltotal; ?>');
                        $("#lr_id").val('<?php echo $array_ids; ?>');
                    }
                });
            }
        </script>
    <?php }
}

if ($action == 'consignorselect') {
    $cityuser = $obj->filterconsignor($fromdate, $todate, $consignorajaxid);
    ?>
    <form method="post">
        <div class="float-left px-2" style="margin: 0 5%; width:90%;">

            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left">
                <?php
                // Escape ID
                $cid = mysqli_real_escape_string($conn, $consignorajaxid);

                // Fetch client details
                $client_query = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$cid'");
                $sqlclient = mysqli_fetch_assoc($client_query);

                // Fetch city details
                $cityid = mysqli_real_escape_string($conn, $sqlclient["client_city"]);
                $city_query = mysqli_query($conn, "SELECT * FROM city_details WHERE id='$cityid'");
                $citydetails = mysqli_fetch_assoc($city_query);

                echo "<b style='color: #663399;'>" . $sqlclient['client_name'] . "</b></br>" .
                    $citydetails['city'] . " - " . $sqlclient['pin_code'];
                ?>
            </div>

            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left"> GST Number<br />
                <b style='color: #663399;'>
                    <?php echo $sqlclient['client_gst']; ?>
                </b>
            </div>

            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left text-center">
                Select Bill Date<br />
                <input type="text" name="selecteddate" class="textbox date" id="selecteddate" required style="width: 100%;">
            </div>

            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left text-center">
                Bill Number<br />
                <b style='color: #663399; font-size: 16px;'>
                    <?php
                    // Fetch max bill number
                    $bill_query = mysqli_query($conn, "SELECT MAX(bill_no) AS maxid FROM billing_details");
                    $sql = mysqli_fetch_assoc($bill_query);

                    if ($sql["maxid"] != '') {
                        $bill_no = $sql["maxid"] + 1;
                    } else {
                        $bill_no = '1001';
                    }

                    echo $bill_no;
                    ?>
                </b>
            </div>

        </div>

        <table class="table table-striped" style="width:90% !important;" align="center">
            <tr>
                <th width="10%">LR Number</th>
                <th width="10%">Date</th>

                <!-- if (!is_numeric(consignorid)) - removed PHP tag, was causing parse error -->
                <?php if (!is_numeric($consignorajaxid)) { ?>
                    <th>Consignee Name</th>
                <?php } ?>

                <th>Description</th>
                <th style="text-align:center;">No Of Items</th>

                <!-- if (is_numeric(consignorid)) - removed PHP tag, was causing parse error -->
                <?php if (is_numeric($consignorajaxid)) { ?>
                    <th>Description</th>
                <?php } ?>

                <th width="10%" style="text-align:right !important;">Rate</th>

                <!-- Hidden Inputs -->
                <input type="hidden" name="fromdate" onkeyup="totalrate()" value="<?= $fromdate ?>">
                <input type="hidden" name="todate" onkeyup="totalrate()" value="<?= $todate ?>">
                <input type="hidden" name="consignor" onkeyup="totalrate()" value="<?= $consignorajaxid ?>">

                <input type="hidden" name="totalrate" id="idtotalrate" onkeyup="totalrate()" value="">
                <input type="hidden" name="lr_id" id="lr_id" value="">
            </tr>
            <?php
            $count = mysqli_num_rows($cityuser);
            $total = $count * 5;

            if (!$count) { ?>
                <tr>
                    <td align="center" colspan="6">No LR added for these dates</td>
                </tr>
                <?php
            } else {

                $j = 1;
                $array_lr_id = array();
                $fulltotal = 0;

                while ($val = mysqli_fetch_assoc($cityuser)) {

                    array_push($array_lr_id, $val['id']);

                    $lrdate = date("d-m-Y", strtotime($val['created_on']));

                    $items = explode("~~~~", $val['desc_no_of_items']);
                    $names = explode("~~~~", $val['desc_names']);
                    $name = implode(",", $names);

                    $item = array_sum($items);

                    $consigneeid = $val['consignee_id'];
                    $consignorid = $val['consignor_id'];

                    // Fetch consignee
                    $consignee_q = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='$consigneeid'");
                    $consignee = mysqli_fetch_assoc($consignee_q);

                    // Fetch consignor
                    $consignor_q = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='$consignorid'");
                    $consignorr = mysqli_fetch_assoc($consignor_q);

                    $fulltotal = $fulltotal + $val['total'];
                    ?>
                    <tr>
                        <input type="hidden" id="total" value="<?php echo $total; ?>">
                        <td><?= $val['code'] . ' ' . $val['stock_num'] ?></td>
                        <td><?= $lrdate; ?></td>
                        <td><?= $consignee['client_name'] ?></td>
                        <td style="text-align:left;"><?php
                        foreach ($names as $singlename) {
                            $singlename = mysqli_real_escape_string($conn, $singlename);
                            // mysqli version
                            $cat_q = mysqli_query($conn, "SELECT * FROM category WHERE id='$singlename'");
                            $otherscategory = mysqli_fetch_assoc($cat_q);
                            echo $otherscategory['goods_description'] . "<br/>";
                        }
                        ?>
                        </td>
                        <td style="text-align:center;"><?php foreach ($items as $itemnew) {
                            echo $itemnew . "<br/>";
                        } ?></td>
                        <input type="hidden" name="code[]" value="<?php echo $val['stock_num']; ?>">
                        <td align="right"><?= $val['total'] ?></td>
                    </tr>

                    <?php $j++;
                }

                $array_ids = implode(",", $array_lr_id);
                ?>
                <tr>
                    <td colspan="5"></td>
                    <td>Total LR: <b><?= $count; ?></b></td>
                    <td><b><?= $total; ?></b></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                    <td align="right">Total Amount:</td>
                    <td align="right"><b>
                            <div class="rate"></div>
                        </b></td>
                </tr>
                <tr>
                    <td colspan="5"></td>
                    <td align="center"><input type="submit" name="ratesave" value="Generate Bill"></td>
                </tr>
            </table>
        </form>
        <script>
            $(".date").datepicker({ maxDate: 0 });
            totalrate();
            function totalrate() {
                var sum = 0;
                var total = $("#total").val();
                var action = "useraccount";
                $(".rates").each(function () {
                    sum += +$(this).val();
                });
                $.ajax({
                    type: 'post',
                    url: 'ajax_lorry.php',
                    data: {
                        sum: sum,
                        total: total,
                        action: action
                    },
                    success: function (response) {
                        // using PHP-injected JS values for fulltotal and lr ids
                        $('.rate').html('<?= $fulltotal; ?>');
                        $("#idtotalrate").val('<?= $fulltotal; ?>');
                        $("#lr_id").val('<?= $array_ids; ?>');
                    }
                });
            }
        </script>
        <?php
            }
}


if ($action == 'currentstatus') {
    $getstock = $obj->getcurrentstatus($city, $date);
    $amountbalpaid = $obj->getpaidamount($city, $date);
    $balamountpaid = mysqli_fetch_assoc($amountbalpaid);
    $amountbalpay = $obj->gettopayamount($city, $date);
    $balamountpay = mysqli_fetch_assoc($amountbalpay);
    $lrcount = mysqli_num_rows($getstock);
    ?>
    <div class="w-100 float-left" style="margin-top:20px;">
        <div class="w-25 float-left">
            <h5><i>Date:</i> <b><?php echo htmlspecialchars($date); ?></b></h5>
        </div>
        <div class="w-25 float-left">
            <h5><i>LR Count:</i> <b><?php echo $lrcount; ?></b></h5>
        </div>
        <div class="w-25 float-left">
            <h5><i>Paid:</i> Rs <b><?php echo htmlspecialchars($balamountpaid['bal'] ?? '0'); ?></b></h5>
        </div>
        <div class="w-25 float-left">
            <h5><i>To Pay:</i> Rs <b><?php echo htmlspecialchars($balamountpay['bal'] ?? '0'); ?></b></h5>
        </div>
    </div>
    <div class="w-100 float-left">
        <table class="table table-striped">
            <tr>
                <th>LR-NO #</th>
                <th>Delete</th>
                <th>Consigner Name</th>
                <th>Consignee Name</th>
                <th>Eway Bill</th>
                <th>No Of Items</th>
                <th style="text-align:right;width:90px;">Paid</th>
                <th style="text-align:right;width:90px;">Account</th>
                <th style="text-align:right;width:90px;">To Pay</th>
            </tr>
            <?php
            $paidbill = 0;
            $paybill = 0;
            $accountbill = 0;
            $title = '';
            while ($val = mysqli_fetch_assoc($getstock)) {
                $paid = 0;
                $pay = 0;
                $account = 0;

                switch ($val['pay_type']) {
                    case 2:
                        $paid = $val['amount'];
                        break;
                    case 1:
                        $pay = $val['amount'];
                        break;
                    case 3:
                        $account = $val['amount'];
                        break;
                }

                $items = explode('~~~~', $val['desc_no_of_items']);
                $boxCount = array_sum($items);

                if ($title !== $val['city']): ?>
                    <tr>
                        <td colspan="9"><b><?php echo htmlspecialchars($val['city']); ?></b></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td><?php echo htmlspecialchars($val['stock_num']); ?></td>
                    <td>
                        <a href="currentstatus.php?del=<?php echo urlencode($val['id']); ?>"
                            onclick="return confirm('Are you sure want to delete?')">
                            <img src="images/delete.png">
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($val['consignor_name'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($val['consignee_name'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($val['eway_bill']); ?></td>
                    <td><?php echo $boxCount; ?></td>
                    <td align="right"><?php echo ($val['pay_type'] == 2) ? htmlspecialchars($paid) : '-'; ?></td>
                    <td align="right"><?php echo ($val['pay_type'] == 3) ? htmlspecialchars($account) : '-'; ?></td>
                    <td align="right"><?php echo ($val['pay_type'] == 1) ? htmlspecialchars($pay) : '-'; ?></td>
                </tr>
                <?php
                $paidbill += $paid;
                $paybill += $pay;
                $accountbill += $account;
                $title = $val['city'];
            } ?>
            <tr>
                <td colspan="5" style="border-top: 1px solid #333;"></td>
                <td style="border-top: 1px solid #333;"><b>Total</b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $paidbill; ?></b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $accountbill; ?></b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $paybill; ?></b></td>
            </tr>
        </table>
    </div>
    </script>
<?php }

if ($action == 'currentstatus1') {
    $getstock = $obj->getcurrentstatus1($city, $date);
    $amountbalpaid = $obj->getpaidamount($city, $date);
    $balamountpaid = mysqli_fetch_assoc($amountbalpaid);
    $amountbalpay = $obj->gettopayamount($city, $date);
    $balamountpay = mysqli_fetch_assoc($amountbalpay);
    $lrcount = mysqli_num_rows($getstock);
    ?>
    <div class="w-25 float-left">
        <h5><i>Date:</i> <b><?php echo htmlspecialchars($date); ?></b></h5>
    </div>
    <div class="w-25 float-left">
        <h5><i>LR Count:</i> <b><?php echo $lrcount; ?></b></h5>
    </div>
    <div class="w-25 float-left">
        <h5><i>Paid:</i> Rs <b><?php echo htmlspecialchars($balamountpaid['bal']); ?></b></h5>
    </div>
    <div class="w-25 float-left">
        <h5><i>To Pay:</i> Rs <b><?php echo htmlspecialchars($balamountpay['bal']); ?></b></h5>
    </div>

    <div class="w-100 float-left">
        <table class="table table-striped">
            <tr>
                <th>LR-NO #</th>
                <th>Delete</th>
                <th>Consigner Name</th>
                <th>Consignee Name</th>
                <th>Eway Bill</th>
                <th>No Of Items</th>
                <th style="text-align:right;width:90px;">Paid</th>
                <th style="text-align:right;width:90px;">Account</th>
                <th style="text-align:right;width:90px;">To Pay</th>
            </tr>
            <?php
            $paidbill = 0;
            $paybill = 0;
            $accountbill = 0;

            while ($val = mysqli_fetch_assoc($getstock)) {
                $paid = 0;
                $pay = 0;
                $account = 0;

                switch ($val['pay_type']) {
                    case 2:
                        $paid = $val['amount'];
                        break;
                    case 1:
                        $pay = $val['amount'];
                        break;
                    case 3:
                        $account = $val['amount'];
                        break;
                }

                $items = explode('~~~~', $val['desc_no_of_items']);
                $boxCount = array_sum($items);
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($val['stock_num']); ?></td>
                    <td>
                        <a href="currentstatus.php?del=<?php echo urlencode($val['id']); ?>"
                            onclick="return confirm('Are you sure want to delete?')">
                            <img src="images/delete.png">
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($val['consignor_name'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($val['consignee_name'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($val['eway_bill']); ?></td>
                    <td><?php echo $boxCount; ?></td>
                    <td align="right"><?php echo ($val['pay_type'] == 2) ? htmlspecialchars($paid) : '-'; ?></td>
                    <td align="right"><?php echo ($val['pay_type'] == 3) ? htmlspecialchars($account) : '-'; ?></td>
                    <td align="right"><?php echo ($val['pay_type'] == 1) ? htmlspecialchars($pay) : '-'; ?></td>
                </tr>
                <?php
                $paidbill += $paid;
                $paybill += $pay;
                $accountbill += $account;
            } ?>
            <tr>
                <td colspan="5" style="border-top: 1px solid #333;"></td>
                <td style="border-top: 1px solid #333;"><b>Total</b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $paidbill; ?></b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $accountbill; ?></b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $paybill; ?></b></td>
            </tr>
        </table>
    </div>
<?php }

if ($action == 'clientstatus') {
    $getstock = $obj->getclientstatus($city, $fromdate, $todate, $consignor, $paytype);
    $lrcount = mysqli_num_rows($getstock);
    ?>
    <div class="w-100 float-left">
        <table class="table table-striped">
            <tr>
                <th>LR-NO #</th>
                <th>Consignor Name</th>
                <th>Consignee Name</th>
                <th>Eway Bill</th>
                <th>No of Items</th>
                <th style="text-align:right;width:90px;">Paid</th>
                <th style="text-align:right;width:90px;">Account</th>
                <th style="text-align:right;width:90px;">To Pay</th>
            </tr>
            <?php
            $paidbill = 0;
            $paybill = 0;
            $accountbill = 0;
            $receivedbill = 0;

            while ($val = mysqli_fetch_assoc($getstock)) {
                $paid = 0;
                $pay = 0;
                $account = 0;

                switch ($val['pay_type']) {
                    case 2:
                        $paid = $val['amount'];
                        break;
                    case 1:
                        $pay = $val['amount'];
                        break;
                    case 3:
                        $account = $val['amount'];
                        break;
                }
                $receive = $val['received_amount'];
                $getname = $obj->getconsignername($val['consignor_id']);
                $getnamee = $objj->getconsigneename($val['consignee_id']);
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($val['stock_num']); ?></td>
                    <?php
                    $num_rows = mysqli_num_rows($getname);
                    if ($num_rows != 0) {
                        while ($name = mysqli_fetch_assoc($getname)) {
                            ?>
                            <td><?php echo htmlspecialchars($name['client_name']); ?></td>
                        <?php }
                    } else { ?>
                        <td>-</td>
                    <?php }

                    $num_rowss = mysqli_num_rows($getnamee);
                    if ($num_rowss != 0) {
                        while ($namee = mysqli_fetch_assoc($getnamee)) {
                            ?>
                            <td><?php echo htmlspecialchars($namee['client_name']); ?></td>
                        <?php }
                    } else { ?>
                        <td>-</td>
                    <?php } ?>
                    <td><?php echo htmlspecialchars($val['eway_bill']); ?></td>
                    <td><?php
                    $item = explode("~~~~", $val['desc_no_of_items']);
                    echo array_sum($item);
                    ?></td>
                    <td align='right'><?php echo ($val['pay_type'] == 2) ? htmlspecialchars($paid) : '-'; ?></td>
                    <td align='right'><?php echo ($val['pay_type'] == 3) ? htmlspecialchars($account) : '-'; ?></td>
                    <td align='right'><?php echo ($val['pay_type'] == 1) ? htmlspecialchars($pay) : '-'; ?></td>
                </tr>
                <?php
                if ($val['pay_type'] == 2) {
                    $paidbill = $paid + $paidbill;
                }
                if ($val['pay_type'] == 1) {
                    $paybill = $pay + $paybill;
                }
                if ($val['pay_type'] == 3) {
                    $accountbill = $account + $accountbill;
                }
                $receivedbill = $receive + $receivedbill;
            } ?>
            <tr>
                <td colspan="4" style="border-top: 1px solid #333;"></td>
                <td style="border-top: 1px solid #333;"><b>Total</b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $paidbill; ?></b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $accountbill; ?></b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $paybill; ?></b></td>
            </tr>
        </table>

        <div class="w-100 float-left text-right"><b style="margin:50px;"><a
                    href="printclientstatus.php?city=<?php echo urlencode($city); ?>&fromdate=<?php echo urlencode($fromdate); ?>&todate=<?php echo urlencode($todate); ?>&consignor=<?php echo urlencode($consignor); ?>&paytype=<?php echo urlencode($paytype); ?>"
                    target="_blank">Print Client Status</a></b></div>
    </div>
<?php }

if ($action == 'cashc') {
    $dateformatchange = str_replace("/", "-", $_POST['fromdate']);
    $fromdate = date('Y-m-d', strtotime($dateformatchange));

    $codeid_query = mysqli_query($conn, "SELECT * FROM admin WHERE id=" . intval($city));
    $codee = mysqli_fetch_assoc($codeid_query);
    $co = $codee['code'] ?? '';  // null-guard: admin row may not exist

    // Removed stock_num from SELECT — it's unused and violates only_full_group_by
    $acc_balance = mysqli_query($conn, "SELECT SUM(amount) AS balance FROM stock WHERE pay_type='2' AND code='" . mysqli_real_escape_string($conn, $co) . "' AND created_on='{$fromdate}'");
    $acc_bal = mysqli_fetch_assoc($acc_balance);
    $balance1 = $acc_bal['balance'] ?? 0;

    $avai = mysqli_query($conn, "SELECT * FROM balance WHERE city_id='" . intval($city) . "' AND date<'{$fromdate}' ORDER BY id DESC LIMIT 1");
    $avail = mysqli_fetch_assoc($avai);
    $balance2 = $avail['balance'] ?? 0;
    $d = $avail['date'] ?? '';
    $da = $d ? date_create($d) : null;  // null-guard: date_create('') returns false
    $balance = $balance1 + $balance2;

    $tran = mysqli_query($conn, "SELECT SUM(amount) AS amount FROM account WHERE type='1' AND date='{$fromdate}' AND loc_id=$city");
    $amont = 0;
    $balan1 = $balance;
    while ($trans = mysqli_fetch_array($tran)) {
        $amont = $trans['amount'];
        $balan1 = $balance + $amont;
    }

    $tran1 = mysqli_query($conn, "SELECT SUM(amount) AS amount FROM account WHERE type='0' AND date='{$fromdate}' AND loc_id=$city");
    $amont1 = 0;
    $balan2 = $balan1;
    while ($trans1 = mysqli_fetch_array($tran1)) {
        $amont1 = $trans1['amount'];
        $balan2 = $balan1 - $amont1;
    }
    ?>
    <div class="w-100 float-left">
        <br>
        <div style="width:20%; float:left;">Available Balance: <b><?php echo $balance; ?></b></div>
        <div style="width:20%; float:left; text-align:center;">Expenses: <b><?php echo ($amont1 != '') ? $amont1 : 0; ?></b>
        </div>
        <div style="width:20%; float:left; text-align:center;">Cash In: <b><?php echo ($amont != '') ? $amont : 0; ?></b>
        </div>
        <div style="width:20%; float:left; text-align:center;">Current Balance: <b><input type="text" name="cbalance"
                    value="<?php echo ($balan2 != '') ? $balan2 : 0; ?>"
                    style="border:0px;font-weight:bold;width:100px"></b></div>
        <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
            <a href="print_cashstatus.php?city=<?php echo urlencode($city); ?>&date=<?php echo urlencode($fromdate); ?>"
                target="_blank"><img src="images/Print.png" style="width:30px"></a>
        </div><br><br>
        <div style="width:20%; float:left;">
            <p><a href="#ex1" rel="modal:open">View Details</a></p>
        </div>
        <div id="ex1" class="modal">
            <table width=90% align="center">
                <tr>
                    <td width="70%">Closing Balance (<?php echo ($d != '') ? date_format($da, "d-m-Y") : '--'; ?>)</td>
                    <td align="right"><b><?php echo ($balance2 != '') ? $balance2 : 0; ?></b></td>
                </tr>
                <?php
                $st = mysqli_query($conn, "SELECT amount, stock_num FROM stock WHERE pay_type='2' AND code='{$co}' AND created_on='{$fromdate}'");
                $count = mysqli_num_rows($st);
                if (!$count) { ?>
                    <tr>
                        <td colspan="2" style="border-top: 1px dotted #666;">No LR Paid on this date!</td>
                    </tr>
                <?php } else {
                    while ($stock = mysqli_fetch_array($st)) { ?>
                        <tr>
                            <td style="border-top: 1px dashed #666;">LR # <?php echo htmlspecialchars($stock['stock_num']); ?></td>
                            <td align="right" style="border-top: 1px dashed #666;"><?php echo htmlspecialchars($stock['amount']); ?>
                            </td>
                        </tr>
                    <?php }
                } ?>
                <tr>
                    <td align="right" colspan="2" style="border-top: 1px solid #666;">
                        LR Balance : <b><?php echo ($balance1 != '') ? $balance1 : 0; ?></b>
                    </td>
                </tr>
            </table>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM account WHERE date='{$fromdate}' AND loc_id=$city");
            $count = mysqli_num_rows($res);
            if (!$count) { ?>
                <tr>
                    <td align="center" colspan="4">No Transaction added on this date!</td>
                </tr>
            <?php } else {
                while ($row1 = mysqli_fetch_array($res)) {
                    $cdate = date('d-m-Y', strtotime($row1['date']));
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cdate); ?></td>
                        <td><?php echo htmlspecialchars($row1['description']); ?></td>
                        <td><?php echo ($row1["type"] == 1) ? "Cash In" : "Cash Out"; ?></td>
                        <td><?php echo htmlspecialchars($row1['amount']); ?></td>
                    </tr>
                <?php }
            } ?>
        </table>
    </div>
<?php }

if ($action == 'cat') {
    ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Category</th>
                <th>Goods Type</th>
                <th align="center">Action</th>
            </tr>
        </thead>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM category WHERE category='$category'");
        while ($row = mysqli_fetch_array($res)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td><?php echo htmlspecialchars($row['goods_description']); ?></td>
                <td width="10%">
                    <a href="category.php?id=<?php echo urlencode($row['id']); ?>"><img src="images/edit.png" width="20%"></a>
                    <a href="category.php?del=<?php echo urlencode($row['id']); ?>"
                        onclick="return confirm('Are you sure to delete !');"><img src="images/delete.png"></a>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php }

if ($action == 'viewrate') {
    $rid = $employee_id;
    $select = $obj->selectrate($rid);
    $selectuser = mysqli_fetch_assoc($select);
    $name = preg_split("/(,|~)/", $selectuser['category_rate']);
    $cat = $selectuser['category'];
    $iid = $selectuser['client_city'];

    $ro = mysqli_query($conn, "SELECT * FROM city_details WHERE id='$iid'");
    $row = mysqli_fetch_array($ro);
    $cityy = $row['city'];
    ?>
    <table>
        <tr>
            <td><b>Client City</b></td>
            <td><b>:</b></td>
            <td><span><?php echo htmlspecialchars($cityy); ?></span></td>
        </tr>
        <tr>
            <td><b>Category</b></td>
            <td><b>:</b></td>
            <td><span id="category"><?php echo htmlspecialchars($cat); ?></span></td>
        </tr>
    </table>
    <?php
    $ss = mysqli_query($conn, "SELECT * FROM category WHERE category='$cat'");
    ?>
    <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
        <?php while ($ss1 = mysqli_fetch_assoc($ss)) { ?>
            <input type="text" value="<?php echo htmlspecialchars($ss1['goods_description']); ?>" class="textbox"
                style="width: 100% !important;" readonly />
        <?php } ?>
    </div>
    <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left">
        <?php
        if ($selectuser['category_rate'] != '') {
            for ($j = 1; $j <= count($name); $j += 2) { ?>
                <input type="text" name="rate[]" class="textbox w-100" value="<?php echo htmlspecialchars($name[$j]); ?>"
                    required><br />
            <?php }
        } else if ($selectuser['category_rate'] == '') {
            mysqli_data_seek($ss, 0); // Reset pointer to reuse result
            for ($i = 0; $i < mysqli_num_rows($ss); $i++) { ?>
                    <input type="text" name="rate[]" class="textbox w-100" value="0" required><br />
            <?php }
        } ?>
    </div>
<?php }

if ($action == 'rates') {
    ?>
    <div class="col-lg-4 col-xl-4 col-md-6 col-6 p-2 float-left">
        <br />
        <?php
        $res = mysqli_query($conn, "SELECT * FROM category WHERE category='$category'");
        while ($ro = mysqli_fetch_array($res)) { ?>
            <input type="text" value="<?php echo htmlspecialchars($ro['goods_description']); ?>" class="textbox"
                style="width: 100% !important;" readonly />
        <?php } ?>
    </div>
    <div class="col-lg-1 col-xl-1 col-md-4 col-6 p-2 float-left"><br>
        <?php
        $res_count = mysqli_num_rows($res);
        for ($i = 0; $i < $res_count; $i++) { ?>
            <input type="text" name="rate[]" class="textbox w-100"
                value="<?php echo isset($name[$i]) && $name[$i] != '' ? htmlspecialchars($name[$i]) : 0; ?>" required><br />
        <?php } ?>
    </div>
<?php }

if ($action == 'clientstatus2') {
    $getstock = $obj->getclientstatus2($city, $fromdate, $todate, $consignor, $paytype);
    $lrcount = mysqli_num_rows($getstock);
    ?>
    <div class="w-100 float-left">
        <table class="table table-striped">
            <tr>
                <th>LR-NO #</th>
                <th>Consignee Name</th>
                <th>Consignor Name</th>
                <th>Eway Bill</th>
                <th>No Of Items</th>
                <th style="text-align:right;width:90px;">Paid</th>
                <th style="text-align:right;width:90px;">Account</th>
                <th style="text-align:right;width:90px;">To Pay</th>
            </tr>
            <?php
            $paidbill = 0;
            $paybill = 0;
            $accountbill = 0;
            $receivedbill = 0;

            while ($val = mysqli_fetch_assoc($getstock)) {
                $paid = 0;
                $pay = 0;
                $account = 0;

                switch ($val['pay_type']) {
                    case 2:
                        $paid = $val['amount'];
                        break;
                    case 1:
                        $pay = $val['amount'];
                        break;
                    case 3:
                        $account = $val['amount'];
                        break;
                }
                $receive = $val['received_amount'];
                $getname = $obj->getconsignername($val['consignor_id']);
                $getnamee = $objj->getconsigneename($val['consignee_id']);
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($val['stock_num']); ?></td>
                    <?php
                    $num_rowss = mysqli_num_rows($getnamee);
                    if ($num_rowss != 0) {
                        while ($namee = mysqli_fetch_assoc($getnamee)) {
                            ?>
                            <td><?php echo htmlspecialchars($namee['client_name']); ?></td>
                        <?php }
                    } else { ?>
                        <td>-</td>
                    <?php }

                    $num_rows = mysqli_num_rows($getname);
                    if ($num_rows != 0) {
                        while ($name = mysqli_fetch_assoc($getname)) {
                            ?>
                            <td><?php echo htmlspecialchars($name['client_name']); ?></td>
                        <?php }
                    } else { ?>
                        <td>-</td>
                    <?php } ?>
                    <td><?php echo htmlspecialchars($val['eway_bill']); ?></td>
                    <td><?php
                    $item = explode("~~~~", $val['desc_no_of_items']);
                    echo array_sum($item);
                    ?></td>
                    <td align='right'><?php echo ($val['pay_type'] == 2) ? htmlspecialchars($paid) : '-'; ?></td>
                    <td align='right'><?php echo ($val['pay_type'] == 3) ? htmlspecialchars($account) : '-'; ?></td>
                    <td align='right'><?php echo ($val['pay_type'] == 1) ? htmlspecialchars($pay) : '-'; ?></td>
                </tr>
                <?php
                if ($val['pay_type'] == 2) {
                    $paidbill = $paid + $paidbill;
                }
                if ($val['pay_type'] == 1) {
                    $paybill = $pay + $paybill;
                }
                if ($val['pay_type'] == 3) {
                    $accountbill = $account + $accountbill;
                }
                $receivedbill = $receive + $receivedbill;
            } ?>
            <tr>
                <td colspan="4" style="border-top: 1px solid #333;"></td>
                <td style="border-top: 1px solid #333;"><b>Total</b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $paidbill; ?></b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $accountbill; ?></b></td>
                <td style="border-top: 1px solid #333;text-align:right;"><b><?php echo $paybill; ?></b></td>
            </tr>
        </table>
        <div class="w-100 float-left text-right"><b style="margin:50px;"><a
                    href="printclientstatus2.php?city=<?php echo urlencode($city); ?>&fromdate=<?php echo urlencode($fromdate); ?>&todate=<?php echo urlencode($todate); ?>&consignor=<?php echo urlencode($consignor); ?>&paytype=<?php echo urlencode($paytype); ?>"
                    target="_blank">Print Client Status</a></b></div>
    </div>
<?php }

if ($action == 'adminlorrydetails') {
    $obj = new user();
    $lorrydet = $obj->getadminlorrydetails($city, $date);
    ?>
    <div class="w-100 float-left">
        <table class="table table-striped" style="width:90% !important;" align="center">
            <tr>
                <th>LR-NO #</th>
                <th>Date</th>
                <th>Driver Name</th>
                <th>Driver Phone</th>
                <th>From</th>
                <th>To</th>
                <th>View</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            <?php
            $count = mysqli_num_rows($lorrydet);

            if (!$count) { ?>
                <tr>
                    <td align="center" colspan="5">No lorry details added for this date!</td>
                </tr>
            <?php } else {
                while ($val = mysqli_fetch_assoc($lorrydet)) {
                    $lrdate = date("d-m-Y", strtotime($val['created_on']));
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($val['lorry_no']); ?></td>
                        <td><?php echo htmlspecialchars($lrdate); ?></td>
                        <td><?php echo htmlspecialchars($val['driver_name']); ?></td>
                        <td><?php echo htmlspecialchars($val['driver_phone']); ?></td>
                        <td><?php echo htmlspecialchars($val['from']); ?></td>
                        <td><?php echo htmlspecialchars($val['to']); ?></td>
                        <td><a href='viewstockdetails.php?id=<?php echo urlencode($val['id']); ?>'>View</a></td>
                        <td><a href="add-lorry.php?id=<?php echo urlencode($val['id']); ?>"><img src="images/edit.png"></a></td>
                        <td>
                            <?php
                            $lorryid = $val['id'];
                            $lorry_query = mysqli_query($conn, "SELECT id FROM assign_stock WHERE lorry_id='$lorryid'");
                            $lorry = mysqli_fetch_assoc($lorry_query);
                            if (!$lorry || $lorry['id'] == '') { ?>
                                <a href="adminlorrydetails.php?del=<?php echo urlencode($val['id']); ?>"
                                    onclick="return confirm('Are you sure want to delete?')"><img src="images/delete.png"></a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php }
}



$lorry = null; // FIX: initialize variable
if ($action == 'arrivelorry') {
    $lorry = $obj->getarrivelorry($date);
    ?>
    <div class="w-100 float-left">
        <table class="table table-striped" style="width:90% !important;" align="center">
            <tr>
                <th>Lorry No</th>
                <th>Date</th>
                <th>Driver Name</th>
                <th>Driver Phone</th>
                <th>From</th>
                <th>View</th>
            </tr>
            <?php
            $count = ($lorry && mysqli_num_rows($lorry)) ? mysqli_num_rows($lorry) : 0;
            if (!$count) { ?>
                <tr>
                    <td align="center" colspan="6">No lorry details added for this date!</td>
                </tr>
            <?php } else {
                while ($val = mysqli_fetch_assoc($lorry)) {
                    $lrdate = date("d-m-Y", strtotime($val['created_on']));
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($val['lorry_no']); ?></td>
                        <td><?php echo htmlspecialchars($lrdate); ?></td>
                        <td><?php echo htmlspecialchars($val['driver_name']); ?></td>
                        <td><?php echo htmlspecialchars($val['driver_phone']); ?></td>
                        <td><?php echo htmlspecialchars($val['from']); ?></td>
                        <td><a href='viewarrivestockdetails.php?id=<?php echo urlencode($val['id']); ?>'>View</a></td>
                    </tr>
                <?php }
            } ?>
        </table>
    </div>
    <?php
} // end if arrivelorry

// You can continue other action handlers (currentstatus1, clientstatus, etc.) similarly...
// ====== End of fixed snippet ======
?>