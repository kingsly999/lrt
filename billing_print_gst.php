<?php session_start();
ob_start();
ob_flush();
error_reporting(1);
$code = $_SESSION['admincode'];

?>
<html>

<head>
    <title>Print Billing </title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="js/jquery-3.3.2.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/myscript.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.min.css">
</head>
<style>
    /* table { border: none; border-collapse: collapse; }
table td,th { border-left: 1px solid #000; }
table td:first-child { border-left: none; }
table th{ border:1px solid #000; }*/
</style>

<?php
require_once "Database/clsuser.php";
extract($_REQUEST);
$obj = new user();
$conn = $obj->getConnection();


?>

<body>
    <?php
    if (isset($_POST["consignee"])) {
        //var_dump($_POST["consignor"]);
    
        $cityuser = $obj->filterconsignee($_POST["fromdate"], $_POST["todate"], $_POST["consignee"]);

        ?>
        <div class="float-left px-2" style="margin: 0 5%; width:90%; border-bottom: 1px #333 solid;">
            <div class="col-lg-5 col-xl-5 col-md-5 col-6 p-2 float-left">
                <b style='color: #663399;'>LRT LOGISTICS PVT LTD</b><br>
                21/A, Basin Water Works Street,<br>
                Sowcarpet, Chennai 600079<br>
                GSTIN: <b style='color: #663399;'>33AAECL2056N1ZF</b>
            </div>
            <div class="col-lg-5 col-xl-5 col-md-5 col-6 p-2 float-left">
                <b style='color: #663399;'>LRT LOGISTICS PRIVATE LIMITED</b><br>
                A/C No: <b style='color: #663399;'>91509555550001</b><br>
                IFSC: <b style='color: #663399;'>STCB0000065</b><br>
                <b style='color: #663399;'>State Bank of Mauritius</b>, Chennai
            </div>
            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left align-center">
                <img src="images/LRT-PhonePe.png" width=100>
            </div>
        </div>
        <form method="post">
            <div class="float-left px-2" style="margin: 0 5%; width:90%;">
                <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-4 float-left">
                    <?php

                    $sqlclient = mysqli_fetch_assoc(mysqli_query($conn, "select * from client_details where id='" . $_POST["consignee"] . "'"));

                    $citydetails = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM city_details where id='" . $sqlclient["client_city"] . "'"));
                    echo "<b style='color: #663399;'>" . $sqlclient['client_name'] . "</b></br>" . $citydetails['city'] . " - " . $sqlclient['pin_code'];
                    //.$citydetails['city']."."-".$sqlclient['pin_code']
                    ?>
                    <br>
                    GST Number <b style='color: #663399;'><?php echo $sqlclient['client_gst'] ?></b>
                </div>

                <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left">From Date</br><b
                        style='color: #663399;'><?php echo $_POST["fromdate"]; ?></b></div>
                <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left">To Date</br><b
                        style='color: #663399;'><?php echo $_POST["todate"]; ?></b></div>

                <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left text-center">Bill Date</br>
                    <?php $selecteddateformat = date('d/m/Y', strtotime($_POST["selecteddate"]));
                    echo $selecteddateformat; ?>
                </div>

                <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left text-center">
                    Bill Number<br /><b style='color: #663399; font-size: 16px;'>
                        <?php
                        $sql = mysqli_fetch_assoc(mysqli_query($conn, "select max(bill_no) as maxid from billing_details"));
                        //var_dump($sql);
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
                    <th width=10%>LR-NO #</th>
                    <th width=10%>Date</th>

                    <th>Consignor Name</th>

                    <th>Description</th>
                    <th style="text-align:center;">No Of Items</th>

                    <th width=10% style="text-align:right !important;">Rate</th>

                    <input type="hidden" name="fromdate" onkeyup="totalrate()" value="<?= $fromdate ?>">
                    <input type="hidden" name="todate" onkeyup="totalrate()" value="<?= $todate ?>">
                    <input type="hidden" name="consignee" onkeyup="totalrate()" value="<?= $consigneeajaxid ?>">

                    <input type="hidden" name="totalrate" id="idtotalrate" onkeyup="totalrate()" value="">
                    <input type="hidden" name="lr_id" id="lr_id" value="">
                </tr>
                <?php $count = mysqli_num_rows($cityuser);
                $total = $count * (5);

                if (!$count) { ?>
                    <tr>
                        <td align="center" colspan="5">No LRs found for this date!</td>
                    </tr>
                <?php }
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
                    $consignee = mysqli_fetch_assoc(mysqli_query($conn, "select client_name from client_details where id='$consigneeid' "));
                    $consignorr = mysqli_fetch_assoc(mysqli_query($conn, "select client_name from client_details where id='$consignorid' "));
                    $fulltotal = $fulltotal + $val['total'];
                    ?>
                    <tr>
                        <input type="hidden" id="total" value="<?php echo $total; ?>">
                        <td><?= $val['code'] . ' ' . $val['stock_num'] ?></td>
                        <td><?= $lrdate; ?></td>

                        <td>
                            <?php
                            echo $consignorr['client_name'];

                            ?>
                        </td>

                        <td style="text-align:left;">
                            <?php
                            foreach ($names as $singlename) {
                                $otherscategory = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from category where id='$singlename'"));
                                echo $otherscategory['goods_description'] . "</br>";
                            }
                            ?>
                        </td>
                        <td style="text-align:center;"><?php foreach ($items as $itemnew) {
                            echo $itemnew . "</br>";
                        } ?></td>
                        <input type="hidden" name="code[]" value="<?php echo $val['stock_num']; ?>">
                        <td align=right><?= $val['total'] ?></td>

                    </tr>
                    <?php $j++;
                }

                $array_ids = implode(",", $array_lr_id);
                ?>

                <tr>
                    <td colspan="4"><i style="font-size:10px;">All disputes are subject to Chennai Jurisdiction. <br>
                            Delayed payments will attract a penalty of 24% per annum from the date of billing.</i></td>
                    <td align=right>Total Amount:</td>
                    <td align=right><b>
                            <div class="rate"><?php echo $_POST["total_value"]; ?></div>
                        </b></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                    <td align=right>CGST 6%</td>
                    <td align=right><b>
                            <div class="rate">
                                <?php $gstvalue = $_POST["total_value"] * 12 / 100;
                                $cgstvalue = $_POST["total_value"] * 6 / 100;
                                echo $cgstvalue; ?>
                            </div>
                        </b></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                    <td align=right>SGST 6%</td>
                    <td align=right><b>
                            <div class="rate">
                                <?php $gstvalue = $_POST["total_value"] * 12 / 100;
                                $sgstvalue = $_POST["total_value"] * 6 / 100;
                                echo $sgstvalue; ?>
                            </div>
                        </b></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                    <td align=right>Total Value:</td>
                    <td align=right><b>
                            <div class="rate"><?php $totalvalue = $gstvalue + $_POST["total_value"];
                            echo $totalvalue; ?></div>
                        </b></td>
                </tr>
            </table>
        </form>
        <script>
            $(".date").datepicker({ maxDate: 0 });
            totalrate();
                /*function totalrate(){
                    var sum = 0;
                    var total=$("#total").val();
                        var action="useraccount";
                    $(".rates").each(function(){
                        sum += +$(this).val();
                    });
                    $.ajax({
                        type:'post',
                        url:'ajax_lorry.php',
                        data:{
                          sum:sum,
                          total:total,
                          action:action
                        },
                        success:function(response) {
    
        
                         $('.rate').html('<?php echo $fulltotal; ?>');
            $("#idtotalrate").val('<?php echo $fulltotal; ?>');

            $("#lr_id").val('<?php echo $array_ids; ?>');
                        }
                      });
                }*/

            /*	$(document).on("keyup", ".rates", function() {
            var sum = 0;
            var total=$("#total").val();
                var action="useraccount";
            $(".rates").each(function(){
                sum += +$(this).val();
            });
            $.ajax({
                type:'post',
                url:'ajax_lorry.php',
                data:{
                  sum:sum,
                  total:total,
                  action:action
                },
                success:function(response) {
                $('.rate').html(response);
                }
              });
        });*/
        </script>
    <?php }

    ?>



    <?php
    if (isset($_POST["consignor"])) {


        $cityuser = $obj->filterconsignor($_POST["fromdate"], $_POST["todate"], $_POST["consignor"]);

        ?>
        <div class="float-left px-2" style="margin: 0 5%; width:90%; border-bottom: 1px #333 solid;">
            <div class="col-lg-5 col-xl-5 col-md-5 col-6 p-2 float-left">
                <b style='color: #663399;'>LRT LOGISTICS PVT LTD</b><br>
                21/A, Basin Water Works Street,<br>
                Sowcarpet, Chennai 600079<br>
                GSTIN: <b style='color: #663399;'>33AAECL2056N1ZF</b>
            </div>
            <div class="col-lg-5 col-xl-5 col-md-5 col-6 p-2 float-left">
                <b style='color: #663399;'>LRT LOGISTICS PRIVATE LIMITED</b><br>
                A/C No: <b style='color: #663399;'>91509555550001</b><br>
                IFSC: <b style='color: #663399;'>STCB0000065</b><br>
                <b style='color: #663399;'>State Bank of Mauritius</b>, Chennai
            </div>
            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left align-center">
                <img src="images/LRT-PhonePe.png" width=100>
            </div>
        </div>
        <form method="post">
            <div class="float-left px-2" style="margin: 0 5%; width:90%;">
                <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-3 float-left">
                    <?php
                    $sqlclient = mysqli_fetch_assoc(mysqli_query($conn, "select * from client_details where id='" . $_POST["consignor"] . "'"));
                    $citydetails = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM city_details where id='" . $sqlclient["client_city"] . "'"));
                    echo "<b style='color: #663399;'>" . $sqlclient['client_name'] . "</b><br> " . $citydetails['city'] . " - " . $sqlclient['pin_code'];
                    //.$citydetails['city']."."-".$sqlclient['pin_code']
                    ?>
                </div>
                <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-3 float-left"> GST Number<br><b
                        style='color: #663399;'><?php echo $sqlclient['client_gst'] ?></b></div>
                <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-3 float-left">Bill Period<br>
                    <b style='color: #663399;'><?php echo $_POST["fromdate"]; ?></b> - <b
                        style='color: #663399;'><?php echo $_POST["todate"]; ?></b>
                </div>
                <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-3 float-left">Bill Date: <b
                        style='color: #663399; font-size: 16px;'>
                        <?php if ($_POST["selecteddate"] != '0000-00-00') {
                            $selecteddateformat = date('d/m/Y', strtotime($_POST["selecteddate"]));
                            echo $selecteddateformat;
                        } ?></b><br />
                    Bill Number: <b style='color: #663399; font-size: 16px;'>
                        <?php
                        /* $sql=mysqli_fetch_assoc(mysqli_query($conn, "select max(bill_no) as maxid from billing_details"));
                             //var_dump($sql);
                         if($sql["maxid"]!=''){
                             $bill_no=$sql["maxid"]+1;
                         }else{
                             $bill_no='1001';
                         } */
                        echo $_POST["bill_no"];
                        ?>
                    </b>
                </div>
            </div>


            <table class="table table-striped" style="width:90% !important;" align="center">
                <tr>
                    <th width=10%>LR-NO #</th>
                    <th width=10%>Date</th>
                    <th>Consignee Name</th>
                    <th>Description</th>
                    <th style="text-align:center;">No Of Items</th>
                    <th width=10% style="text-align:right !important;">Rate</th>

                    <input type="hidden" name="fromdate" onkeyup="totalrate()" value="<?= $fromdate ?>">
                    <input type="hidden" name="todate" onkeyup="totalrate()" value="<?= $todate ?>">
                    <input type="hidden" name="consignee" onkeyup="totalrate()" value="<?= $consigneeajaxid ?>">

                    <input type="hidden" name="totalrate" id="idtotalrate" onkeyup="totalrate()" value="">
                    <input type="hidden" name="lr_id" id="lr_id" value="">
                </tr>
                <?php $count = mysqli_num_rows($cityuser);
                $total = $count * (5);

                if (!$count) { ?>
                    <tr>
                        <td align="center" colspan="5">No LRs found for this date!</td>
                    </tr>
                <?php }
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
                    $consignee = mysqli_fetch_assoc(mysqli_query($conn, "select client_name from client_details where id='$consigneeid' "));
                    $consignorr = mysqli_fetch_assoc(mysqli_query($conn, "select client_name from client_details where id='$consignorid' "));
                    $fulltotal = $fulltotal + $val['total'];
                    ?>
                    <tr>
                        <input type="hidden" id="total" value="<?php echo $total; ?>">
                        <td><?= $val['code'] . ' ' . $val['stock_num'] ?></td>
                        <td><?= $lrdate; ?></td>

                        <td>
                            <?php
                            echo $consignee['client_name'];

                            ?>
                        </td>

                        <td style="text-align:left;">
                            <?php
                            foreach ($names as $singlename) {
                                $otherscategory = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * from category where id='$singlename'"));
                                echo $otherscategory['goods_description'] . "</br>";
                            }
                            ?>
                        </td>
                        <td style="text-align:center;"><?php foreach ($items as $itemnew) {
                            echo $itemnew . "</br>";
                        } ?></td>
                        <input type="hidden" name="code[]" value="<?php echo $val['stock_num']; ?>">
                        <td align=right><?= $val['total'] ?></td>

                    </tr>
                    <?php $j++;
                }

                $array_ids = implode(",", $array_lr_id);
                ?>

                <tr>
                    <td colspan="4"><i style="font-size:10px;">All disputes are subject to Chennai Jurisdiction. <br>
                            Delayed payments will attract a penalty of 24% per annum from the date of billing.</i></td>
                    <td align=right>Total Amount:</td>
                    <td align=right><b>
                            <div class="rate"><?php echo $_POST["total_value"]; ?></div>
                        </b></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                    <td align=right>CGST 6%</td>
                    <td align=right><b>
                            <div class="rate">
                                <?php $gstvalue = $_POST["total_value"] * 12 / 100;
                                $cgstvalue = $_POST["total_value"] * 6 / 100;
                                echo $cgstvalue; ?>
                            </div>
                        </b></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                    <td align=right>SGST 6%</td>
                    <td align=right><b>
                            <div class="rate">
                                <?php $gstvalue = $_POST["total_value"] * 12 / 100;
                                $sgstvalue = $_POST["total_value"] * 6 / 100;
                                echo $sgstvalue; ?>
                            </div>
                        </b></td>
                </tr>
                <tr>
                    <td colspan="4"></td>
                    <td align=right>Total Value:</td>
                    <td align=right><b>
                            <div class="rate"><?php $totalvalue = $gstvalue + $_POST["total_value"];
                            echo $totalvalue; ?></div>
                        </b></td>
                </tr>
            </table>
        </form>
        <script>
            $(".date").datepicker({ maxDate: 0 });
            totalrate();
                /*function totalrate(){
                    var sum = 0;
                    var total=$("#total").val();
                        var action="useraccount";
                    $(".rates").each(function(){
                        sum += +$(this).val();
                    });
                    $.ajax({
                        type:'post',
                        url:'ajax_lorry.php',
                        data:{
                          sum:sum,
                          total:total,
                          action:action
                        },
                        success:function(response) {
    
        
                         $('.rate').html('<?php echo $fulltotal; ?>');
            $("#idtotalrate").val('<?php echo $fulltotal; ?>');

            $("#lr_id").val('<?php echo $array_ids; ?>');
                        }
                      });
                }*/

            /*	$(document).on("keyup", ".rates", function() {
            var sum = 0;
            var total=$("#total").val();
                var action="useraccount";
            $(".rates").each(function(){
                sum += +$(this).val();
            });
            $.ajax({
                type:'post',
                url:'ajax_lorry.php',
                data:{
                  sum:sum,
                  total:total,
                  action:action
                },
                success:function(response) {
                $('.rate').html(response);
                }
              });
        });*/
        </script>
    <?php }

    ?>




















</body>

</html>
<script>
    $(document).ready(function () {
        window.print();
    });
</script>