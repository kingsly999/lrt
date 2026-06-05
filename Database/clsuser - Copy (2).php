<?
require_once"clsdatabase.php";
class user extends database
{
	
function user()
{
date_default_timezone_set('Asia/Kolkata');
parent::database();
}

function admin()
{
extract($_REQUEST);
$sql=mysql_query( "SELECT * FROM  admin WHERE `username`='$username' and `password`='$password'" );
$sqlno=mysql_num_rows($sql);
$sqlfetch=mysql_fetch_assoc($sql);
if(!$sqlno){
echo "<script>window.location='index.php?log=err';</script>";
}
else{
	//session_start();
	$_SESSION['adminid']=$sqlfetch['id'];
	$_SESSION['admincode']=$sqlfetch['code'];
	$_SESSION['admin']=$username;
	$_SESSION['type']=$sqlfetch['type'];
	$_SESSION['company_address']=$sqlfetch['company_address'];
	$_SESSION['company_phone']=$sqlfetch['company_phone'];
	if ($sqlfetch['type']==1) {
		echo "<script>window.location='superadmin.php';</script>";
	} elseif($sqlfetch['type']==2) {
echo "<script>window.location='assign-stock.php';</script>";
	} elseif($sqlfetch['type']==4) {
      echo "<script>window.location='dashboard.php';</script>";
//echo "<script>window.location='close_invoice.php';</script>";
	} else {
echo "<script>window.location='update-status.php';</script>";	    
	}
}
}
function addlorry(){
	extract($_REQUEST);
	$dateformatchange=str_replace("/","-",$date);
	$ldate=date('Y-m-d',strtotime($dateformatchange));
	$arr_date=date('Y-m-d',strtotime($ldate.'+ 1 day'));
	$code=$_SESSION['admincode'];
	switch($to_lo){
	    case Trichy:
	        $arr_code='TPJ';
	}
	mysql_query("INSERT INTO lorry_details(`lorry_no`, `driver_name`, `driver_phone`, `created_on`, `from`, `to`,`code`,`arr_code`,`arr_date`) VALUES ('$lorryno','$drivername','$driverno','$ldate','$from_lo','$to_lo','$code','$arr_code','$arr_date')")or die(error);
	echo "<script>window.location='add-lorry.php?add=suc';</script>";
	}
	function addinvoice(){
	extract($_REQUEST);
	$dateformatchange=str_replace("/","-",$date);
	$ldate=date('Y-m-d',strtotime($dateformatchange));
	$code=$_SESSION['admincode'];
	$cit=mysql_query("select * from city_details where city='$to_city'");
	$city=mysql_fetch_assoc($cit);
	$cityid=$city['id'];
	$cit1=mysql_query("select * from city where main_city='$cityid'");

	$city1=mysql_fetch_assoc($cit1);
	$cid=$city1['main_city'];
	$in=mysql_query("select * from add_invoice order by invoice_no desc limit 1");$count=mysql_num_rows($in);
if(!$count){
	$invono=1001;
}else{ 
    $invoice=mysql_fetch_assoc($in);
    $invono=$invoice['invoice_no']+1;
}
/*	switch($to_lo){
	    case Trichy:
	        $arr_code='TPJ';
	}*/

	mysql_query("INSERT INTO add_invoice(`invoice_no`,`lorry_no`, `driver_name`, `driver_phone`, `date`, `fromcity`, `tocity`,`code`,`city_id`,`status`) VALUES ('$invono','$lorryno','$driver_name','$phone','$ldate','$from_city','$to_city','$code','$cid','Open')")or die(error);
	echo "<script>window.location='add-invoice.php?add=suc';</script>";
	}
		function addinvoicee($inno){
	extract($_REQUEST);

	mysql_query("update add_invoice set advance_given='$adv_given',freight_charges='$fcharges',forward_freight='$forwardfreight',to_pay='$to_pay',freight_balance='$freight_balance' where invoice_no='$inno'")or die(error);
	echo "<script>window.location='print_invoice.php?ino=$inno';</script>";
	}
	function updateinvoice($id){
	extract($_REQUEST);
	$dateformatchange=str_replace("/","-",$date);
	$dat=date('Y-m-d',strtotime($dateformatchange));
	$cit=mysql_query("select * from city_details where city='$to_city'");
	$city=mysql_fetch_assoc($cit);
	$cityid=$city['id'];
	$cit1=mysql_query("select * from city where main_city='$cityid'");
	$city1=mysql_fetch_assoc($cit1);
	$cid=$city1['main_city'];
	$sql=mysql_query("update add_invoice set driver_name='$driver_name',driver_phone='$phone',`fromcity`='$from_city',`tocity`='$to_city',lorry_no='$lorryno',date='$dat',city_id='$cid',status='$status',update_flag=0 where invoice_no='$id'");
		
		echo "<script>window.location='add-invoice.php';</script>";
}
function getinvoicedetails(){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
//date='$date' and
	$sql=mysql_query("select * from add_invoice where  code ='$code' and status='Open'");
		return $sql;
}
function getadmininvoicedetails(){
	$date=date('Y-m-d',time());


	$sql=mysql_query("select * from add_invoice where date='$date'  and status='Open'");
		return $sql;
}

function gettransitinvoicedetails(){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	//date='$date' and
	//and cl.lorry_status='Open'
	$sql=mysql_query("select ad.*,cl.lorry_status from add_invoice ad join close_lorry cl on ad.id=cl.invoice_id where  ad.code ='$code' and ad.status='Ontransit' group by ad.invoice_no");
		return $sql;
}

function gettransitinvoicedetailsclose(){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	//date='$date' and
	$sql=mysql_query("select ad.*,cl.lorry_status from add_invoice ad join close_lorry cl on ad.id=cl.invoice_id where  ad.code ='$code'  and cl.lorry_status='Open'");
		return $sql;
}

function getadmintransitinvoicedetails(){
	$date=date('Y-m-d',time());
//	$code=$_SESSION['admincode'];
	$sql=mysql_query("select * from add_invoice where date='$date'  and (status='Ontransit' || status='Closed')");
		return $sql;
}
function select_closed_lorry($id){
    $sql=mysql_query("select * from  close_lorry where invoice_id='".$id."'");
		return $sql;
    
}

function select_invoice_date($id){
    $sql=mysql_query("select * from  add_invoice where id='".$id."'");
		return $sql;
    
}


function getinvoicestock(){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	
	$sql=mysql_query("select * from add_invoice where code='$code' and date='$date' ");
		while($res=mysql_fetch_assoc($sql)){
			$index=$res['id'];
			//$sts[$index]=$res['invoice_no'];
			$sts[$index]=$res['lorry_no']."-".$res['tocity'];
		}
		return $sts;
}




function getinvoicestockbycity($consigneecity){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	
    $cit=mysql_query("select * from city where main_city='".$consigneecity."'");
	$city=mysql_fetch_assoc($cit);	
	$selectcity='';
	$currentcityid='';
    
   if(empty($city)){
     
         $citarray=mysql_query("select * from city");
    		while($rescity=mysql_fetch_assoc($citarray)){
    		    $rescityarray=explode(",",$rescity['sub_city']);
    		    foreach($rescityarray as $singlecity){
    		        if($singlecity==$consigneecity){
    		            
    		            $currentcityid=$rescity["main_city"];
    		        }
    		        
    		    }
    		}
    }else{
        $currentcityid=$consigneecity;
    }
    
//and date='$date'
	$sql=mysql_query("select * from add_invoice where code='$code' and status='Open'  and city_id='".$currentcityid."'");
		while($res=mysql_fetch_assoc($sql)){
			$index=$res['id'];
			//$sts[$index]=$res['invoice_no'];
			$sts[$index]=$res['lorry_no']."-".$res['tocity'];
		}
		return $sts;
}


function getinvoicebydate($date){
    $dateformatchange=str_replace("/","-",$_POST['date']);
	$date=date('Y-m-d',strtotime($dateformatchange));
	$sql=mysql_query("select * from add_invoice where date='$date' ");
		return $sql;
}
function select_invoice_details($id){
	extract($_REQUEST);
	$sql=mysql_query("select * from add_invoice where invoice_no='$id'");
		
		return $sql;
	
}

function select_invoice_details_id($id){
	extract($_REQUEST);
	$sql=mysql_query("select * from add_invoice where id='$id'");
		
		return $sql;
	
}

