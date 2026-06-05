<?php
extract($_REQUEST);
require_once "header.php";

$obj = new user();
$conn = $obj->getConnection(); // mysqli connection

// REMOVE – function does not exist
// $city = $obj->getcity();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit();
}

// Insert received payment
if (isset($submit)) {
    $obj->receiveamountinsert();
}

$user = $obj->receivedlist();

// Fetch group billing list
$stock = $obj->getallgroupbilling();
?>
<style>
.select2-drop {
    width:21% !important;
}
</style>

<div class="wraper">
<div class="w-100 px-1 float-left" id="tablediv">

<table class="table table-striped">
<tr>
    <th>Sl No.</th>
    <th>Client Details</th>
    <th width="8%">LR Value</th>
    <th width="12%">Received Value</th>
    <th width="8%">Balance</th>
</tr>

<?php
// Convert mysqli result into count
$count = ($stock) ? mysqli_num_rows($stock) : 0;

if ($count == 0) {
    echo '<tr><td colspan="8" align="center">No Bills</td></tr>';
} else {
    $k = 0;
    while ($val = mysqli_fetch_assoc($stock)) {
        $k++;

        $consignor_id = $val['consignor_id'];

        // Fetch consignor client details safely
        $qry = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='$consignor_id'");
        $rs = mysqli_fetch_assoc($qry);

        // Fetch received list for this consignor
        $usernew = $obj->receivedlistconsignor($consignor_id);

        $totalreceived = 0;
        while ($rowR = mysqli_fetch_assoc($usernew)) {
            $totalreceived += $rowR["totalreceived"];
        }

        $total = $val['total_value'];
        $balance = $total - $totalreceived;
?>
<tr>
    <td><?= $k; ?></td>

    <td><?= $rs['client_name']; ?></td>

    <td><?= number_format($total, 2); ?></td>

    <td><?= number_format($totalreceived, 2); ?></td>

    <td><?= number_format($balance, 2); ?></td>
</tr>
<?php
    }
}
?>
</table>

</div>
</div>

<div class="w-100 float-left" id="account_table"></div>

<script>
var clienttype = '';

function clientchangeconsignor(value) {
    $('#client').empty();
    clienttype = value;

    $.ajax({
        type: 'post',
        url: 'ajax_user.php',
        data: {
            clienttype: clienttype,
            action: "getconsignor"
        },
        success: function(response) {
            var array = JSON.parse(response);
            var html = '<option value="">Select Client</option>';

            for (var i = 0; i < array.length; i++) {
                html += '<option value="' + array[i]["id"] + '">' + array[i]["client_name"] + '</option>';
            }
            $('#client').append(html);
        }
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

    $.ajax({
        type: 'post',
        url: 'ajax_user.php',
        data: {
            clientid: clientid,
            clienttype: clienttype,
            action: "gettotalvalue"
        },
        success: function(response) {
            $("#total_receivable").text(response);
            $("#hidden_total_receivable").val(response);
        }
    });
}

function calc() {
    var cashorcheque = parseFloat($(".cash_or_cheque").val()) || 0;
    var tds_deducted = parseFloat($(".tds_deducted").val()) || 0;

    var sum = cashorcheque + tds_deducted;
    $(".total_amount").val(sum);
}
</script>

</body>
</html>
