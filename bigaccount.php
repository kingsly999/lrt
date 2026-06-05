<?php
declare(strict_types=1);
// session_start();

require_once "header.php";
$obj = new user();

// Redirect if not admin
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

// Fetch branch list (admin table has code + city — stock.code stores the branch code)
$branch_list = mysqli_query(
    $obj->getConnection(),
    "SELECT DISTINCT code, city FROM admin WHERE code != '' AND city != '' ORDER BY city ASC"
);

// Save Rate Update
// if (isset($ratesave)) {
//     $obj->rateupdate();
// }

// Handle Rate Save (POST)
$rateSave = filter_input(INPUT_POST, 'ratesave', FILTER_SANITIZE_SPECIAL_CHARS);

if ($rateSave !== null) {
    $obj->rateupdate();
}
?>
<style>
    .select2-drop {
        width: 21% !important;
    }
</style>

<div class="wraper">
    <form method="post" enctype="multipart/form-data">
        <div class="w-100 float-left px-2">
            <b>Big Data</b><br />

            <!-- CITY DROPDOWN -->
            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left">
                City <br />
                <select name="city" id="city" onchange="account()" class="select2" style="width:95%;">
                    <option value="">All Branches</option>
                    <?php while ($branch = mysqli_fetch_assoc($branch_list)): ?>
                        <option value="<?= htmlspecialchars($branch['code']) ?>">
                            <?= htmlspecialchars($branch['city'] ?: $branch['code']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- FROM DATE -->
            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left">
                From Date<br />
                <input type="date" name="fromdate" id="fromdate" class="textbox"
                    onchange="account()" style="width:100%;" />
            </div>

            <!-- TO DATE -->
            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left">
                To Date<br />
                <input type="date" name="todate" id="todate" class="textbox"
                    onchange="account()" style="width:100%;" />
            </div>

            <!-- CONSIGNOR -->
            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left">
                By Consignor<br />
                <input type="text" name="consignor_user" id="consignor-user" class="textbox" onkeyup="account()" />
            </div>
        </div>
    </form>
</div>

<div class="w-100 float-left" id="account_table"></div>

<script>
    // Override the global account() from myscript.js with a validated version
    function account() {
        var city      = $('#city').val();
        var fromdate  = $('#fromdate').val();
        var todate    = $('#todate').val();
        var consignor = $('#consignor-user').val();

        // Only fire AJAX when both dates are properly set
        if (!fromdate || !todate) return;

        $.ajax({
            type: 'post',
            url:  'ajax_data.php',
            data: {
                action:    'account',
                city:      city,
                fromdate:  fromdate,
                todate:    todate,
                consignor: consignor
            },
            success: function (response) {
                $('#account_table').html(response);
            },
            error: function () {
                $('#account_table').html('<p style="color:red;">Error loading data. Please try again.</p>');
            }
        });
    }

    // Set today as default and trigger initial load
    $(function () {
        var today = new Date().toISOString().slice(0, 10); // yyyy-mm-dd
        $('#fromdate').val(today);
        $('#todate').val(today);
        account();
    });
</script>

</body>

</html>