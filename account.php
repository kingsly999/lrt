<?php
declare(strict_types=1);

require_once "header.php";
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
}

// Fetch data
$user = $obj->getaccountsuer();
$city = $obj->getcity();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
}

// Save rate update
if (isset($_POST['ratesave'])) {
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
        <div class="w-100  float-left  px-2">
            <b>Account</b><br />

            <!-- CITY -->
            <div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
                City <br />
                <select name="city" id="city" onchange="account()" class="select2" style="width:95%;">
                    <option value="0">Select city</option>

                    <?php
                    if ($city && $city->num_rows > 0) {
                        while ($val = $city->fetch_assoc()) {
                            ?>
                            <option value="<?= htmlspecialchars($val['code']) ?>">
                                <?= htmlspecialchars(ucfirst($val['city'])) ?>
                            </option>
                            <?php
                        }
                    }
                    ?>
                </select>
            </div>

            <!-- FROM DATE -->
            <div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
                From Date<br />
                <input type="text" name="fromdate" class="textbox date from-date" onchange="account()" required
                    style="width: 100% !important;" />
            </div>

            <!-- TO DATE -->
            <div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
                To Date<br />
                <input type="text" name="todate" class="textbox date to-date" onchange="account()" required
                    style="width: 100% !important;" />
            </div>

            <!-- CONSIGNOR -->
            <div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
                Consignor Details <br />
                <select name="consignor_user" id="consignor-user" onchange="account()" class="select2"
                    style="width:95%;">
                    <option value="0">User</option>

                    <?php
                    if ($user && $user->num_rows > 0) {
                        while ($val = $user->fetch_assoc()) {
                            ?>
                            <option value="<?= htmlspecialchars($val['id']) ?>">
                                <?= htmlspecialchars(ucfirst($val['client_name'])) ?>
                            </option>
                            <?php
                        }
                    }
                    ?>
                </select>
            </div>

        </div>
    </form>
</div>

<div class="w-100 float-left" id="account_table"></div>
<script>
    account();
</script>
</body>

</html>