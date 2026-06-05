<?php
extract($_REQUEST);
require_once "header.php";

$obj = new user();
$conn = $obj->getConnection();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
}

if (isset($ratesave)) {
    $obj->billinginsert();
}

$users = $obj->getconsignordetails();
?>

<style>
    .select2-drop {
        width: 21% !important;
    }
</style>

<div class="wraper">
    <form method="post" enctype="multipart/form-data">
        <div class="w-100 float-left px-2">

            <!-- FROM DATE -->
            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left">
                From Date<br />
                <input type="text" name="fromdate" class="textbox date from-date" id="fromdate" required
                    style="width: 100% !important;" />
            </div>

            <!-- TO DATE -->
            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left">
                To Date<br />
                <input type="text" name="todate" class="textbox date to-date" id="todate" required
                    style="width: 100% !important;" />
            </div>

            <!-- CONSIGNOR DROPDOWN -->
            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left">
                By Consignor<br />

                <select name="consignor_user" id="consignor-user" class="select2" style="width:100%;">
                    <option value="0">Select Consignor</option>

                    <?php
                    // UPDATED: mysqli fetch
                    if ($users && mysqli_num_rows($users) > 0) {
                        while ($val = mysqli_fetch_assoc($users)) {
                            echo '<option value="' . $val['id'] . '">' . ucfirst($val['client_name']) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left">
                </br>
                <input type="button" class="button" onclick="consignorfun()" value="Submit">
            </div>

        </div>
    </form>
</div>

<div class="w-100 float-left" id="account_table"></div>

<script>
    function consignorfun() {
        var consignorid = $("#consignor-user").val();
        var fromdate = $("#fromdate").val();
        var todate = $("#todate").val();

        $.ajax({
            url: "ajax_data.php",
            method: "POST",
            data: {
                fromdate: fromdate,
                todate: todate,
                consignorajaxid: consignorid,
                action: "consignorselect"
            },
            success: function (data) {
                $("#account_table").html(data);
            }
        });
    }
</script>
<script>
    $(function () {
        $("#fromdate, #todate").datepicker({
            dateFormat: 'dd/mm/yy',
            changeMonth: true,
            changeYear: true
        });
    });
</script>

</body>

</html>