	function getlno(){
	extract($_REQUEST);
	$sql=mysql_query( "SELECT * FROM  travel WHERE `type`='1'" );
	return $sql;
	}
	function getdeli(){
	extract($_REQUEST);
	$sql=mysql_query( "SELECT * FROM  stock" );
	return $sql;
	}
	function getname(){
	extract($_REQUEST);
	$sql=mysql_query( "SELECT * FROM  travel WHERE `type`='2'" );
	return $sql;
	}
	function getphone(){
	extract($_REQUEST);
	$sql=mysql_query( "SELECT * FROM  travel WHERE `type`='3'" );
	return $sql;
	}
function addstock(){
	extract($_REQUEST);
	$dateformatchange=str_replace("/","-",$date);
	$ldate=date('Y-m-d',strtotime($dateformatchange));
    $desc_no_items=implode("~~~~",$itemno);
    $desc_names=implode("~~~~",$itemdesc);
$code=$_SESSION['admincode'];

$sql=mysql_query( "SELECT * FROM  client_details WHERE `id`='$consignee_user'" );
$sqlno=mysql_num_rows($sql);
$sqlfetch=mysql_fetch_assoc($sql);
if ($code=='TVS' || $code=='FIN' || $sqlfetch['client_city']=='Pudukkottai' || $paytype=='3') {
$amounts=$amount+0;
} else {
   //$amounts=$amount+5; 
   $amounts=$amount+0;
}
$itemdesc=implode("~~~~",$itemdesc);
$itemno=implode("~~~~",$itemno);
$rate=implode("~~~~",$rate);

$stockno=mysql_fetch_assoc(mysql_query("select max(stock_num) as snum from stock where code='$code' "));
if($stockno['snum']!=''){
		$stocknumfromdb=$stockno['snum']+1;
	}else {
	$stocknumfromdb=1;
	}




	mysql_query("insert into stock(stock_num,desc_no_of_items,desc_names,consignor_id,consignee_id, eway_bill, weight,delivery_type,pay_type,created_on,code,additional_charges,total,rate,delivery_status,private_mark) values ('$stocknumfromdb','$itemno','$itemdesc','$consignor_user','$consignee_user','$ewayno','$weight','$deliverytype','$paytype','$ldate','$code','$additional','$total','$rate','Booked','$private')");
    // echo "<script>window.location='assign-stock.php?lrno=".$stocknum."'; target = '_blank';</script>";
    
   
		//echo "<script>window.location='add-stock.php';</script>";
		  //echo "<script>window.location='print-stock.php?lrno=".$stocknumfromdb."'; target = '_blank';</script>";
		//return $stocknumfromdb;	
		//printpage($stocknumfromdb;);
		
		echo "<script>var url='print-stock.php?lrno=".$stocknumfromdb."';window.open(url, '_blank');</script>";
		
	
	}

function printpage($stocknumfromdb){
    
    echo "<script>window.location='print-stock.php?lrno=".$stocknumfromdb."'; target = '_blank';</script>";
}
	
