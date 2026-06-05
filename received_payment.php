<?php

extract($_REQUEST);

require_once "header.php";
$obj = new user();
$conn = $obj->getConnection();   // SAFE ACCESS

// GET CITY LIST
$city = $obj->getCity();

// CHECK LOGIN
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// FORM SUBMIT
if (isset($submit)) {
    $obj->receiveamountinsert();
}

// FETCH LIST
$user = $obj->receivedlist();
?>
<style>
    .select2-drop {
        width: 21% !important;
    }
</style>

<div class="wraper">

    <form method="post" enctype="multipart/form-data">
        <div class="w-100 float-left p-2">

            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
                Date<br />
                <input type="text" name="date" class="textbox date" required style="width: 110px !important;" />
            </div>

            <div class="col-lg-3 col-xl-3 col-md-6 col-6 p-1 float-left" style="height: 75px;">
                <b>Client Type</b><br>
                <input type="radio" name="client_type" onclick="clientchangeconsignor('consignor')" value="Consignor">
                Consignor
                &nbsp;&nbsp;&nbsp;
                <input type="radio" name="client_type" onclick="clientchangeconsignor('consignee')" value="Consignee">
                Consignee
            </div>

            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-1 float-left">
                Select Client<br />
                <select name="client" id="client" class="select2" onchange="clientchange(this.value)"
                    style="width:100%;"></select>
                <input type="hidden" name="consignor_id" id="consignor_id">
                <input type="hidden" name="consignee_id" id="consignee_id">
            </div>

            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-1 float-left" style="height: 75px;">
                Total Receivables<br />
                <input type="hidden" name="total_receivable" id="hidden_total_receivable">
                <b style="color:#663399;" id="total_receivable"></b>
            </div>

            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
                Cash/Cheque Received<br />
                <input type="text" name="cash_or_cheque" class="textbox cash_or_cheque" onkeyup="calc()"
                    style="width:90% !important;">
            </div>

            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
                TDS Deducted<br />
                <input type="text" name="tds_deducted" class="textbox tds_deducted" onkeyup="calc()" value="0"
                    style="width:90% !important;">
            </div>

            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
                Total Amount<br />
                <input type="text" name="total_amount" class="textbox total_amount" style="width:90% !important;"
                    readonly>
            </div>

            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-1 float-left">
                Description<br />
                <input type="text" name="description" class="textbox" style="width:90% !important;">
            </div>

            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
                <br />
                <input type="submit" name="submit" class="button" value="Submit">
            </div>

        </div>
    </form>

    <div class="w-100 px-1 float-left" id="tablediv">
        <table class="table table-striped">
            <tr>
                <th width="10%">Date</th>
                <th width="20%">Consignor Name</th>
                <th width="20%">Consignee Name</th>
                <th width="20%">Cash/Cheque</th>
                <th width="8%">TDS</th>
                <th width="8%">Total</th>
                <th width="14%">Description</th>
            </tr>

            <?php
            $count = mysqli_num_rows($user);

            if ($count == 0) { ?>
                <tr>
                    <td align="center" colspan="7">No details!</td>
                </tr>
            <?php
            } else {
                while ($val = mysqli_fetch_assoc($user)) {

                    $date = date('d/m/Y', strtotime($val['date']));

                    // CONSIGNOR
                    $q1 = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='" . $val['consignor_id'] . "'");
                    $row1 = mysqli_fetch_assoc($q1);

                    // CONSIGNEE
                    $q2 = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='" . $val['consignee_id'] . "'");
                    $row2 = mysqli_fetch_assoc($q2);
                    ?>
                    <tr>
                        <td><?= $date ?></td>
                        <td><?= $row1['client_name'] ?></td>
                        <td><?= $row2['client_name'] ?></td>
                        <td><?= $val['cash_or_cheque_received'] ?></td>
                        <td><?= $val['tds_deducted'] ?></td>
                        <td><?= $val['amount_received'] ?></td>
                        <td><?= $val['description'] ?></td>
                    </tr>
                <?php
                }
            }
            ?>
        </table>
    </div>

</div>

<script>
    $(function () {
        $('.date').datepicker({ 
            dateFormat: 'dd/mm/yy',
            changeMonth: true,
            changeYear: true
        });
    });

    var clienttype = "";

    function clientchangeconsignor(value) {
        $('#client').empty();
        clienttype = value;

        $.post("ajax_user.php", { action: "getconsignor", clienttype: clienttype }, function (res) {
            let array = JSON.parse(res);
            let html = '<option value="">Select Client</option>';

            array.forEach(row => {
                html += `<option value="${row.id}">${row.client_name}</option>`;
            });

            $('#client').html(html);
        });
    }

    function clientchange(clientid) {
        if (clienttype == "consignor") {
            $("#consignor_id").val(clientid);
            $("#consignee_id").val('');
        } else {
            $("#consignee_id").val(clientid);
            $("#consignor_id").val('');
        }

        $.post("ajax_user.php", { action: "gettotalvalue", clientid, clienttype }, function (res) {
            $("#total_receivable").text(res);
            $("#hidden_total_receivable").val(res);
        });
    }

    function calc() {
        let cash = parseFloat($(".cash_or_cheque").val()) || 0;
        let tds = parseFloat($(".tds_deducted").val()) || 0;
        $(".total_amount").val(cash + tds);
    }
</script>

</body>

</html>