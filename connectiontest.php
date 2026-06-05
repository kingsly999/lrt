<?php

extract($_REQUEST);

require_once"Database/clsusertest.php";

$obj=new user();



$stocktopay=$obj->admin();	



 

  

 

 
   

?>

<head>

     <link rel="stylesheet" href="css/bootstrap.min.css">

     <link rel="stylesheet" href="css/jquery-ui.min.css">
 <script>

     window.onload = function () {

    window.print();

}

 </script>
</head>
<body>


</body>

</html>