	function updatestock($lrno,$code){
	extract($_REQUEST);

//$code=$_SESSION['admincode'];
$dateformatchange=str_replace("/","-",$date);
	$ldate=date('Y-m-d',strtotime($dateformatchange));
	
$desc_no_items=implode("~~~~",$itemno);
    $desc_names=implode("~~~~",$itemdesc);
    $rates=implode("~~~~",$rate);
    //echo"update stock set consignor_id='$consignor_user', consignee_id='$consignee_user', amount='$amount', eway_bill='$ewayno', weight='$weight',delivery_type='$deliverytype',pay_type='$paytype',desc_no_of_items='$desc_no_items',desc_names='$desc_names',private_mark='$private' where stock_num='$lrno' and code='$code'";
  
	mysql_query("update stock set consignor_id='$consignor_user',created_on='$ldate', consignee_id='$consignee_user', amount='$amount', eway_bill='$ewayno', weight='$weight',delivery_type='$deliverytype',pay_type='$paytype',desc_no_of_items='$desc_no_items',desc_names='$desc_names',private_mark='$private',rate='$rates',total='$total',additional_charges='$additional',update_flag=0 where stock_num='$lrno' and code='$code'");
	
	//echo "<script>window.location='updatereceivedamount.php?code=".$code."&searchlrno=".$lrno."';</script>";
		echo "<script>window.location='assign-stock.php';</script>";
	
	}
	
function assignstock(){
	extract($_REQUEST);
	$ldate=date('Y-m-d',time());
	mysql_query("insert into assign_stock(stock_id,invoice_id,assigned_date) values ('$stock','$invoice','$ldate')");
  //mysql_query("update stock set delivery_status='ontransit',update_flag=0 where id='$stock'");
	echo "<script>window.location='assign-stock.php?assign=suc';</script>";
}
function addcitydetails(){
	extract($_REQUEST);
	$subcity=implode(",",$subcity);
	mysql_query("insert into city(main_city,sub_city) values ('$maincity','$subcity')");
	echo "<script>window.location='city_details.php?assign=suc';</script>";
}
function updatecitydetails(){
	extract($_REQUEST);
		$subcity=implode(",",$subcity);
	mysql_query("update city set main_city='$maincity',sub_city='$subcity' where id='$id'");
	echo "<script>window.location='city_details.php';</script>";
}
function updatedelistatus($searchlrno){
	extract($_REQUEST);
	$date=date('Y-m-d',time());
	mysql_query("update stock set delivery_status='$delivery',delivery_date='$date',delivered_to='$delito' where stock_num='$searchlrno'");
	echo "<script>window.location='update-status.php';</script>";
}
function select_city($id){
	extract($_REQUEST);
	$sql=mysql_query("select * from city where id='$id'");
		return $sql;
		
}
function delete_city($del){
	extract($_REQUEST);
	$sql=mysql_query("delete from city where id='$del'");
echo "<script>window.location='city_details.php';</script>";
}
function addcatdetails(){
	extract($_REQUEST);
	mysql_query("insert into category(category,goods_description) values ('$category','$cate')");
	echo "<script>window.location='category.php?assign=suc';</script>";
}
function updatecatdetails(){
	extract($_REQUEST);
	mysql_query("update category set category='$category',goods_description='$cate' where id='$id'");
	echo "<script>window.location='category.php';</script>";
}
function select_cat($id){
	extract($_REQUEST);
	$sql=mysql_query("select * from category where id='$id'");
		return $sql;
		
}
function delete_cat($del){
	extract($_REQUEST);
	$sql=mysql_query("delete from category where id='$del'");
echo "<script>window.location='category.php';</script>";
}
function addcity(){
	extract($_REQUEST);
	mysql_query("insert into city_details(city) values ('$city')");
	echo "<script>window.location='cityrates.php?assign=suc';</script>";
}
function selectrate($id){
	extract($_REQUEST);
	$sql=mysql_query("select * from client_details where id='$id'");
		return $sql;
		
}
function updatecityrates(){
	extract($_REQUEST);
    $data=array_combine($goode,$rate);
//$rat=implode(",",$data);
$r=http_build_query($data,' ',',');
$rat=str_replace("=","~",$r);
mysql_query("update client_details set category_rate='$rat' where id='$id'");
	  echo"<script>alert('Updated Successfully');</script>";
	echo "<script>window.location='add-user.php';</script>";
}
function addcityrates(){
	extract($_REQUEST);
	 $ssrates=implode(",",$ssrate);
	 $hrrates=implode(",",$hrrate);
	 $msrates=implode(",",$msrate);
	 $lrates=implode(",",$lrate);
	 $swrates=implode(",",$swrate);
	 $prates=implode(",",$prate);
	 $pgrates=implode(",",$pgrate);
	 $crates=implode(",",$crate);
	 $aprates=implode(",",$aprate);
	 $fgrates=implode(",",$fgrate);
	 $sgrates=implode(",",$sgrate);
	 $kkrates=implode(",",$kkrate);
	 $egrates=implode(",",$egrate);
	 $hgrates=implode(",",$hgrate);
	 $alrates=implode(",",$alrate);
	mysql_query("update city_details set ss_goods='$ssrates',hardware='$hrrates',ms_goods='$msrates',leather='$lrates',sanitaryware='$swrates',plywoods='$prates',plastic_goods='$pgrates',
	chemical='$crates',auto_parts='$aprates',fancy_goods='$fgrates',stationary_goods='$sgrates',kumkum='$kkrates',electric_goods='$egrates',hlm_goods='$hgrates',aluminium='$alrates' where id='$id'");
	echo "<script>window.location='cityrates.php?assign=suc';</script>";
}
function updatecity(){
	extract($_REQUEST);
	 mysql_query("update city_details set city='$city' where id='$id'");
	echo "<script>window.location='cityrates.php';</script>";
}
function selectcity($cityid){
	extract($_REQUEST);

	$sql=mysql_query("select * from city_details where id='$cityid'");
		return $sql;
		
}
function deletecity($del){
	extract($_REQUEST);
	$sql=mysql_query("delete from city_details where id='$del'");
echo "<script>window.location='cityrates.php';</script>";
}
function addlno(){
	extract($_REQUEST);
	mysql_query("insert into travel(type,details) values ('1','$lorryno')");
	echo "<script>window.location='travel.php?assign=suc';</script>";
}
function updatelno(){
	extract($_REQUEST);
	mysql_query("update travel set type='1',details='$lorryno' where id='$lno'");
	echo "<script>window.location='travel.php';</script>";
}
function select_lno($lno){
	extract($_REQUEST);
	$sql=mysql_query("select * from travel where id='$lno'");
		return $sql;
}
function delete_lno($del){
	extract($_REQUEST);
	$sql=mysql_query("delete from travel where id='$del'");
echo "<script>window.location='travel.php';</script>";
}
function addname(){
	extract($_REQUEST);
	mysql_query("insert into travel(type,details) values ('2','$name')");
	echo "<script>window.location='travel.php?assign=suc';</script>";
}
function updatename(){
	extract($_REQUEST);
	mysql_query("update travel set type='2',details='$name' where id='$nam'");
	echo "<script>window.location='travel.php';</script>";
}
function select_name($nam){
	extract($_REQUEST);
	$sql=mysql_query("select * from travel where id='$nam'");
		return $sql;
}
function delete_name($ndel){
	extract($_REQUEST);
	$sql=mysql_query("delete from travel where id='$ndel'");
echo "<script>window.location='travel.php';</script>";
}
function addphn(){
	extract($_REQUEST);
	mysql_query("insert into travel(type,details) values ('3','$phoneno')");
	echo "<script>window.location='travel.php?assign=suc';</script>";
}
function updatephn(){
	extract($_REQUEST);
	mysql_query("update travel set type='3',details='$phoneno' where id='$phn'");
	echo "<script>window.location='travel.php';</script>";
}
function select_phn($phn){
	extract($_REQUEST);
	$sql=mysql_query("select * from travel where id='$phn'");
		return $sql;
}
function delete_phn($pdel){
	extract($_REQUEST);
	$sql=mysql_query("delete from travel where id='$pdel'");
echo "<script>window.location='travel.php';</script>";
}
function insertstock($stock,$invoiceid){
	extract($_REQUEST);
	$ldate=date('Y-m-d',time());
	//echo "insert into assign_stock(stock_id,invoice_id,assigned_date) values ('$stock','$invoiceid','$ldate')";
	mysql_query("insert into assign_stock(stock_id,invoice_id,assigned_date) values ('$stock','$invoiceid','$ldate')");
}	
function getallstocks(){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	$sql=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id not in (select stock_id from assign_stock) and stock.code='$code' and delivery_status='Booked' order by stock.stock_num desc");
  
		return $sql;
}
function getstocksdeli(){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	if($code=='TEN')
	{
	$sub=mysql_query("SELECT sub_city FROM `city` where main_city in (select id from city_details where city='Tirunelveli')");
	$subc1=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc1['sub_city']);
	$scity=mysql_query("select city from city_details where id in 
	('".implode("','",$subcity)."')");
	while($sccity=mysql_fetch_array($scity)){
	$fo=$sccity[city];
    $subc[] = $fo;
}
	$sql=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id in (select stock_id from assign_stock) and  (cdd.client_city='Tirunelveli' or cdd.client_city in ('".implode("','",$subc)."')) and stock.created_on < CURRENT_DATE() and stock.delivery_status='1' order by stock.stock_num desc");
	}
	else if($code=='TUT'){
	 $sub=mysql_query("SELECT sub_city FROM `city` where main_city in (select id from city_details where city='Tuticorin')");
	$subc1=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc1['sub_city']);
	$scity=mysql_query("select city from city_details where id in 
	('".implode("','",$subcity)."')");
	while($sccity=mysql_fetch_array($scity)){
	$fo=$sccity[city];
    $subc[] = $fo;
}
	  $sql=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id in (select stock_id from assign_stock) and  (cdd.client_city='Tuticorin' or cdd.client_city in ('".implode("','",$subc)."')) and stock.created_on < CURRENT_DATE() and stock.delivery_status='1' order by stock.stock_num desc");
	}
	else if($code=="NGR")
	{
	$sub=mysql_query("SELECT sub_city FROM `city` where main_city in (select id from city_details where city='Nagercoil')");
	$subc1=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc1['sub_city']);
	$scity=mysql_query("select city from city_details where id in 
	('".implode("','",$subcity)."')");
	while($sccity=mysql_fetch_array($scity)){
	$fo=$sccity[city];
    $subc[] = $fo;
} 
	$sql=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id in (select stock_id from assign_stock) and  (cdd.client_city='Nagercoil' or cdd.client_city in ('".implode("','",$subc)."')) and stock.created_on < CURRENT_DATE() and stock.delivery_status='1' order by stock.stock_num desc");
	}
		return $sql;
}
function getdelistockbylrno($id){
	extract($_REQUEST);
$sql=mysql_query("select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.id in (select stock_id from assign_stock) and stock.stock_num='$id'");
		return $sql;
}
function getinvoicestocks($id){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	$addin=mysql_query("select * from add_invoice where id='$id'");
	$invoice=mysql_fetch_assoc($addin);
	$cityid=$invoice['city_id'];
	$cit1=mysql_query("select * from city where id='$cityid'");
	$city1=mysql_fetch_assoc($cit1);
	$cid=$city1['main_city'];
	
	$sub=mysql_query("select sub_city from city where main_city='$cid'");
	$subc1=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc1['sub_city']);
	$scity=mysql_query("select city,id from city_details where id in ('".implode("','",$subcity)."')");

	$sccity=mysql_fetch_assoc($scity);
	//$subc=explode(",",$sccity['city']);
		while($sccity=mysql_fetch_array($scity)){
        		$subc[]=$sccity['id'];
        }
	

//'".implode("','",$subc)."'




	$sql=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id not in (select stock_id from assign_stock)  and (cdd.client_city in (select id from city_details where id='$cid') or cdd.client_city in ('".implode("','",$subcity)."'))
  and stock.code='$code' order by stock.stock_num desc");

		return $sql;
}

function getinvoicestocksassign($id){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	$addin=mysql_query("select * from add_invoice where id='$id'");
	$invoice=mysql_fetch_assoc($addin);
	$cityid=$invoice['city_id'];
	$cit1=mysql_query("select * from city where id='$cityid'");
	$city1=mysql_fetch_assoc($cit1);
	$cid=$city1['main_city'];
	
	$sub=mysql_query("select sub_city from city where main_city='$cid'");
	$subc1=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc1['sub_city']);
	$scity=mysql_query("select city,id from city_details where id in ('".implode("','",$subcity)."')");

