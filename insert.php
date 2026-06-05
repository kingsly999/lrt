<?php
extract($_REQUEST);

if (!isset($_POST['ajax_api'])) {
      require_once "header.php";
} else {
      require_once 'Database/clsdatabase.php';
      require_once 'Database/clsuser.php';
}

$obj = new user();
$conn = $obj->getConnection();

if (!empty($_POST)) {
      $consignorname = isset($_POST["consignorname"]) ? $_POST["consignorname"] : '';
      $consignorphone = isset($_POST["consignorphone"]) ? $_POST["consignorphone"] : '';
      $consignorgst = isset($_POST["consignorgst"]) ? $_POST["consignorgst"] : '';
      $consignoraddress = isset($_POST["consignoraddress"]) ? $_POST["consignoraddress"] : '';
      $consignorcity = isset($_POST["consignorcity"]) ? $_POST["consignorcity"] : '';
      $pincode = !empty($_POST["pincode"]) ? $_POST["pincode"] : 0;
      $billing_type = isset($_POST["billing_type"]) ? $_POST["billing_type"] : '';
      $category = isset($_POST["category"]) ? $_POST["category"] : '';

      $consigneename = isset($_POST["consigneename"]) ? $_POST["consigneename"] : '';
      $consigneephone = isset($_POST["consigneephone"]) ? $_POST["consigneephone"] : '';
      $consigneegst = isset($_POST["consigneegst"]) ? $_POST["consigneegst"] : '';
      $consigneeaddress = isset($_POST["consigneeaddress"]) ? $_POST["consigneeaddress"] : '';
      $consigneecity = isset($_POST["consigneecity"]) ? $_POST["consigneecity"] : '';
      $cpincode = !empty($_POST["cpincode"]) ? $_POST["cpincode"] : 0;
      $cbilling_type = isset($_POST["cbilling_type"]) ? $_POST["cbilling_type"] : '';
      $ccategory = isset($_POST["ccategory"]) ? $_POST["ccategory"] : '';

      if (isset($_POST["consignor_id"]) && $_POST["consignor_id"] == 1) {
            $query = mysqli_query($conn, "insert into client_details(client_name,client_mobile,client_gst,client_address,client_city,pin_code,billing_type,category,client_type,rate,category_rate) values ('$consignorname','$consignorphone','$consignorgst','$consignoraddress','$consignorcity','$pincode','$billing_type','$category','Consignor','','')");
            $new_id = mysqli_insert_id($conn);

            if (isset($_POST['ajax_api'])) {
                  header('Content-Type: application/json');
                  echo json_encode(['status' => 'success', 'id' => $new_id, 'name' => ucfirst($consignorname)]);
                  exit;
            }

            echo "<script>alert('Inserted Successfully');</script>";
            echo "<script>window.location='add-stock.php';</script>";

      } else if (isset($_POST["consignee_id"]) && $_POST["consignee_id"] == 2) {
            $query = mysqli_query($conn, "insert into client_details(client_name,client_mobile,client_gst,client_address,client_city,pin_code,billing_type,category,client_type,rate,category_rate) values ('$consigneename','$consigneephone','$consigneegst','$consigneeaddress','$consigneecity','$cpincode','$cbilling_type','$ccategory','Consignee','','')");
            $new_id = mysqli_insert_id($conn);

            if (isset($_POST['ajax_api'])) {
                  header('Content-Type: application/json');
                  echo json_encode(['status' => 'success', 'id' => $new_id, 'name' => ucfirst($consigneename)]);
                  exit;
            }

            echo "<script>alert('Inserted Successfully');</script>";
            echo "<script>window.location='add-stock.php';</script>";

      } else if (isset($_POST["lrid"])) {
            $deletereason = '';
            if (isset($_POST['deletereason']) && $_POST['deletereason'] != '') {
                  $deletereason = $_POST['deletereason'];
            }
            $query = mysqli_query($conn, "update stock set `delete_reason`='" . mysqli_real_escape_string($conn, $deletereason) . "',`delivery_status`='Cancelled' where stock_num='" . mysqli_real_escape_string($conn, $_POST["lrid"]) . "'");


            echo "<script>window.location='assign-stock.php';</script>";

      }


}
?>