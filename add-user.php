<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once "header.php";
require_once "Database/clsuser.php";

$obj = new user();

// Redirect if admin not logged in
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// Handle add/update/delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['adduser'])) {
        $obj->adduser();
    } elseif (isset($_POST['updateuser']) && isset($_POST['id'])) {
        $obj->updateuser($_POST['id']);
    }
}

if (isset($_GET['del'])) {
    $obj->delete_user_details($_GET['del']);
}

// Fetch users
$users = $obj->getuserdetails();

// Fetch selected user for edit
$selectUser = null;
if (isset($_GET['id'])) {
    $selectUserResult = $obj->select_user_details($_GET['id']);
    $selectUser = $selectUserResult->fetch_assoc();
}

?>

<style>
    .clientsli {
        background-color: #663399;
    }

    .clients {
        color: yellow !important;
        font-weight: bold !important;
    }

    td {
        padding: 5px;
    }
</style>

<div class="wraper">
    <form method="post">
        <input type="hidden" name="id" value="<?= $selectUser['id'] ?? '' ?>">
        <b>Add New Client</b><br />
        <div class="col-lg-2 col-xl-2 col-md-6 col-12 p-2 float-left">
            Client Name<br />
            <input type="text" name="consignorname" value="<?= $selectUser['client_name'] ?? '' ?>" class="textbox"
                id="consig" style="width:90%; text-transform: capitalize;" />
        </div>
        <div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left">
            Client Address<br />
            <input type="text" name="consignoraddress" value="<?= $selectUser['client_address'] ?? '' ?>"
                class="textbox" style="width:90%; text-transform: capitalize;" />
        </div>
        <div class="col-lg-2 col-xl-2 col-md-6 col-12 p-2 float-left">
            Client City<br />
            <select name="consignorcity" class="select2" style="width: 90% !important;">
                <option value="">Select City</option>
                <?php
                $cities = $obj->getCities(); // Add getCities() method in user class
                foreach ($cities as $city) {
                    $selected = (isset($selectUser['client_city']) && $selectUser['client_city'] == $city['id']) ? "selected" : "";
                    echo "<option value='{$city['id']}' $selected>" . ucfirst($city['city']) . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-lg-2 col-xl-2 col-md-6 col-12 p-2 float-left">
            Pin Code<br />
            <input type="text" name="pincode" value="<?= $selectUser['pin_code'] ?? '' ?>" class="textbox"
                style="width:90%;" />
        </div>
        <div class="col-lg-2 col-xl-2 col-md-6 col-12 p-2 float-left">
            Phone<br />
            <input type="text" name="consignorphone" value="<?= $selectUser['client_mobile'] ?? '' ?>" class="textbox"
                style="width:80%;" />
        </div>
        <div class="col-lg-2 col-xl-2 col-md-6 col-12 p-2 float-left">
            GST<br />
            <input type="text" name="consignorgst" value="<?= $selectUser['client_gst'] ?? '' ?>" class="textbox"
                style="width:90%; text-transform: uppercase;" />
        </div>
        <div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left">
            Category<br />
            <select name="category" class="select2" style="width:90% !important;">
                <?php
                $categories = ["SS Goods", "Hardware", "MS Goods", "Leather", "Sanitary Ware", "Plywood", "Plastic Goods", "Chemical", "Auto Parts", "Fancy Goods", "Stationary Goods", "Kum Kum", "Electrical Goods", "HLM Goods", "Aluminium", "Provision", "Cycle Parts", "Household Goods"];
                foreach ($categories as $cat) {
                    $selected = (isset($selectUser['category']) && $selectUser['category'] == $cat) ? "selected" : "";
                    echo "<option value='$cat' $selected>$cat</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left">
            <b>Billing Type</b><br />
            <input type="radio" name="billing_type" value="Weight" <?= (isset($selectUser['billing_type']) && $selectUser['billing_type'] == 'Weight') ? "checked" : "" ?>> Weight
            <input type="radio" name="billing_type" value="Box Count" <?= (isset($selectUser['billing_type']) && $selectUser['billing_type'] == 'Box Count') ? "checked" : "" ?>> Box Count
        </div>
        <div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left">
            <b>Client Type</b><br />
            <input type="radio" name="client_type" value="Consignee" <?= (isset($selectUser['client_type']) && $selectUser['client_type'] == 'Consignee') ? "checked" : "" ?>> Consignee
            <input type="radio" name="client_type" value="Consignor" <?= (isset($selectUser['client_type']) && $selectUser['client_type'] == 'Consignor') ? "checked" : "" ?>> Consignor
        </div>
        <div class="col-lg-1 col-xl-1 col-md-6 col-12 text-center py-4 float-left">
            <input type="submit" name="<?= isset($selectUser['id']) ? 'updateuser' : 'adduser' ?>"
                value="<?= isset($selectUser['id']) ? 'Update User' : 'Add User' ?>" class="button" />
        </div>
        <hr>
    </form>

    <div class="w-100 px-1 float-left" id="tablediv">
        <table class="table table-striped">
            <tr>
                <th>Name</th>
                <th>Address</th>
                <th>City</th>
                <th>Phone</th>
                <th>GST</th>
                <th>Category</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            <?php if (!$users || $users->num_rows == 0) { ?>
                <tr>
                    <td colspan="8" align="center">No details!</td>
                </tr>
            <?php } else {
                while ($val = $users->fetch_assoc()) {
                    $cityName = $obj->getCityName($val['client_city']); // Add getCityById($id) method in user class
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($val['client_name']) ?></td>
                        <td><?= htmlspecialchars($val['client_address']) ?></td>
                        <td><?= htmlspecialchars($cityName) ?></td>
                        <td><?= htmlspecialchars($val['client_mobile']) ?></td>
                        <td><?= htmlspecialchars($val['client_gst']) ?></td>
                        <td><?= htmlspecialchars($val['category']) ?></td>
                        <td><a href="add-user.php?id=<?= $val['id'] ?>"><img src="images/edit.png" height=20></a></td>
                        <td><a href="add-user.php?del=<?= $val['id'] ?>"
                                onclick="return confirm('Are you sure want to delete?')"><img src="images/delete.png"></a></td>
                    </tr>
                <?php }
            } ?>
        </table>
    </div>
</div>

<script>
    // Example AJAX for filtering clients
    function conginorcall() {
        var consigname = document.getElementById('consig').value;
        fetch('ajax_data_client.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'consigname=' + encodeURIComponent(consigname)
        })
            .then(response => response.text())
            .then(html => {
                document.getElementById('tablediv').innerHTML = html;
            });
    }
</script>