	$sccity=mysql_fetch_assoc($scity);
	//$subc=explode(",",$sccity['city']);
		while($sccity=mysql_fetch_array($scity)){
        		$subc[]=$sccity['id'];
        }
	

//'".implode("','",$subc)."'




	$sql=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id not in (select stock_id from assign_stock)  and (cdd.client_city in (select id from city_details where id='$cid') or cdd.client_city in ('".implode("','",$subcity)."'))
  and stock.code='$code' and stock.delivery_status='Booked' order by stock.stock_num desc");

		return $sql;
}




function delete_invoice_stock($del,$id){
	extract($_REQUEST);
	$sql=mysql_query("delete from assign_stock where stock_id='$del'");
	echo "<script>window.location='assigned-invoice.php?id=$id';</script>";
}
function delete_invoice_stock_assign($del,$id){
	extract($_REQUEST);
	$sql=mysql_query("delete from assign_stock where stock_id='$del'");
	echo "<script>window.location='assign_lr.php?id=$id';</script>";
}

function getinstocks($id){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	$addin=mysql_query("select * from add_invoice where id='$id'");
	$invoice=mysql_fetch_assoc($addin);
	$cityid=$invoice['city_id'];
	$cit1=mysql_query("select * from city where id='$cityid'");
	$city1=mysql_fetch_assoc($cit1);
	$cid=$city1['main_city'];
	
	/*$sub=mysql_query("select sub_city from city where id='$cityid'");
	$subc=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc['sub_city']);*/
	
	$sub=mysql_query("select sub_city from city where main_city='$cid'");
	$subc1=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc1['sub_city']);
	
	
	$scity=mysql_query("select city,id from city_details where id in ('".implode("','",$subcity)."')");
	
		$sccity=mysql_fetch_assoc($scity);

		while($sccity=mysql_fetch_array($scity)){
        		$subc[]=$sccity['id'];
        }
	
	
//	$sccity=mysql_fetch_assoc($scity);
//	$subc=explode(",",$sccity['city']);
	$sql=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id  in (select stock_id from assign_stock where invoice_id='$id') and (cdd.client_city in (select id from city_details where id='$cid') or cdd.client_city in ('".implode("','",$subcity)."'))
  and stock.code='$code' order by stock.stock_num desc");
  
 

 
// in (select stock_id from assign_stock where invoice_id='$id')
  
		return $sql;
}


function gettopaystock($id,$codenew=''){
	session_start();
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	$addin=mysql_query("select * from add_invoice where id='$id'");
	$invoice=mysql_fetch_assoc($addin);
	$cityid=$invoice['city_id'];
	$cit1=mysql_query("select * from city where id='$cityid'");
	$city1=mysql_fetch_assoc($cit1);
	$cid=$city1['main_city'];
	
	/*$sub=mysql_query("select sub_city from city where id='$cityid'");
	$subc=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc['sub_city']);*/
	
	$sub=mysql_query("select sub_city from city where main_city='$cid'");
	$subc1=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc1['sub_city']);
	
	
	$scity=mysql_query("select city,id from city_details where id in ('".implode("','",$subcity)."')");
	
		$sccity=mysql_fetch_assoc($scity);

		while($sccity=mysql_fetch_array($scity)){
        		$subc[]=$sccity['id'];
        }
	
	
//	$sccity=mysql_fetch_assoc($scity);
//	$subc=explode(",",$sccity['city']);
    $codeval='';
    if($code==''){
        $codeval=$codenew;
    }else{
        $codeval=$code;
    }

	$sql=mysql_query("SELECT sum(stock.total) as topay,stock.pay_type as pay,stock.consignor_id,stock.consignee_id,stock.id,cdd.id 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id  in (select stock_id from assign_stock where invoice_id='$id') and (cdd.client_city in (select id from city_details where id='$cid') or cdd.client_city in ('".implode("','",$subcity)."'))
  and stock.code='$codeval' and stock.pay_type=1 order by stock.stock_num desc");
  


 
// in (select stock_id from assign_stock where invoice_id='$id')
  
		return $sql;
}


