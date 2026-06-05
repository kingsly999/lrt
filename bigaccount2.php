<?php
require_once "header.php";
$obj = new user();

// Redirect if not logged in
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

// Handle Rate Save (POST)
if (isset($_POST['ratesave'])) {
    $obj->rateupdate();
}

// Fetch distinct consignee cities JOIN city_details for readable names
// client_details.client_city stores numeric IDs referencing city_details.id
$city_result = mysqli_query(
    $obj->getConnection(),
    "SELECT DISTINCT cd.client_city AS city_id, cit.city AS city_name
     FROM client_details cd
     LEFT JOIN city_details cit ON cit.id = cd.client_city
     INNER JOIN stock s ON s.consignee_id = cd.id
     WHERE cd.client_city != '' AND cit.city IS NOT NULL
     ORDER BY cit.city ASC"
);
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

            <!-- CITY DROPDOWN — lists distinct consignee cities -->
            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left">
                City <br />
                <select name="city" id="city" onchange="account2()" class="select2" style="width:95%;">
                    <option value="">Select City</option>
                    <?php while ($val = mysqli_fetch_assoc($city_result)): ?>
                        <option value="<?= htmlspecialchars($val['city_id']) ?>">
                            <?= htmlspecialchars(ucfirst($val['city_name'])) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- FROM DATE — type=date prevents freeform text, always yields yyyy-mm-dd -->
            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left">
                From Date<br />
                <input type="date" name="fromdate" id="fromdate" class="textbox" onchange="account2()"
                    style="width:100%;" />
            </div>

            <!-- TO DATE -->
            <div class="col-lg-2 col-xl-2 col-md-2 col-6 p-2 float-left">
                To Date<br />
                <input type="date" name="todate" id="todate" class="textbox" onchange="account2()"
                    style="width:100%;" />
            </div>

            <!-- BY CONSIGNEE -->
            <div class="col-lg-3 col-xl-3 col-md-3 col-6 p-2 float-left">
                By Consignee<br />
                <input type="text" name="consignee_user" id="consignee-user" class="textbox" onkeyup="account2()" />
            </div>
        </div>
    </form>
</div>

<div class="w-100 float-left" id="account_table"></div>

<script>
    // Validated account2() — only fires AJAX when both dates are set
    function account2() {
        var city = $('#city').val();
        var fromdate = $('#fromdate').val();
        var todate = $('#todate').val();
        var consignee = $('#consignee-user').val();

        // Guard: require both dates before making request
        if (!fromdate || !todate) return;

        $.ajax({
            type: 'post',
            url: 'ajax_data.php',
            data: {
                action: 'account2',
                city: city,
                fromdate: fromdate,
                todate: todate,
                consignee: consignee
            },
            success: function (response) {
                $('#account_table').html(response);
            },
            error: function () {
                $('#account_table').html('<p style="color:red;">Error loading data. Please try again.</p>');
            }
        });
    }

    // Set today as default dates and trigger initial data load
    $(function () {
        var today = new Date().toISOString().slice(0, 10); // yyyy-mm-dd
        $('#fromdate').val(today);
        $('#todate').val(today);
        account2();
    });
</script>
</body>

</html>