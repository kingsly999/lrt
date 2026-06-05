<?php  
$con = mysqli_connect('localhost','root', '','lrtlogis_billing');
if(isset($_POST["employee_id"]))  
 {  
      $query = "SELECT * FROM client_details WHERE id = '".$_POST["employee_id"]."'";  
      $result = mysqli_query($con,$query);  
      $row = mysqli_fetch_array($result);
      echo json_encode($row); 
     
 }  
 ?>
 