function gettoforwardfreight($id){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	$addin=mysql_query("select * from add_invoice where id='$id'");
	$invoice=mysql_fetch_assoc($addin);
	$cityid=$invoice['city_id'];
	$cit1=mysql_query("select * from city where id='$cityid'");
	$city1=mysql_fetch_assoc($cit1);
	$cid=$city1['main_city'];
	
	/*$sub=mysql_query("select sub_city from city where id='$cityid'");
	$subc=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc['sub_city']);*/
	
	$sub=mysql_query("select sub_city from city where main_city='$cid'");
	$subc1=mysql_fetch_assoc($sub);
	$subcity=explode(",",$subc1['sub_city']);
	
	
	$scity=mysql_query("select city,id from city_details where id in ('".implode("','",$subcity)."')");
	
		$sccity=mysql_fetch_assoc($scity);

		while($sccity=mysql_fetch_array($scity)){
        		$subc[]=$sccity['id'];
        }
	
	
//	$sccity=mysql_fetch_assoc($scity);
//	$subc=explode(",",$sccity['city']);
	$sql=mysql_query("SELECT sum(stock.total) as topay,stock.pay_type as pay,stock.consignor_id,stock.consignee_id,stock.id,cdd.id 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id  in (select stock_id from assign_stock where invoice_id='$id') and cdd.client_city in ('".implode("','",$subcity)."')
  and stock.code='$code'  order by stock.stock_num desc");
  
 
  
/*echo "SELECT sum(stock.total) as topay,stock.pay_type as pay,stock.consignor_id,stock.consignee_id,stock.id,cdd.id 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id  in (select stock_id from assign_stock where invoice_id='$id') and cdd.client_city in ('".implode("','",$subcity)."')
  and stock.code='$code'  order by stock.stock_num desc";*/

 
// in (select stock_id from assign_stock where invoice_id='$id')
  
		return $sql;
}










function getstockbydate($dates){
	$date=date('Y-m-d',strtotime($dates));
	$sql=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress 
FROM   stock
LEFT OUTER JOIN assign_stock
  ON (stock.id = assign_stock.stock_id)
 left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id WHERE assign_stock.stock_id IS NULL and stock.created_on='$date' ");
		return $sql;
}
function getlorry(){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	$sql=mysql_query("select * from lorry_details where created_on='$date' and code='$code' ");
		while($res=mysql_fetch_assoc($sql)){
			$index=$res['id'];
			$sts[$index]=$res['lorry_no'];
		}
		return $sts;
}
function getlorrystock(){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	
	$sql=mysql_query("select * from lorry_details where code='$code' and status=0 ");
		while($res=mysql_fetch_assoc($sql)){
			$index=$res['id'];
			$sts[$index]=$res['lorry_no'];
		}
		return $sts;
}
function getlorryorder($id){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	//echo "select sequence from lorry_details where code='$code' and status=0 and id='$id'";
	$sql=mysql_query("select sequence,status from lorry_details where code='$code' and status=1 and id='$id' ");
		
		return $sql;
}
function getlorrydet(){
    $date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	$sql=mysql_query("select * from lorry_details where created_on='$date' and code='$code' ");
	return $sql;
}
function getlorrydet2($lid){
	extract($_REQUEST);
	$sql=mysql_query("select * from lorry_details where lorry_no='$lid' ");
	return $sql;
}
function getlorrydetails(){
	$date=date('Y-m-d',time());
	$code=$_SESSION['admincode'];
	$sql=mysql_query("select * from lorry_details where created_on='$date' and code ='$code' ");
		return $sql;
}
function getuserdetails(){
	
	$sql=mysql_query("select * from client_details order by client_name");
		return $sql;
}
function getconsignordetails(){
	
	$sql=mysql_query("select * from client_details where client_type='Consignor' order by client_name");
		return $sql;
}
function getconsigneedetails(){
	
	$sql=mysql_query("select * from client_details where client_type='Consignee' order by client_name");
		return $sql;
}
function getcode(){
		$code=$_SESSION['admincode'];
	//	echo "select * from code where code!='$code' and type=2";
	$sql=mysql_query("select * from admin where code!='$code' and type=2 ");
		return $sql;
}
function getms(){
		$ms=$_SESSION['admincode'];

	$sql=mysql_query("select * from admin where code='MS' and type=2 ");
		return $sql;
}
function getadminlorrydetailsview($id){
    $whr='';
   
     if(!empty($id)){
        $whr.=" and ld.id='$id' ";
    }
  
    	$sql=mysql_query("select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' ".$whr." order by s.stock_num asc");
	
		return $sql;
}

function getcurrentstatus($city,$date){
    $whr='';
   
     if(!empty($city)){
        $whrr.=" and s.code='$city' ";
    }
    	$dateformatchang=str_replace("/","-",$date);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if(!empty($fdate)){
        $whrr.=" and s.created_on='$fdate' ";
    }
   //echo "select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' ".$whrr."";

    	$sql=mysql_query("select s.*,cd.client_city as city from stock s inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' ".$whrr." order by cd.client_city ");
		return $sql;
}

function getcurrentstatus1($city,$date){
    $whr='';
   
     if(!empty($city)){
        $whrr.=" and s.code='$city' ";
    }
    	$dateformatchang=str_replace("/","-",$date);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if(!empty($fdate)){
        $whrr.=" and s.created_on='$fdate' ";
    }
   //echo "select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' ".$whrr."";

    	$sql=mysql_query("select s.*,cd.client_city as city from stock s inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' ".$whrr." order by s.id ");
		return $sql;
}

function citylist($fromdate,$todate){
    $whr='';
   
     
    	$dateformatchang=str_replace("/","-",$fromdate);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if(!empty($fdate)){
        $whrr.=" and s.created_on >='$fdate' ";
    }
    $dateformatchange=str_replace("/","-",$todate);
    	$tdate=date('Y-m-d',strtotime($dateformatchange));
     if(!empty($tdate)){
        $whrr.=" and s.created_on <='$tdate' ";
    }
   //echo "select cd.client_city from stock s inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' ".$whrr." group by cd.client_city desc ";
    	$sql=mysql_query("select cd.client_city from stock s inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' ".$whrr." group by cd.client_city desc ");
		return $sql;
}


function viewcitystock($fromdate,$todate,$city,$delivery,$code){
    $whr='';
   
     
     
    	$dateformatchang=str_replace("/","-",$fromdate);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if(!empty($fdate)){
        $whr.=" and s.created_on >='$fdate' ";
    }
    $dateformatchange=str_replace("/","-",$todate);
    	$tdate=date('Y-m-d',strtotime($dateformatchange));
     if(!empty($tdate)){
        $whr.=" and s.created_on <='$tdate' ";
    }
    if(!empty($city)){
        $whr.=" and client_city ='$city' ";
    }
    if(!empty($code)){
        $whr.=" and s.code ='$code' ";
    }
    if($delivery!=''){
        $whr.=" and s.delivery_status ='$delivery' ";
    }
   //echo "select ld.id,ld.created_on,ld.*,s.*,cd.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' ".$whr." order by s.stock_num asc";
   $sql=mysql_query("select ld.id,ld.created_on,ld.*,s.*,cd.*,s.code as scode,s.created_on as stockdate from lorry_details ld  left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' ".$whr." order by s.code,s.stock_num asc");
		return $sql;
}



function getclientstatus($city,$fromdate,$todate,$consigner,$paytype){
    $whr='';
   
     if(!empty($city)){
        $whrr.=" and s.code='$city' ";
    }
    if(!empty($paytype)){
        $whrr.=" and s.pay_type='$paytype' ";
    }
    	$dateformatchang=str_replace("/","-",$fromdate);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if(!empty($fdate)){
        $whrr.=" and s.created_on >='$fdate' ";
    }
    
    	$dateformatchange=str_replace("/","-",$todate);
    	$ldate=date('Y-m-d',strtotime($dateformatchange));
     if(!empty($ldate)){
        $whrr.=" and s.created_on <='$ldate' ";
    }
    if(!empty($consigner)){
    $whrr.=" and cd.client_name like '%$consigner%'"; 
    }
   //echo "select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' ".$whrr."";
//echo "select * from stock s inner join client_details cd on s.consignor_id =cd.id where s.stock_num!='' ".$whrr." order by s.id desc";
    	$sql=mysql_query("select * from stock s inner join client_details cd on s.consignor_id =cd.id where s.stock_num!='' ".$whrr." order by s.id desc ");
		return $sql;
}

function getclientstatus2($city,$fromdate,$todate,$consigner,$paytype){
    $whr='';
   
     if(!empty($city)){
        $whrr.=" and s.code='$city' ";
    }
     if(!empty($paytype)){
        $whrr.=" and s.pay_type='$paytype' ";
    }
    	$dateformatchang=str_replace("/","-",$fromdate);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if(!empty($fdate)){
        $whrr.=" and s.created_on >='$fdate' ";
    }
    
    	$dateformatchange=str_replace("/","-",$todate);
    	$ldate=date('Y-m-d',strtotime($dateformatchange));
     if(!empty($ldate)){
        $whrr.=" and s.created_on <='$ldate' ";
    }
    if(!empty($consigner)){
    $whrr.=" and cd.client_name like '%$consigner%'"; 
    }
   //echo "select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' ".$whrr."";
//echo "select * from stock s inner join client_details cd on s.consignor_id =cd.id where s.stock_num!='' ".$whrr." order by s.id desc";
    	$sql=mysql_query("select *from stock s inner join client_details cd on s.consignee_id =cd.id where s.stock_num!='' ".$whrr." order by s.id desc ");
		return $sql;
}

function getpaidamount($city,$date){
    $whr='';
   
     if(!empty($city)){
        $whrr.=" and s.code='$city' ";
    }
    	$dateformatchang=str_replace("/","-",$date);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if(!empty($fdate)){
        $whrr.=" and s.created_on='$fdate' ";
    }
   

    	$sql=mysql_query("select sum(s.amount) as bal from  stock s  where s.stock_num!='' and s.pay_type='2' ".$whrr." ");
		return $sql;
}

function gettopayamount($city,$date){
    $whr='';
   
     if(!empty($city)){
        $whrr.=" and s.code='$city' ";
    }
    	$dateformatchang=str_replace("/","-",$date);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if(!empty($fdate)){
        $whrr.=" and s.created_on='$fdate' ";
    }
   

    	$sql=mysql_query("select sum(s.amount) as bal from stock s  where s.stock_num!='' and s.pay_type='1' ".$whrr." ");
		return $sql;
}

function getadminlorrydetails($city,$date){
    $whr='';
    if(!empty($city)){
        $whr.=" and code='$city' ";
    }
    	
    	$dateformatchang=str_replace("/","-",$date);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if(!empty($fdate)){
        
        $whr.=" and created_on ='$fdate'  ";
    }
   //echo "select * from lorry_details where id!='' ".$whr."  order by created_on desc";
    	$sql=mysql_query("select * from lorry_details where id!='' ".$whr."  order by created_on desc");
		return $sql;
}

function getarrivelorry($date){
    $whr='';
    	$code=$_SESSION['admincode'];
    	
    	$dateformatchang=str_replace("/","-",$date);
    	$fdate=date('Y-m-d',strtotime($dateformatchang));
     if($fdate){
        $whr.=" and arr_date ='$fdate'  ";
    }
  // echo "select * from lorry_details where id!='' ".$whr." order by created_on desc";
    	$sql=mysql_query("select * from lorry_details where id!='' ".$whr." and code!='$code' order by created_on desc");
		return $sql;
}

function getconsignername($consignor){
  
    $sql=mysql_query("select * from client_details where id='$consignor' order by id desc");
		return $sql;
}

function getconsigneename($consignee){
   
    $sql=mysql_query("select * from client_details where  id='$consignee' order by id desc");
		return $sql;
}
function getaccountsuer(){
	
	$sql=mysql_query("select cd.id,cd.client_name from client_details cd inner join stock s on s.consignor_id=cd.id where pay_type='3' group by cd.id");
		return $sql;
}
function getcity(){
	
	$sql=mysql_query("select * from admin cd where city!='' group by city");
		return $sql;
}
function getacc(){
		$id=$_SESSION['adminid'];
	$sql=mysql_query("select * from admin where id!='$id' and type=2 ");
		return $sql;
}
function filteruser($city,$fromdate,$todate,$client){
	$whr='';
		$datefromformatchange=str_replace("/","-",$fromdate);
			$datetoformatchange=str_replace("/","-",$todate);
		$fdate=date('Y-m-d',strtotime($datefromformatchange));
	$tdate=date('Y-m-d',strtotime($datetoformatchange));

if (!empty($fromdate) && !empty($todate)) {

  $whr.=" and s.created_on between '".$fdate."' and '".$tdate."'";
}
if (!empty($fromdate)) {

  $whr.=" and s.created_on >= '".$fdate."' ";
}
if (!empty($todate)) {

  $whr.=" and s.created_on <= '".$tdate."'";
}

	
	if (!empty($client)) {
	    if (is_numeric($client)) {
		$whr.=" and s.consignor_id = $client";
	    } else {
	       $whr.=" and cd.client_name like '%$client%'"; 
	    }
		}
		
		if (!empty($city)) {
		$whr.=" and s.code = '".$city."'";
		}
	

	if (!empty($fromdate) || !empty($todate)) {
	   // echo "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignor_id=cd.id where s.pay_type='3' ".$whr." ";
	$sql=mysql_query("select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignor_id=cd.id where s.pay_type='3' ".$whr." ");
	}
		return $sql;
}
function filteruser2($city,$fromdate,$todate,$client){
	$whr='';
		$datefromformatchange=str_replace("/","-",$fromdate);
			$datetoformatchange=str_replace("/","-",$todate);
		$fdate=date('Y-m-d',strtotime($datefromformatchange));
	$tdate=date('Y-m-d',strtotime($datetoformatchange));

if (!empty($fromdate) && !empty($todate)) {

  $whr.=" and s.created_on between '".$fdate."' and '".$tdate."'";
}
if (!empty($fromdate)) {

  $whr.=" and s.created_on >= '".$fdate."' ";
}
if (!empty($todate)) {

  $whr.=" and s.created_on <= '".$tdate."'";
}

	
	if (!empty($client)) {
	    if (is_numeric($client)) {
		$whr.=" and s.consignor_id = $client";
	    } else {
	       $whr.=" and cd.client_name like '%$client%'"; 
	    }
		}
		
		if (!empty($city)) {
		$whr.=" and s.code = '".$city."'";
		}
	

	if (!empty($fromdate) || !empty($todate)) {
	    //echo "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignee_id=cd.id where s.pay_type='3' ".$whr." ";
	$sql=mysql_query("select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignee_id=cd.id where s.pay_type='3' ".$whr." ");
	}
		return $sql;
}

function filterconsignee($fromdate,$todate,$client){
	$whr='';
		$datefromformatchange=str_replace("/","-",$fromdate);
			$datetoformatchange=str_replace("/","-",$todate);
		$fdate=date('Y-m-d',strtotime($datefromformatchange));
	$tdate=date('Y-m-d',strtotime($datetoformatchange));

if (!empty($fromdate) && !empty($todate)) {

  $whr.=" and s.created_on between '".$fdate."' and '".$tdate."'";
}
if (!empty($fromdate)) {

  $whr.=" and s.created_on >= '".$fdate."' ";
}
if (!empty($todate)) {

  $whr.=" and s.created_on <= '".$tdate."'";
}

	
	if (!empty($client)) {
	    if (is_numeric($client)) {
		$whr.=" and s.consignee_id = $client";
	    } else {
	       $whr.=" and cd.client_name like '%$client%'"; 
	    }
		}
		
		//if (!empty($city)) {
	//	$whr.=" and s.code = '".$city."'";
	//	}
	

	if (!empty($fromdate) || !empty($todate)) {
	    //echo "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignee_id=cd.id where s.pay_type='3' ".$whr." ";
	    //echo "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignee_id=cd.id where s.pay_type='3' ".$whr." ";
	$sql=mysql_query("select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignee_id=cd.id where s.pay_type='3' ".$whr." and s.delivery_status!='Cancelled'");
	}
		return $sql;
}


function filterconsignor($fromdate,$todate,$client){
	$whr='';
		$datefromformatchange=str_replace("/","-",$fromdate);
			$datetoformatchange=str_replace("/","-",$todate);
		$fdate=date('Y-m-d',strtotime($datefromformatchange));
	$tdate=date('Y-m-d',strtotime($datetoformatchange));

if (!empty($fromdate) && !empty($todate)) {

  $whr.=" and s.created_on between '".$fdate."' and '".$tdate."'";
}
if (!empty($fromdate)) {

  $whr.=" and s.created_on >= '".$fdate."' ";
}
if (!empty($todate)) {

  $whr.=" and s.created_on <= '".$tdate."'";
}

	
	if (!empty($client)) {
	    if (is_numeric($client)) {
		$whr.=" and s.consignor_id = $client";
	    } else {
	       $whr.=" and cd.client_name like '%$client%'"; 
	    }
		}
		
		//if (!empty($city)) {
	//	$whr.=" and s.code = '".$city."'";
	//	}
	

	if (!empty($fromdate) || !empty($todate)) {
	    //echo "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignee_id=cd.id where s.pay_type='3' ".$whr." ";
	    //echo "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignor_id=cd.id where s.pay_type='3' ".$whr." ";
	$sql=mysql_query("select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignor_id=cd.id where s.pay_type='3' ".$whr." and s.delivery_status!='Cancelled'");
	}
		return $sql;
}








function rateupdate() {
	extract($_REQUEST);
	
	for($i=0;$i<count($code);$i++)
	$sql=mysql_query("update stock set amount='$rate[$i]' where stock_num='$code[$i]'");
		
		echo "<script>var acc='printaccount.php?city=$city&from=$fromdate&to=$todate&consignor=$consignor';
		var win=window.open(acc,'_blank');
		</script>";
}

function updatereceivedamount($lrno,$id,$stockid,$status) {
    	extract($_REQUEST);
    	
    	$dateformatchanger=str_replace("/","-",$receiveddate);
	$ledate=date('Y-m-d',strtotime($dateformatchanger));

    	$sql=mysql_query("update stock set received_date='$ledate',received_amount='$receivedamount',comment='$comment',delivery_status='$status' where stock_num='$lrno' and id='$stockid'");
    	
    		echo "<script>window.location='viewarrivestockdetails.php?id=$id';</script>";
}

function delete_user_details($del){
	extract($_REQUEST);
	$sql=mysql_query("delete from client_details where id='$del'");
	echo "<script>window.location='add-user.php';</script>";
}
function delete_assign_details($del){
	extract($_REQUEST);
	$sql=mysql_query("delete from assign_stock where stock_id='$del'");
	echo "<script>window.location='adminlorrydetails.php';</script>";
}
function delete_current_details($del){
	extract($_REQUEST);
	$sql=mysql_query("delete from stock where id='$del'");
	echo "<script>window.location='currentstatus.php';</script>";
}
function delete_lorry_details($del){
	extract($_REQUEST);
	
	$sql=mysql_query("delete from lorry_details where id='$del'");
	echo "<script>window.location='adminlorrydetails.php';</script>";
}
function select_user_details($id){
	extract($_REQUEST);
	$sql=mysql_query("select * from client_details where id='$id'");
		return $sql;
		
}
function select_lorry_details($id){
	extract($_REQUEST);
	$sql=mysql_query("select * from lorry_details where id='$id'");
		return $sql;
		
}
function select_admin($id){
	extract($_REQUEST);
	$sql=mysql_query("select * from admin where id='$id'");
		return $sql;
		
}
function updateuser($id){
	extract($_REQUEST);
		$dateformatchang=str_replace("/","-",$date);
	$dat=date('Y-m-d',strtotime($dateformatchang));
	
	$sql=mysql_query("update client_details set client_name='$consignorname',client_address='$consignoraddress',client_city='$consignorcity',client_mobile='$consignorphone',pin_code='$pincode',client_gst='$consignorgst',billing_type='$billing_type',category='$category',client_type='$client_type',update_flag=0 where id='$id'");
		
		echo "<script>window.location='add-user.php';</script>";
}
function adduser(){
	extract($_REQUEST);
	if ($consignorgst!='') {
	$sql=mysql_fetch_assoc(mysql_query("select * from client_details where client_gst='$consignorgst' "));
	}
	$clientid=$sql['id'];
	//if ($sql['id']=='') {
		$code=$_SESSION['admincode'];
			$type=$_SESSION['type'];
	mysql_query("insert into client_details(client_name,client_address,client_city,client_mobile,pin_code,client_gst,billing_type,category,client_type) values	('$consignorname','$consignoraddress','$consignorcity','$consignorphone','$pincode','$consignorgst','$billing_type','$category','$client_type')");
	if($type!=1){
	echo "<script>window.location='add-stock.php';</script>";
	}
	//} 
	return $clientid;	
}
function citysequence(){
	extract($_REQUEST);
	if(!empty($orderbox)){
	$mergecity=array_combine($orderbox,$citiesname);
	ksort($mergecity);
	$sequence=implode(",",$mergecity);
	$sql=mysql_query("update lorry_details set sequence='$sequence',status='$status' where id='$lorryid'");
	}
		echo "<script>window.location='print-lorrystatus.php?lorry=".$lorryid."';</script>";
}

function updatelorry($id){
	extract($_REQUEST);
	$dateformatchange=str_replace("/","-",$date);
	$dat=date('Y-m-d',strtotime($dateformatchange));	

	$sql=mysql_query("update lorry_details set driver_name='$drivername',driver_phone='$driverno',`to`='$to_lo',lorry_no='$lorryno',created_on='$dat' where id='$id'");
		
		echo "<script>window.location='add-lorry.php';</script>";
}

function getlorrydetailsbydate($date){
	$date=date('Y-m-d',strtotime($date));
	$sql=mysql_query("select * from lorry_details where created_on='$date' ");
		return $sql;
}
function getlorrybydate($dates){
   	$dateformatchange=str_replace("/","-",$dates);
	$date=date('Y-m-d',strtotime($dateformatchange));
    	$code=$_SESSION['admincode'];
    
	$sql=mysql_query("select * from lorry_details where created_on='$date' and code='$code' ");
		while($res=mysql_fetch_assoc($sql)){
			$index=$res['id'];
			$sts[$index]=$res['lorry_no'];
		}
		return $sts;
}	
function getstockbyid($id){
	$sql=mysql_query("select consignor_name,consignee_name,amount,weight from stock where id='$id' ");
		return $sql;
}
function searchuser($id){ $sql=mysql_query("select * from client_details where id='$id'");
	return $sql;} 
function getstockdetailsbylrno($id,$code){
	extract($_REQUEST);
	$code=$_SESSION['admincode'];
//$code=$_SESSION['admincode'];
//echo "select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$id' and stock.code='$code' ";
$sql=mysql_query("select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$id' and stock.code='$code' ");
	



		return $sql;
}
function getlrcode($id,$code){
	extract($_REQUEST);
//echo "select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$id' and stock.code='$code' ";
	

$sql=mysql_query("select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$id' and stock.code='$code' ");
	



		return $sql;
}
function getstockdetailsbylrnorecevied($lrno){
	extract($_REQUEST);
	
$code=$_SESSION['admincode'];
//echo "select stock.* ,cd.id as clientid,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$lrno'";
$sql=mysql_query("select stock.* ,cd.id as clientid,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$lrno' ");
	



		return $sql;
}

function getlorrybyid($id){
	$sql=mysql_fetch_assoc(mysql_query("select * from lorry_details where id='$id' "));
		return $sql;
}

function getclientname($consignor){
   if (is_numeric($consignor) && is_int($consignor)) {
		$whr.=" id = $consignor";
	    } else {
	       $whr.="client_name like '%$consignor%'"; 
	    }
	  
	$sql=mysql_fetch_assoc(mysql_query("select * from client_details where id='$consignor' "));
		return $sql;
}

function getadmin() {
	$sql=mysql_fetch_assoc(mysql_query("select * from admin "));
		return $sql;
}

function getlorrystatusbyid($id){
    //echo "select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city  from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' order by stock.stock_num ";
	$sql=mysql_query("select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' order by city,stock.stock_num ");
	
return $sql;
}

function getlorrystatusbyidcity($id){
   //echo "select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' group by city order by city,stock.stock_num ";
	$sql=mysql_query("select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' group by city order by city,stock.stock_num ");
	
return $sql;
}

function getlorrystatusbyidd($id){

	$sql=mysql_query("select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' order by city,stock.stock_num limit 1");
	




		return $sql;
}
function getprofile(){
    //echo "select * from admin where id='".$_SESSION['adminid']."'";
	$sql=mysql_fetch_assoc(mysql_query("select * from admin where id='".$_SESSION['adminid']."' "));
	return $sql;
}	
function cityadmin(){
	$sql=mysql_query("select * from admin where type='2'");
	return $sql;
}	
function updateprofile(){
	extract($_REQUEST);
	$img=$hidimg;
	if($_FILES['img1']['size']>0)
	{
	$uniqueid=time();
	$tempfile=$_FILES['img1']['tmp_name'];
	$img=$uniqueid.$_FILES['img1']['name'];
	move_uploaded_file($tempfile,"images/Logo/".$img);
	}
	mysql_query("update admin set company_name='$cname',company_address='$caddress',company_phone='$cphone',company_logo='$img' where id='".$_SESSION['adminid']."' ");
	echo "<script>window.location='update-profile.php?update=success';</script>";
}
function addadmin(){
	extract($_REQUEST);
	$img='';
	if($_FILES['img1']['size']>0)
	{
	$uniqueid=time();
	$tempfile=$_FILES['img1']['tmp_name'];
	$img=$uniqueid.$_FILES['img1']['name'];
	move_uploaded_file($tempfile,"images/Logo/".$img);
	}
	mysql_query("insert into admin(username,password,city,code,type,company_name,company_address,company_phone,company_logo) values ('$username','$password','$city','$code',2,'$companyname','$companyaddress','$companyphone','$img') ");
	echo "<script>window.location='superadmin.php?add=success';</script>";
}
function updateadmin(){
	extract($_REQUEST);
	$img=$hidimg;
	if($_FILES['img1']['size']>0)
	{
	$uniqueid=time();
	$tempfile=$_FILES['img1']['tmp_name'];
	$img=$uniqueid.$_FILES['img1']['name'];
	move_uploaded_file($tempfile,"images/Logo/".$img);
	}
	mysql_query("update admin set username='$username',password='$password',city='$city',code='$code',company_name='$companyname',company_address='$companyaddress',company_phone='$companyphone',company_logo='$img' where id='".$id."' ");
	echo "<script>window.location='superadmin.php?update=success';</script>";
}

function updatesavelorry(){
	extract($_REQUEST);
	$datereplace=str_replace("/","-",$date);
	$dateformat=date('Y-m-d',strtotime($datereplace));
	mysql_query("UPDATE `close_lorry` SET `date`='$dateformat',`return_freight`='$return_freight',`toll_expense`='$toll_expense',`diesel_expense`='$diesel_expense',`kilometer_travelled`='$kilometer_travel',`litres_used`='$litres_used',`cleaner_driver_salary`='$cleaner_driver_salary',`lorry_maintenance`='$lorry_maintenance',`others`='$others',`total_balance`='$total_balance' WHERE invoice_id='$id'");
	echo "<script>window.location='close_lorry.php';</script>";

    
    
}




function updatesavecloselorry(){
	extract($_REQUEST);
	
    $datereplace=str_replace("/","-",$date);
	$dateformat=date('Y-m-d',strtotime($datereplace));
   
	mysql_query("UPDATE `close_lorry` SET `date`='$dateformat',`lorry_status`='Closed',`return_freight`='$return_freight',`toll_expense`='$toll_expense',`diesel_expense`='$diesel_expense',`kilometer_travelled`='$kilometer_travel',`litres_used`='$litres_used',`cleaner_driver_salary`='$cleaner_driver_salary',`lorry_maintenance`='$lorry_maintenance',`others`='$others',`total_balance`='$total_balance' WHERE invoice_id='$id'");
    

    echo "<script>window.location='close_lorry.php';</script>";
}



function getcloselorry($id){
	$sql=mysql_query("select * from close_lorry where invoice_id='$id'");
	return $sql;
}	

function billinginsert(){
    extract($_REQUEST);
    $datefromreplace=str_replace("/","-",$fromdate);
	$datefromformat=date('Y-m-d',strtotime($datefromreplace));
	$datetoreplace=str_replace("/","-",$todate);
	$datetoformat=date('Y-m-d',strtotime($datetoreplace));
		$sql=mysql_fetch_assoc(mysql_query("select max(bill_no) as maxid from billing_details"));
		//var_dump($sql);
	if($sql["maxid"]!=''){
	    $bill_no=$sql["maxid"]+1;
	}else{
	    $bill_no='1001';
	}
	
	$selecteddate=str_replace("/","-",$selecteddate);
	$selecteddateformat=date('Y-m-d',strtotime($selecteddate));
	
    	mysql_query("insert into billing_details(bill_no,bill_date,from_date,to_date,consignee_id,consignor_id,lr_id,total_value) values ('$bill_no','$selecteddateformat','$datefromformat','$datetoformat','$consignee','$consignor','$lr_id','$totalrate') ");
}



function getallbilling(){
	$sql=mysql_query("select * from billing_details");
	return $sql;
}
function getallgroupbilling(){
	$sql=mysql_query("select *,sum(total_value) as total_value from billing_details group by consignor_id");
	return $sql;
}
function getallgroupstock(){
   //echo "select *,sum(total) as total_value from stock where pay_type='3' and delete_reason=='' group by consignor_id";
	$sql=mysql_query("select *,sum(total) as total_value from stock where pay_type='3' and delete_reason='' and created_on >='2021-04-01' group by consignor_id order by consignor_id asc");
	return $sql;
}
  
  

function receiveamountinsert(){
     extract($_REQUEST);
    $datefromreplace=str_replace("/","-",$date);
	$dateformat=date('Y-m-d',strtotime($datefromreplace));

	mysql_query("insert into received_payment(`date`,`consignor_id`,`consignee_id`,`total_value`,`cash_or_cheque_received`,`tds_deducted`,`amount_received`,`description`) values ('$dateformat','$consignor_id','$consignee_id','$total_receivable','$cash_or_cheque','$tds_deducted','$total_amount','$description')");
	
}

function receivedlist(){
	$sql=mysql_query("select * from received_payment");
	return $sql;
}
function apitest($values){
//extract($_REQUEST);

//mysql_query('INSERT INTO `admin`(`username`, `password`, `company_name`, `company_address`, `company_phone`, `company_logo`) VALUES ("sdf","dsf","sdf","dsfdf","fsdf","fdsf")');

//echo "<script>window.location='add-stock.php';</script>";
}

function getadminlist(){
extract($_REQUEST);
$sql=mysql_query("select * from admin where update_flag=0");

$sqladmins=mysql_fetch_assoc(mysql_query("select * from admin where update_flag=0"));

mysql_query("update admin set update_flag=1 where update_flag=0");


return $sql;
}
function getinvoice(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM add_invoice where update_flag=0");
mysql_query("update add_invoice set update_flag=1 where update_flag=0");
return $sql;
}

function getaccount(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM account where update_flag=0");
mysql_query("update account set update_flag=1 where update_flag=0");
return $sql;
}
function getassign_stock(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM assign_stock where update_flag=0");
mysql_query("update assign_stock set update_flag=1 where update_flag=0");
return $sql;
}
function getbalance(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM balance where update_flag=0");
mysql_query("update balance set update_flag=1 where update_flag=0");
return $sql;
}
function getbilling_details(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM billing_details where update_flag=0");
mysql_query("update billing_details set update_flag=1 where update_flag=0");
return $sql;
}
function getcategory(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM category where update_flag=0");
mysql_query("update category set update_flag=1 where update_flag=0");
return $sql;
}
function getchitta_book(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM chitta_book where update_flag=0");
mysql_query("update chitta_book set update_flag=1 where update_flag=0");
return $sql;
}
function getcitylist(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM city where update_flag=0");
mysql_query("update city set update_flag=1 where update_flag=0");
return $sql;
}
function getcity_details(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM city_details where update_flag=0");
mysql_query("update city_details set update_flag=1 where update_flag=0");
return $sql;
}
function getclient_details(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM client_details where update_flag=0");
mysql_query("update client_details set update_flag=1 where update_flag=0");
return $sql;
}
function getclose_lorry(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM close_lorry where update_flag=0");
mysql_query("update close_lorry set update_flag=1 where update_flag=0");
return $sql;
}
function getnewinvoice(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM invoice where update_flag=0");
mysql_query("update invoice set update_flag=1 where update_flag=0");
return $sql;
}
function getlorry_details(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM lorry_details where update_flag=0");
mysql_query("update lorry_details set update_flag=1 where update_flag=0");
return $sql;
}
function getreceived_payment(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM received_payment where update_flag=0");
mysql_query("update received_payment set update_flag=1 where update_flag=0");
return $sql;
}
function getstock(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM stock where update_flag=0");
mysql_query("update stock set update_flag=1 where update_flag=0");
return $sql;
}
function gettravel(){
extract($_REQUEST);
$sql=mysql_query("SELECT * FROM travel where update_flag=0");
mysql_query("update travel set update_flag=1 where update_flag=0");
return $sql;
}
function receivedlistconsignee($consignee){
  
	$sql=mysql_query("select sum(amount_received) as totalreceived from received_payment where consignee_id='".$consignee."' group by consignee_id");
    
	return $sql;
}
function receivedlistconsignor($consignor){
    //echo "select sum(amount_received) as totalreceived from received_payment where consignor_id='".$consignor."' group by consignor_id";
	$sql=mysql_query("select sum(amount_received) as totalreceived from received_payment where consignor_id='".$consignor."' and date>='2021-04-01' group by consignor_id");
	return $sql;
}
function deletebilling($deleteid){
    
	$sql=mysql_query("delete from billing_details where id='".$deleteid."'");
	//return $sql;
  
    echo "<script>window.location='viewbilling.php';</script>";
}

}


?>