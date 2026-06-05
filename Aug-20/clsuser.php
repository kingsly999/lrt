<?php
declare(strict_types=1);
require_once dirname(__DIR__) . "/Database/clsdatabase.php";
class user extends database
{

	function __construct()
	{
		date_default_timezone_set('Asia/Kolkata');
		parent::__construct();
	}

	function admin()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "SELECT * FROM  admin WHERE `username`='$username' and `password`='$password'");
		$sqlno = mysqli_num_rows($sql);
		$sqlfetch = mysqli_fetch_assoc($sql);
		if (!$sqlno) {
			echo "<script>window.location='index.php?log=err';</script>";
		} else {
			//session_start();
			$_SESSION['adminid'] = $sqlfetch['id'];
			$_SESSION['admincode'] = $sqlfetch['code'];
			$_SESSION['admin'] = $username;
			$_SESSION['type'] = $sqlfetch['type'];
			$_SESSION['company_address'] = $sqlfetch['company_address'];
			$_SESSION['company_phone'] = $sqlfetch['company_phone'];
			if ($sqlfetch['type'] == 1) {
				echo "<script>window.location='superadmin.php';</script>";
			} elseif ($sqlfetch['type'] == 2) {
				echo "<script>window.location='assign-stock.php';</script>";
			} else {
				echo "<script>window.location='update-status.php';</script>";
			}
		}
	}
	function addlorry()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$dateformatchange = str_replace("/", "-", $date);
		$ldate = date('Y-m-d', strtotime($dateformatchange));
		$arr_date = date('Y-m-d', strtotime($ldate . '+ 1 day'));
		$code = $_SESSION['admincode'];
		switch ($to_lo) {
			case 'Trichy':
				$arr_code = 'TPJ';
		}
		mysqli_query($this->conn, "INSERT INTO lorry_details(`lorry_no`, `driver_name`, `driver_phone`, `created_on`, `from`, `to`,`code`,`arr_code`,`arr_date`) VALUES ('$lorryno','$drivername','$driverno','$ldate','$from_lo','$to_lo','$code','$arr_code','$arr_date')") or die(mysqli_error($this->conn));
		echo "<script>window.location='add-lorry.php?add=suc';</script>";
	}
	function addinvoice()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$dateformatchange = str_replace("/", "-", $date);
		$ldate = date('Y-m-d', strtotime($dateformatchange));
		$code = $_SESSION['admincode'];
		$cit = mysqli_query($this->conn, "select * from city_details where city='$to_city'");
		$city = mysqli_fetch_assoc($cit);
		$cityid = $city['id'];
		$cit1 = mysqli_query($this->conn, "select * from city where main_city='$cityid'");

		$city1 = mysqli_fetch_assoc($cit1);
		$cid = $city1['main_city'];
		$in = mysqli_query($this->conn, "select * from add_invoice order by invoice_no desc limit 1");
		$count = mysqli_num_rows($in);
		if (!$count) {
			$invono = 1001;
		} else {
			$invoice = mysqli_fetch_assoc($in);
			$invono = $invoice['invoice_no'] + 1;
		}
		/*	switch($to_lo){
				case 'Trichy':
					$arr_code='TPJ';
			}*/

		mysqli_query($this->conn, "INSERT INTO add_invoice(`invoice_no`,`lorry_no`, `driver_name`, `driver_phone`, `date`, `fromcity`, `tocity`,`code`,`city_id`,`status`) VALUES ('$invono','$lorryno','$driver_name','$phone','$ldate','$from_city','$to_city','$code','$cid','Open')") or die(mysqli_error($this->conn));
		echo "<script>window.location='add-invoice.php?add=suc';</script>";
	}
	function addinvoicee($inno)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET

		mysqli_query($this->conn, "update add_invoice set advance_given='$adv_given',freight_charges='$fcharges',forward_freight='$forwardfreight',to_pay='$to_pay',freight_balance='$freight_balance' where invoice_no='$inno'") or die(mysqli_error($this->conn));
		echo "<script>window.location='print_invoice.php?ino=$inno';</script>";
	}
	function updateinvoice($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$dateformatchange = str_replace("/", "-", $date);
		$dat = date('Y-m-d', strtotime($dateformatchange));
		$cit = mysqli_query($this->conn, "select * from city_details where city='$to_city'");
		$city = mysqli_fetch_assoc($cit);
		$cityid = $city['id'];
		$cit1 = mysqli_query($this->conn, "select * from city where main_city='$cityid'");
		$city1 = mysqli_fetch_assoc($cit1);
		$cid = $city1['main_city'];
		$sql = mysqli_query($this->conn, "update add_invoice set driver_name='$driver_name',driver_phone='$phone',`fromcity`='$from_city',`tocity`='$to_city',lorry_no='$lorryno',date='$dat',city_id='$cid',status='$status' where invoice_no='$id'");

		echo "<script>window.location='add-invoice.php';</script>";
	}
	function getinvoicedetails()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		//date='$date' and
		$sql = mysqli_query($this->conn, "select * from add_invoice where  code ='$code' and status='Open'");
		return $sql;
	}
	function getadmininvoicedetails()
	{
		$date = date('Y-m-d', time());


		$sql = mysqli_query($this->conn, "select * from add_invoice where date='$date'  and status='Open'");
		return $sql;
	}

	function gettransitinvoicedetails()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		//date='$date' and
		$sql = mysqli_query($this->conn, "select ad.*,cl.lorry_status from add_invoice ad join close_lorry cl on ad.id=cl.invoice_id where  ad.code ='$code' and ad.status='Ontransit' and cl.lorry_status='Open'");
		return $sql;
	}

	function gettransitinvoicedetailsclose()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		//date='$date' and
		$sql = mysqli_query($this->conn, "select ad.*,cl.lorry_status from add_invoice ad join close_lorry cl on ad.id=cl.invoice_id where  ad.code ='$code'  and cl.lorry_status='Open'");
		return $sql;
	}

	function getadmintransitinvoicedetails()
	{
		$date = date('Y-m-d', time());
		//	$code=$_SESSION['admincode'];
		$sql = mysqli_query($this->conn, "select * from add_invoice where date='$date'  and (status='Ontransit' || status='Closed')");
		return $sql;
	}
	function select_closed_lorry($id)
	{
		$sql = mysqli_query($this->conn, "select * from  close_lorry where invoice_id='" . $id . "'");
		return $sql;

	}

	function select_invoice_date($id)
	{
		$sql = mysqli_query($this->conn, "select * from  add_invoice where id='" . $id . "'");
		return $sql;

	}


	function getinvoicestock()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];

		$sql = mysqli_query($this->conn, "select * from add_invoice where code='$code' and date='$date' ");
		while ($res = mysqli_fetch_assoc($sql)) {
			$index = $res['id'];
			//$sts[$index]=$res['invoice_no'];
			$sts[$index] = $res['lorry_no'] . "-" . $res['tocity'];
		}
		return $sts;
	}




	function getinvoicestockbycity($consigneecity)
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];

		$cit = mysqli_query($this->conn, "select * from city where main_city='" . $consigneecity . "'");
		$city = mysqli_fetch_assoc($cit);
		$selectcity = '';
		$currentcityid = '';

		if (empty($city)) {

			$citarray = mysqli_query($this->conn, "select * from city");
			while ($rescity = mysqli_fetch_assoc($citarray)) {
				$rescityarray = explode(",", $rescity['sub_city']);
				foreach ($rescityarray as $singlecity) {
					if ($singlecity == $consigneecity) {

						$currentcityid = $rescity["main_city"];
					}

				}
			}
		} else {
			$currentcityid = $consigneecity;
		}

		//and date='$date'
		$sql = mysqli_query($this->conn, "select * from add_invoice where code='$code' and status='Open'  and city_id='" . $currentcityid . "'");
		while ($res = mysqli_fetch_assoc($sql)) {
			$index = $res['id'];
			//$sts[$index]=$res['invoice_no'];
			$sts[$index] = $res['lorry_no'] . "-" . $res['tocity'];
		}
		return $sts;
	}


	function getinvoicebydate($date)
	{
		$dateformatchange = str_replace("/", "-", $_POST['date']);
		$date = date('Y-m-d', strtotime($dateformatchange));
		$sql = mysqli_query($this->conn, "select * from add_invoice where date='$date' ");
		return $sql;
	}
	function select_invoice_details($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from add_invoice where invoice_no='$id'");

		return $sql;

	}

	function select_invoice_details_id($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from add_invoice where id='$id'");

		return $sql;

	}

	function getlno()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "SELECT * FROM  travel WHERE `type`='1'");
		return $sql;
	}
	function getdeli()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "SELECT * FROM  stock");
		return $sql;
	}
	function getname()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "SELECT * FROM  travel WHERE `type`='2'");
		return $sql;
	}
	function getphone()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "SELECT * FROM  travel WHERE `type`='3'");
		return $sql;
	}
	function addstock()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$dateformatchange = str_replace("/", "-", $date);
		$ldate = date('Y-m-d', strtotime($dateformatchange));
		$desc_no_items = implode("~~~~", $itemno);
		$desc_names = implode("~~~~", $itemdesc);
		$code = $_SESSION['admincode'];

		$sql = mysqli_query($this->conn, "SELECT * FROM  client_details WHERE `id`='$consignee_user'");
		$sqlno = mysqli_num_rows($sql);
		$sqlfetch = mysqli_fetch_assoc($sql);
		if ($code == 'TVS' || $code == 'FIN' || $sqlfetch['client_city'] == 'Pudukkottai' || $paytype == '3') {
			$amounts = $amount + 0;
		} else {
			//$amounts=$amount+5; 
			$amounts = $amount + 0;
		}
		$itemdesc = implode("~~~~", $itemdesc);
		$itemno = implode("~~~~", $itemno);
		$rate = implode("~~~~", $rate);

		$stockno = mysqli_fetch_assoc(mysqli_query($this->conn, "select max(stock_num) as snum from stock where code='$code' "));
		if ($stockno['snum'] != '') {
			$stocknumfromdb = $stockno['snum'] + 1;
		} else {
			$stocknumfromdb = 1;
		}




		mysqli_query($this->conn, "insert into stock(stock_num,desc_no_of_items,desc_names,consignor_id,consignee_id, eway_bill, weight,delivery_type,pay_type,created_on,code,additional_charges,total,rate,delivery_status) values ('$stocknumfromdb','$itemno','$itemdesc','$consignor_user','$consignee_user','$ewayno','$weight','$deliverytype','$paytype','$ldate','$code','$additional','$total','$rate','Booked')");
		// echo "<script>window.location='assign-stock.php?lrno=".$stocknum."'; target = '_blank';</script>";


		//echo "<script>window.location='add-stock.php';</script>";
		//echo "<script>window.location='print-stock.php?lrno=".$stocknumfromdb."'; target = '_blank';</script>";
		//return $stocknumfromdb;	
		//printpage($stocknumfromdb;);

		echo "<script>var url='print-stock.php?lrno=" . $stocknumfromdb . "';window.open(url, '_blank');</script>";


	}

	function printpage($stocknumfromdb)
	{

		echo "<script>window.location='print-stock.php?lrno=" . $stocknumfromdb . "'; target = '_blank';</script>";
	}

	function updatestock($lrno, $code)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET

		//$code=$_SESSION['admincode'];
		$dateformatchange = str_replace("/", "-", $date);
		$ldate = date('Y-m-d', strtotime($dateformatchange));

		$desc_no_items = implode("~~~~", $itemno);
		$desc_names = implode("~~~~", $itemdesc);
		$rates = implode("~~~~", $rate);
		//echo"update stock set consignor_id='$consignor_user', consignee_id='$consignee_user', amount='$amount', eway_bill='$ewayno', weight='$weight',delivery_type='$deliverytype',pay_type='$paytype',desc_no_of_items='$desc_no_items',desc_names='$desc_names',private_Mark='$private' where stock_num='$lrno' and code='$code'";

		mysqli_query($this->conn, "update stock set consignor_id='$consignor_user',created_on='$ldate', consignee_id='$consignee_user', amount='$amount', eway_bill='$ewayno', weight='$weight',delivery_type='$deliverytype',pay_type='$paytype',desc_no_of_items='$desc_no_items',desc_names='$desc_names',private_Mark='$private',rate='$rates',total='$total',additional_charges='$additional' where stock_num='$lrno' and code='$code'");

		//echo "<script>window.location='updatereceivedamount.php?code=".$code."&searchlrno=".$lrno."';</script>";
		echo "<script>window.location='assign-stock.php';</script>";

	}

	function assignstock()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$ldate = date('Y-m-d', time());
		mysqli_query($this->conn, "insert into assign_stock(stock_id,invoice_id,assigned_date) values ('$stock','$invoice','$ldate')");
		echo "<script>window.location='assign-stock.php?assign=suc';</script>";
	}
	function addcitydetails()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$subcity = implode(",", $subcity);
		mysqli_query($this->conn, "insert into city(main_city,sub_city) values ('$maincity','$subcity')");
		echo "<script>window.location='city_details.php?assign=suc';</script>";
	}
	function updatecitydetails()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$subcity = implode(",", $subcity);
		mysqli_query($this->conn, "update city set main_city='$maincity',sub_city='$subcity' where id='$id'");
		echo "<script>window.location='city_details.php';</script>";
	}
	function updatedelistatus($searchlrno)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$date = date('Y-m-d', time());
		mysqli_query($this->conn, "update stock set delivery_status='$delivery',delivery_date='$date',delivered_to='$delito' where stock_num='$searchlrno'");
		echo "<script>window.location='update-status.php';</script>";
	}
	function select_city($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from city where id='$id'");
		return $sql;

	}
	function delete_city($del)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from city where id='$del'");
		echo "<script>window.location='city_details.php';</script>";
	}
	function addcatdetails()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "insert into category(category,goods_description) values ('$category','$cate')");
		echo "<script>window.location='category.php?assign=suc';</script>";
	}
	function updatecatdetails()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "update category set category='$category',goods_description='$cate' where id='$id'");
		echo "<script>window.location='category.php';</script>";
	}
	function select_cat($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from category where id='$id'");
		return $sql;

	}
	function delete_cat($del)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from category where id='$del'");
		echo "<script>window.location='category.php';</script>";
	}
	function addcity()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "insert into city_details(city) values ('$city')");
		echo "<script>window.location='cityrates.php?assign=suc';</script>";
	}
	function selectrate($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from client_details where id='$id'");
		return $sql;

	}
	function updatecityrates()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$data = array_combine($goode, $rate);
		//$rat=implode(",",$data);
		$r = http_build_query($data, ' ', ',');
		$rat = str_replace("=", "~", $r);
		mysqli_query($this->conn, "update client_details set category_rate='$rat' where id='$id'");
		echo "<script>alert('Updated Successfully');</script>";
		echo "<script>window.location='add-user.php';</script>";
	}
	function addcityrates()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$ssrates = implode(",", $ssrate);
		$hrrates = implode(",", $hrrate);
		$msrates = implode(",", $msrate);
		$lrates = implode(",", $lrate);
		$swrates = implode(",", $swrate);
		$prates = implode(",", $prate);
		$pgrates = implode(",", $pgrate);
		$crates = implode(",", $crate);
		$aprates = implode(",", $aprate);
		$fgrates = implode(",", $fgrate);
		$sgrates = implode(",", $sgrate);
		$kkrates = implode(",", $kkrate);
		$egrates = implode(",", $egrate);
		$hgrates = implode(",", $hgrate);
		$alrates = implode(",", $alrate);
		mysqli_query($this->conn, "update city_details set ss_goods='$ssrates',hardware='$hrrates',ms_goods='$msrates',leather='$lrates',sanitaryware='$swrates',plywoods='$prates',plastic_goods='$pgrates',
	chemical='$crates',auto_parts='$aprates',fancy_goods='$fgrates',stationary_goods='$sgrates',kumkum='$kkrates',electric_goods='$egrates',hlm_goods='$hgrates',aluminium='$alrates' where id='$id'");
		echo "<script>window.location='cityrates.php?assign=suc';</script>";
	}
	function updatecity()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "update city_details set city='$city' where id='$id'");
		echo "<script>window.location='cityrates.php';</script>";
	}
	function selectcity($cityid)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET

		$sql = mysqli_query($this->conn, "select * from city_details where id='$cityid'");
		return $sql;

	}
	function deletecity($del)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from city_details where id='$del'");
		echo "<script>window.location='cityrates.php';</script>";
	}
	function addlno()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "insert into travel(type,details) values ('1','$lorryno')");
		echo "<script>window.location='travel.php?assign=suc';</script>";
	}
	function updatelno()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "update travel set type='1',details='$lorryno' where id='$lno'");
		echo "<script>window.location='travel.php';</script>";
	}
	function select_lno($lno)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from travel where id='$lno'");
		return $sql;
	}
	function delete_lno($del)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from travel where id='$del'");
		echo "<script>window.location='travel.php';</script>";
	}
	function addname()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "insert into travel(type,details) values ('2','$name')");
		echo "<script>window.location='travel.php?assign=suc';</script>";
	}
	function updatename()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "update travel set type='2',details='$name' where id='$nam'");
		echo "<script>window.location='travel.php';</script>";
	}
	function select_name($nam)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from travel where id='$nam'");
		return $sql;
	}
	function delete_name($ndel)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from travel where id='$ndel'");
		echo "<script>window.location='travel.php';</script>";
	}
	function addphn()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "insert into travel(type,details) values ('3','$phoneno')");
		echo "<script>window.location='travel.php?assign=suc';</script>";
	}
	function updatephn()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		mysqli_query($this->conn, "update travel set type='3',details='$phoneno' where id='$phn'");
		echo "<script>window.location='travel.php';</script>";
	}
	function select_phn($phn)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from travel where id='$phn'");
		return $sql;
	}
	function delete_phn($pdel)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from travel where id='$pdel'");
		echo "<script>window.location='travel.php';</script>";
	}
	function insertstock($stock, $lorry)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$ldate = date('Y-m-d', time());
		mysqli_query($this->conn, "insert into assign_stock(stock_id,lorry_id,assigned_date) values ('$stock','$lorry','$ldate')");
	}
	function getallstocks()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		$sql = mysqli_query($this->conn, "SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id not in (select stock_id from assign_stock) and stock.code='$code' and delivery_status='Booked' order by stock.stock_num desc");

		return $sql;
	}
	function getstocksdeli()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		if ($code == 'TEN') {
			$sub = mysqli_query($this->conn, "SELECT sub_city FROM `city` where main_city in (select id from city_details where city='Tirunelveli')");
			$subc1 = mysqli_fetch_assoc($sub);
			$subcity = explode(",", $subc1['sub_city']);
			$scity = mysqli_query($this->conn, "select city from city_details where id in 
	('" . implode("','", $subcity) . "')");
			while ($sccity = mysqli_fetch_array($scity)) {
				$fo = $sccity['city'];
				$subc[] = $fo;
			}
			$sql = mysqli_query($this->conn, "SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id in (select stock_id from assign_stock) and  (cdd.client_city='Tirunelveli' or cdd.client_city in ('" . implode("','", $subc) . "')) and stock.created_on < CURRENT_DATE() and stock.delivery_status='1' order by stock.stock_num desc");
		} else if ($code == 'TUT') {
			$sub = mysqli_query($this->conn, "SELECT sub_city FROM `city` where main_city in (select id from city_details where city='Tuticorin')");
			$subc1 = mysqli_fetch_assoc($sub);
			$subcity = explode(",", $subc1['sub_city']);
			$scity = mysqli_query($this->conn, "select city from city_details where id in 
	('" . implode("','", $subcity) . "')");
			while ($sccity = mysqli_fetch_array($scity)) {
				$fo = $sccity['city'];
				$subc[] = $fo;
			}
			$sql = mysqli_query($this->conn, "SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id in (select stock_id from assign_stock) and  (cdd.client_city='Tuticorin' or cdd.client_city in ('" . implode("','", $subc) . "')) and stock.created_on < CURRENT_DATE() and stock.delivery_status='1' order by stock.stock_num desc");
		} else if ($code == "NGR") {
			$sub = mysqli_query($this->conn, "SELECT sub_city FROM `city` where main_city in (select id from city_details where city='Nagercoil')");
			$subc1 = mysqli_fetch_assoc($sub);
			$subcity = explode(",", $subc1['sub_city']);
			$scity = mysqli_query($this->conn, "select city from city_details where id in 
	('" . implode("','", $subcity) . "')");
			while ($sccity = mysqli_fetch_array($scity)) {
				$fo = $sccity['city'];
				$subc[] = $fo;
			}
			$sql = mysqli_query($this->conn, "SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id in (select stock_id from assign_stock) and  (cdd.client_city='Nagercoil' or cdd.client_city in ('" . implode("','", $subc) . "')) and stock.created_on < CURRENT_DATE() and stock.delivery_status='1' order by stock.stock_num desc");
		}
		return $sql;
	}
	function getdelistockbylrno($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.id in (select stock_id from assign_stock) and stock.stock_num='$id'");
		return $sql;
	}
	function getinvoicestocks($id)
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		$addin = mysqli_query($this->conn, "select * from add_invoice where id='$id'");
		$invoice = mysqli_fetch_assoc($addin);
		$cityid = $invoice['city_id'];
		$cit1 = mysqli_query($this->conn, "select * from city where id='$cityid'");
		$city1 = mysqli_fetch_assoc($cit1);
		$cid = $city1['main_city'];

		$sub = mysqli_query($this->conn, "select sub_city from city where main_city='$cid'");
		$subc1 = mysqli_fetch_assoc($sub);
		$subcity = explode(",", $subc1['sub_city']);
		$scity = mysqli_query($this->conn, "select city,id from city_details where id in ('" . implode("','", $subcity) . "')");

		$sccity = mysqli_fetch_assoc($scity);
		//$subc=explode(",",$sccity['city']);
		while ($sccity = mysqli_fetch_array($scity)) {
			$subc[] = $sccity['id'];
		}


		//'".implode("','",$subc)."'




		$sql = mysqli_query($this->conn, "SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id not in (select stock_id from assign_stock)  and (cdd.client_city in (select id from city_details where id='$cid') or cdd.client_city in ('" . implode("','", $subcity) . "'))
  and stock.code='$code' order by stock.stock_num desc");

		return $sql;
	}

	function getinvoicestocksassign($id)
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		$addin = mysqli_query($this->conn, "select * from add_invoice where id='$id'");
		$invoice = mysqli_fetch_assoc($addin);
		$cityid = $invoice['city_id'];
		$cit1 = mysqli_query($this->conn, "select * from city where id='$cityid'");
		$city1 = mysqli_fetch_assoc($cit1);
		$cid = $city1['main_city'];

		$sub = mysqli_query($this->conn, "select sub_city from city where main_city='$cid'");
		$subc1 = mysqli_fetch_assoc($sub);
		$subcity = explode(",", $subc1['sub_city']);
		$scity = mysqli_query($this->conn, "select city,id from city_details where id in ('" . implode("','", $subcity) . "')");

		$sccity = mysqli_fetch_assoc($scity);
		//$subc=explode(",",$sccity['city']);
		while ($sccity = mysqli_fetch_array($scity)) {
			$subc[] = $sccity['id'];
		}


		//'".implode("','",$subc)."'




		$sql = mysqli_query($this->conn, "SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id not in (select stock_id from assign_stock)  and (cdd.client_city in (select id from city_details where id='$cid') or cdd.client_city in ('" . implode("','", $subcity) . "'))
  and stock.code='$code' and stock.delivery_status!='Cancelled' order by stock.stock_num desc");

		return $sql;
	}




	function delete_invoice_stock($del, $id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from assign_stock where stock_id='$del'");
		echo "<script>window.location='assigned-invoice.php?id=$id';</script>";
	}
	function getinstocks($id)
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		$addin = mysqli_query($this->conn, "select * from add_invoice where id='$id'");
		$invoice = mysqli_fetch_assoc($addin);
		$cityid = $invoice['city_id'];
		$cit1 = mysqli_query($this->conn, "select * from city where id='$cityid'");
		$city1 = mysqli_fetch_assoc($cit1);
		$cid = $city1['main_city'];

		/*$sub=mysqli_query($this->conn, "select sub_city from city where id='$cityid'");
		$subc=mysqli_fetch_assoc($sub);
		$subcity=explode(",",$subc['sub_city']);*/

		$sub = mysqli_query($this->conn, "select sub_city from city where main_city='$cid'");
		$subc1 = mysqli_fetch_assoc($sub);
		$subcity = explode(",", $subc1['sub_city']);


		$scity = mysqli_query($this->conn, "select city,id from city_details where id in ('" . implode("','", $subcity) . "')");

		$sccity = mysqli_fetch_assoc($scity);

		while ($sccity = mysqli_fetch_array($scity)) {
			$subc[] = $sccity['id'];
		}


		//	$sccity=mysqli_fetch_assoc($scity);
//	$subc=explode(",",$sccity['city']);
		$sql = mysqli_query($this->conn, "SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id  in (select stock_id from assign_stock where invoice_id='$id') and (cdd.client_city in (select id from city_details where id='$cid') or cdd.client_city in ('" . implode("','", $subcity) . "'))
  and stock.code='$code' order by stock.stock_num desc");




		// in (select stock_id from assign_stock where invoice_id='$id')

		return $sql;
	}


	function gettopaystock($id, $codenew = '')
	{
		// session already started by header.php
		$code = $_SESSION['admincode'];
		$addin = mysqli_query($this->conn, "select * from add_invoice where id='$id'");
		$invoice = mysqli_fetch_assoc($addin);
		$cityid = $invoice['city_id'];
		$cit1 = mysqli_query($this->conn, "select * from city where id='$cityid'");
		$city1 = mysqli_fetch_assoc($cit1);
		$cid = $city1['main_city'];

		/*$sub=mysqli_query($this->conn, "select sub_city from city where id='$cityid'");
		$subc=mysqli_fetch_assoc($sub);
		$subcity=explode(",",$subc['sub_city']);*/

		$sub = mysqli_query($this->conn, "select sub_city from city where main_city='$cid'");
		$subc1 = mysqli_fetch_assoc($sub);
		$subcity = explode(",", $subc1['sub_city']);


		$scity = mysqli_query($this->conn, "select city,id from city_details where id in ('" . implode("','", $subcity) . "')");

		$sccity = mysqli_fetch_assoc($scity);

		while ($sccity = mysqli_fetch_array($scity)) {
			$subc[] = $sccity['id'];
		}


		//	$sccity=mysqli_fetch_assoc($scity);
//	$subc=explode(",",$sccity['city']);
		$codeval = '';
		if ($code == '') {
			$codeval = $codenew;
		} else {
			$codeval = $code;
		}

		$sql = mysqli_query($this->conn, "SELECT sum(stock.total) as topay,stock.pay_type as pay,stock.consignor_id,stock.consignee_id,stock.id,cdd.id 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id  in (select stock_id from assign_stock where invoice_id='$id') and (cdd.client_city in (select id from city_details where id='$cid') or cdd.client_city in ('" . implode("','", $subcity) . "'))
  and stock.code='$codeval' and stock.pay_type=1 order by stock.stock_num desc");




		// in (select stock_id from assign_stock where invoice_id='$id')

		return $sql;
	}


	function gettoforwardfreight($id)
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		$addin = mysqli_query($this->conn, "select * from add_invoice where id='$id'");
		$invoice = mysqli_fetch_assoc($addin);
		$cityid = $invoice['city_id'];
		$cit1 = mysqli_query($this->conn, "select * from city where id='$cityid'");
		$city1 = mysqli_fetch_assoc($cit1);
		$cid = $city1['main_city'];

		/*$sub=mysqli_query($this->conn, "select sub_city from city where id='$cityid'");
		$subc=mysqli_fetch_assoc($sub);
		$subcity=explode(",",$subc['sub_city']);*/

		$sub = mysqli_query($this->conn, "select sub_city from city where main_city='$cid'");
		$subc1 = mysqli_fetch_assoc($sub);
		$subcity = explode(",", $subc1['sub_city']);


		$scity = mysqli_query($this->conn, "select city,id from city_details where id in ('" . implode("','", $subcity) . "')");

		$sccity = mysqli_fetch_assoc($scity);

		while ($sccity = mysqli_fetch_array($scity)) {
			$subc[] = $sccity['id'];
		}


		//	$sccity=mysqli_fetch_assoc($scity);
//	$subc=explode(",",$sccity['city']);
		$sql = mysqli_query($this->conn, "SELECT sum(stock.total) as topay,stock.pay_type as pay,stock.consignor_id,stock.consignee_id,stock.id,cdd.id 
FROM   stock
left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
  WHERE stock.id  in (select stock_id from assign_stock where invoice_id='$id') and cdd.client_city in ('" . implode("','", $subcity) . "')
  and stock.code='$code'  order by stock.stock_num desc");



		/*echo "SELECT sum(stock.total) as topay,stock.pay_type as pay,stock.consignor_id,stock.consignee_id,stock.id,cdd.id 
		FROM   stock
		left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id
		  WHERE stock.id  in (select stock_id from assign_stock where invoice_id='$id') and cdd.client_city in ('".implode("','",$subcity)."')
		  and stock.code='$code'  order by stock.stock_num desc";*/


		// in (select stock_id from assign_stock where invoice_id='$id')

		return $sql;
	}










	function getstockbydate($dates)
	{
		$date = date('Y-m-d', strtotime($dates));
		$sql = mysqli_query($this->conn, "SELECT stock.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress 
FROM   stock
LEFT OUTER JOIN assign_stock
  ON (stock.id = assign_stock.stock_id)
 left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id WHERE assign_stock.stock_id IS NULL and stock.created_on='$date' ");
		return $sql;
	}
	function getlorry()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		$sql = mysqli_query($this->conn, "select * from lorry_details where created_on='$date' and code='$code' ");
		while ($res = mysqli_fetch_assoc($sql)) {
			$index = $res['id'];
			$sts[$index] = $res['lorry_no'];
		}
		return $sts;
	}
	function getlorrystock()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];

		$sql = mysqli_query($this->conn, "select * from lorry_details where code='$code' and status=0 ");
		while ($res = mysqli_fetch_assoc($sql)) {
			$index = $res['id'];
			$sts[$index] = $res['lorry_no'];
		}
		return $sts;
	}
	function getlorryorder($id)
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		//echo "select sequence from lorry_details where code='$code' and status=0 and id='$id'";
		$sql = mysqli_query($this->conn, "select sequence,status from lorry_details where code='$code' and status=1 and id='$id' ");

		return $sql;
	}
	function getlorrydet()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		$sql = mysqli_query($this->conn, "select * from lorry_details where created_on='$date' and code='$code' ");
		return $sql;
	}
	function getlorrydet2($lid)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from lorry_details where lorry_no='$lid' ");
		return $sql;
	}
	function getlorrydetails()
	{
		$date = date('Y-m-d', time());
		$code = $_SESSION['admincode'];
		$sql = mysqli_query($this->conn, "select * from lorry_details where created_on='$date' and code ='$code' ");
		return $sql;
	}
	function getuserdetails()
	{

		$sql = mysqli_query($this->conn, "select * from client_details order by client_name");
		return $sql;
	}
	function getconsignordetails()
	{

		$sql = mysqli_query($this->conn, "select * from client_details where client_type='Consignor' order by client_name");
		return $sql;
	}
	function getconsigneedetails()
	{

		$sql = mysqli_query($this->conn, "select * from client_details where client_type='Consignee' order by client_name");
		return $sql;
	}
	function getcode()
	{
		$code = $_SESSION['admincode'];
		//	echo "select * from code where code!='$code' and type=2";
		$sql = mysqli_query($this->conn, "select * from admin where code!='$code' and type=2 ");
		return $sql;
	}
	function getms()
	{
		$ms = $_SESSION['admincode'];

		$sql = mysqli_query($this->conn, "select * from admin where code='MS' and type=2 ");
		return $sql;
	}
	function getadminlorrydetailsview($id)
	{
		$whr = '';

		if (!empty($id)) {
			$whr .= " and ld.id='$id' ";
		}

		$sql = mysqli_query($this->conn, "select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' " . $whr . " order by s.stock_num asc");

		return $sql;
	}

	function getcurrentstatus($city, $date)
	{
		$whr = '';

		if (!empty($city)) {
			$whr .= " and s.code='$city' ";
		}
		$dateformatchang = str_replace("/", "-", $date);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if (!empty($fdate)) {
			$whr .= " and s.created_on='$fdate' ";
		}
		//echo "select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' ".$whr."";

		$sql = mysqli_query($this->conn, "select s.*,cd.client_city as city from stock s inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' " . $whr . " order by cd.client_city ");
		return $sql;
	}

	function getcurrentstatus1($city, $date)
	{
		$whr = '';

		if (!empty($city)) {
			$whr .= " and s.code='$city' ";
		}
		$dateformatchang = str_replace("/", "-", $date);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if (!empty($fdate)) {
			$whr .= " and s.created_on='$fdate' ";
		}
		//echo "select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' ".$whr."";

		$sql = mysqli_query($this->conn, "select s.*,cd.client_city as city from stock s inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' " . $whr . " order by s.id ");
		return $sql;
	}

	function citylist($fromdate, $todate)
	{
		$whr = '';


		$dateformatchang = str_replace("/", "-", $fromdate);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if (!empty($fdate)) {
			$whr .= " and s.created_on >='$fdate' ";
		}
		$dateformatchange = str_replace("/", "-", $todate);
		$tdate = date('Y-m-d', strtotime($dateformatchange));
		if (!empty($tdate)) {
			$whr .= " and s.created_on <='$tdate' ";
		}
		//echo "select cd.client_city from stock s inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' ".$whr." group by cd.client_city desc ";
		$sql = mysqli_query($this->conn, "select cd.client_city from stock s inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' " . $whr . " group by cd.client_city desc ");
		return $sql;
	}


	function viewcitystock($fromdate, $todate, $city, $delivery, $code)
	{
		$whr = '';



		$dateformatchang = str_replace("/", "-", $fromdate);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if (!empty($fdate)) {
			$whr .= " and s.created_on >='$fdate' ";
		}
		$dateformatchange = str_replace("/", "-", $todate);
		$tdate = date('Y-m-d', strtotime($dateformatchange));
		if (!empty($tdate)) {
			$whr .= " and s.created_on <='$tdate' ";
		}
		if (!empty($city)) {
			$whr .= " and client_city ='$city' ";
		}
		if (!empty($code)) {
			$whr .= " and s.code ='$code' ";
		}
		if ($delivery != '') {
			$whr .= " and s.delivery_status ='$delivery' ";
		}
		//echo "select ld.id,ld.created_on,ld.*,s.*,cd.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' ".$whr." order by s.stock_num asc";
		$sql = mysqli_query($this->conn, "select ld.id,ld.created_on,ld.*,s.*,cd.*,s.code as scode,s.created_on as stockdate from lorry_details ld  left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id inner join client_details cd on s.consignee_id=cd.id where s.stock_num!='' " . $whr . " order by s.code,s.stock_num asc");
		return $sql;
	}



	function getclientstatus($city, $fromdate, $todate, $consigner, $paytype)
	{
		$whr = '';

		if (!empty($city)) {
			$whr .= " and s.code='$city' ";
		}
		if (!empty($paytype)) {
			$whr .= " and s.pay_type='$paytype' ";
		}
		$dateformatchang = str_replace("/", "-", $fromdate);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if (!empty($fdate)) {
			$whr .= " and s.created_on >='$fdate' ";
		}

		$dateformatchange = str_replace("/", "-", $todate);
		$ldate = date('Y-m-d', strtotime($dateformatchange));
		if (!empty($ldate)) {
			$whr .= " and s.created_on <='$ldate' ";
		}
		if (!empty($consigner)) {
			$whr .= " and cd.client_name like '%$consigner%'";
		}
		//echo "select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' ".$whr."";
//echo "select * from stock s inner join client_details cd on s.consignor_id =cd.id where s.stock_num!='' ".$whr." order by s.id desc";
		$sql = mysqli_query($this->conn, "select * from stock s inner join client_details cd on s.consignor_id =cd.id where s.stock_num!='' " . $whr . " order by s.id desc ");
		return $sql;
	}

	function getclientstatus2($city, $fromdate, $todate, $consigner, $paytype)
	{
		$whr = '';

		if (!empty($city)) {
			$whr .= " and s.code='$city' ";
		}
		if (!empty($paytype)) {
			$whr .= " and s.pay_type='$paytype' ";
		}
		$dateformatchang = str_replace("/", "-", $fromdate);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if (!empty($fdate)) {
			$whr .= " and s.created_on >='$fdate' ";
		}

		$dateformatchange = str_replace("/", "-", $todate);
		$ldate = date('Y-m-d', strtotime($dateformatchange));
		if (!empty($ldate)) {
			$whr .= " and s.created_on <='$ldate' ";
		}
		if (!empty($consigner)) {
			$whr .= " and cd.client_name like '%$consigner%'";
		}
		//echo "select ld.id,ld.created_on,ld.*,s.* from lorry_details ld left join assign_stock asst on ld.id=asst.lorry_id left join stock s on asst.stock_id=s.id where s.stock_num!='' ".$whr."";
//echo "select * from stock s inner join client_details cd on s.consignor_id =cd.id where s.stock_num!='' ".$whr." order by s.id desc";
		$sql = mysqli_query($this->conn, "select *from stock s inner join client_details cd on s.consignee_id =cd.id where s.stock_num!='' " . $whr . " order by s.id desc ");
		return $sql;
	}

	function getpaidamount($city, $date)
	{
		$whr = '';

		if (!empty($city)) {
			$whr .= " and s.code='$city' ";
		}
		$dateformatchang = str_replace("/", "-", $date);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if (!empty($fdate)) {
			$whr .= " and s.created_on='$fdate' ";
		}


		$sql = mysqli_query($this->conn, "select sum(s.amount) as bal from  stock s  where s.stock_num!='' and s.pay_type='2' " . $whr . " ");
		return $sql;
	}

	function gettopayamount($city, $date)
	{
		$whr = '';

		if (!empty($city)) {
			$whr .= " and s.code='$city' ";
		}
		$dateformatchang = str_replace("/", "-", $date);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if (!empty($fdate)) {
			$whr .= " and s.created_on='$fdate' ";
		}


		$sql = mysqli_query($this->conn, "select sum(s.amount) as bal from stock s  where s.stock_num!='' and s.pay_type='1' " . $whr . " ");
		return $sql;
	}

	function getadminlorrydetails($city, $date)
	{
		$whr = '';
		if (!empty($city)) {
			$whr .= " and code='$city' ";
		}

		$dateformatchang = str_replace("/", "-", $date);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if (!empty($fdate)) {

			$whr .= " and created_on ='$fdate'  ";
		}
		//echo "select * from lorry_details where id!='' ".$whr."  order by created_on desc";
		$sql = mysqli_query($this->conn, "select * from lorry_details where id!='' " . $whr . "  order by created_on desc");
		return $sql;
	}

	function getarrivelorry($date)
	{
		$whr = '';
		$code = $_SESSION['admincode'];

		$dateformatchang = str_replace("/", "-", $date);
		$fdate = date('Y-m-d', strtotime($dateformatchang));
		if ($fdate) {
			$whr .= " and arr_date ='$fdate'  ";
		}
		// echo "select * from lorry_details where id!='' ".$whr." order by created_on desc";
		$sql = mysqli_query($this->conn, "select * from lorry_details where id!='' " . $whr . " and code!='$code' order by created_on desc");
		return $sql;
	}

	function getconsignername($consignor)
	{

		$sql = mysqli_query($this->conn, "select * from client_details where id='$consignor' order by id desc");
		return $sql;
	}

	function getconsigneename($consignee)
	{

		$sql = mysqli_query($this->conn, "select * from client_details where  id='$consignee' order by id desc");
		return $sql;
	}
	function getaccountsuer()
	{

		$sql = mysqli_query($this->conn, "select cd.id,cd.client_name from client_details cd inner join stock s on s.consignor_id=cd.id where pay_type='3' group by cd.id");
		return $sql;
	}
	function getcity()
	{

		$sql = mysqli_query($this->conn, "select * from admin cd where city!='' group by city");
		return $sql;
	}
	function getacc()
	{
		$id = $_SESSION['adminid'];
		$sql = mysqli_query($this->conn, "select * from admin where id!='$id' and type=2 ");
		return $sql;
	}
	function filteruser($city, $fromdate, $todate, $client)
	{
		$whr = '';
		$datefromformatchange = str_replace("/", "-", $fromdate);
		$datetoformatchange = str_replace("/", "-", $todate);
		$fdate = date('Y-m-d', strtotime($datefromformatchange));
		$tdate = date('Y-m-d', strtotime($datetoformatchange));

		if (!empty($fromdate) && !empty($todate)) {

			$whr .= " and s.created_on between '" . $fdate . "' and '" . $tdate . "'";
		}
		if (!empty($fromdate)) {

			$whr .= " and s.created_on >= '" . $fdate . "' ";
		}
		if (!empty($todate)) {

			$whr .= " and s.created_on <= '" . $tdate . "'";
		}


		if (!empty($client)) {
			if (is_numeric($client)) {
				$whr .= " and s.consignor_id = $client";
			} else {
				$whr .= " and cd.client_name like '%$client%'";
			}
		}

		if (!empty($city)) {
			$whr .= " and s.code = '" . $city . "'";
		}


		if (!empty($fromdate) || !empty($todate)) {
			// echo "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignor_id=cd.id where s.pay_type='3' ".$whr." ";
			$sql = mysqli_query($this->conn, "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignor_id=cd.id where s.pay_type='3' " . $whr . " ");
		}
		return $sql;
	}
	function filteruser2($city, $fromdate, $todate, $client)
	{
		$whr = '';
		$datefromformatchange = str_replace("/", "-", $fromdate);
		$datetoformatchange = str_replace("/", "-", $todate);
		$fdate = date('Y-m-d', strtotime($datefromformatchange));
		$tdate = date('Y-m-d', strtotime($datetoformatchange));

		if (!empty($fromdate) && !empty($todate)) {

			$whr .= " and s.created_on between '" . $fdate . "' and '" . $tdate . "'";
		}
		if (!empty($fromdate)) {

			$whr .= " and s.created_on >= '" . $fdate . "' ";
		}
		if (!empty($todate)) {

			$whr .= " and s.created_on <= '" . $tdate . "'";
		}


		if (!empty($client)) {
			if (is_numeric($client)) {
				$whr .= " and s.consignor_id = $client";
			} else {
				$whr .= " and cd.client_name like '%$client%'";
			}
		}

		if (!empty($city)) {
			$whr .= " and s.code = '" . $city . "'";
		}


		if (!empty($fromdate) || !empty($todate)) {
			//echo "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignee_id=cd.id where s.pay_type='3' ".$whr." ";
			$sql = mysqli_query($this->conn, "select cd.id,cd.client_name,cd.client_city,s.* from client_details cd inner join stock s on s.consignee_id=cd.id where s.pay_type='3' " . $whr . " ");
		}
		return $sql;
	}

	function rateupdate()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET

		for ($i = 0; $i < count($code); $i++)
			$sql = mysqli_query($this->conn, "update stock set amount='$rate[$i]' where stock_num='$code[$i]'");

		echo "<script>var acc='printaccount.php?city=$city&from=$fromdate&to=$todate&consignor=$consignor';
		var win=window.open(acc,'_blank');
		</script>";
	}

	function updatereceivedamount($lrno, $id, $stockid, $status)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET

		$dateformatchanger = str_replace("/", "-", $receiveddate);
		$ledate = date('Y-m-d', strtotime($dateformatchanger));

		$sql = mysqli_query($this->conn, "update stock set received_date='$ledate',received_amount='$receivedamount',comment='$comment',delivery_status='$status' where stock_num='$lrno' and id='$stockid'");

		echo "<script>window.location='viewarrivestockdetails.php?id=$id';</script>";
	}

	function delete_user_details($del)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from client_details where id='$del'");
		echo "<script>window.location='add-user.php';</script>";
	}
	function delete_assign_details($del)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from assign_stock where stock_id='$del'");
		echo "<script>window.location='adminlorrydetails.php';</script>";
	}
	function delete_current_details($del)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "delete from stock where id='$del'");
		echo "<script>window.location='currentstatus.php';</script>";
	}
	function delete_lorry_details($del)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET

		$sql = mysqli_query($this->conn, "delete from lorry_details where id='$del'");
		echo "<script>window.location='adminlorrydetails.php';</script>";
	}
	function select_user_details($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from client_details where id='$id'");
		return $sql;

	}
	function select_lorry_details($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from lorry_details where id='$id'");
		return $sql;

	}
	function select_admin($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$sql = mysqli_query($this->conn, "select * from admin where id='$id'");
		return $sql;

	}
	function updateuser($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$dateformatchang = str_replace("/", "-", $date);
		$dat = date('Y-m-d', strtotime($dateformatchang));

		$sql = mysqli_query($this->conn, "update client_details set client_name='$consignorname',client_address='$consignoraddress',client_city='$consignorcity',client_mobile='$consignorphone',pin_code='$pincode',client_gst='$consignorgst',billing_type='$billing_type',category='$category',client_type='$client_type' where id='$id'");

		echo "<script>window.location='add-user.php';</script>";
	}
	function adduser()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		if ($consignorgst != '') {
			$sql = mysqli_fetch_assoc(mysqli_query($this->conn, "select * from client_details where client_gst='$consignorgst' "));
		}
		$clientid = $sql['id'];
		if ($sql['id'] == '') {
			$code = $_SESSION['admincode'];
			$type = $_SESSION['type'];
			mysqli_query($this->conn, "insert into client_details(client_name,client_address,client_city,client_mobile,pin_code,client_gst,billing_type,category,client_type) values	('$consignorname','$consignoraddress','$consignorcity','$consignorphone','$pincode','$consignorgst','$billing_type','$category','$client_type')");
			if ($type != 1) {
				echo "<script>window.location='add-stock.php';</script>";
			}
		}
		return $clientid;
	}
	function citysequence()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		if (!empty($orderbox)) {
			$mergecity = array_combine($orderbox, $citiesname);
			ksort($mergecity);
			$sequence = implode(",", $mergecity);
			$sql = mysqli_query($this->conn, "update lorry_details set sequence='$sequence',status='$status' where id='$lorryid'");
		}
		echo "<script>window.location='print-lorrystatus.php?lorry=" . $lorryid . "';</script>";
	}

	function updatelorry($id)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$dateformatchange = str_replace("/", "-", $date);
		$dat = date('Y-m-d', strtotime($dateformatchange));

		$sql = mysqli_query($this->conn, "update lorry_details set driver_name='$drivername',driver_phone='$driverno',`to`='$to_lo',lorry_no='$lorryno',created_on='$dat' where id='$id'");

		echo "<script>window.location='add-lorry.php';</script>";
	}

	function getlorrydetailsbydate($date)
	{
		$date = date('Y-m-d', strtotime($date));
		$sql = mysqli_query($this->conn, "select * from lorry_details where created_on='$date' ");
		return $sql;
	}
	function getlorrybydate($dates)
	{
		$dateformatchange = str_replace("/", "-", $dates);
		$date = date('Y-m-d', strtotime($dateformatchange));
		$code = $_SESSION['admincode'];

		$sql = mysqli_query($this->conn, "select * from lorry_details where created_on='$date' and code='$code' ");
		while ($res = mysqli_fetch_assoc($sql)) {
			$index = $res['id'];
			$sts[$index] = $res['lorry_no'];
		}
		return $sts;
	}
	function getstockbyid($id)
	{
		$sql = mysqli_query($this->conn, "select consignor_name,consignee_name,amount,weight from stock where id='$id' ");
		return $sql;
	}
	function searchuser($id)
	{
		$sql = mysqli_query($this->conn, "select * from client_details where id='$id'");
		return $sql;
	}
	function getstockdetailsbylrno($id, $code)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET

		//$code=$_SESSION['admincode'];
//echo "select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$id' and stock.code='$code' ";
		$sql = mysqli_query($this->conn, "select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$id' and stock.code='$code' ");




		return $sql;
	}
	function getlrcode($id, $code)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
//echo "select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$id' and stock.code='$code' ";


		$sql = mysqli_query($this->conn, "select stock.* ,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$id' and stock.code='$code' ");




		return $sql;
	}
	function getstockdetailsbylrnorecevied($lrno)
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET

		$code = $_SESSION['admincode'];
		//echo "select stock.* ,cd.id as clientid,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$lrno'";
		$sql = mysqli_query($this->conn, "select stock.* ,cd.id as clientid,cd.client_name as consignorname,cd.client_city as consignorcity,cd.client_mobile as consignormob,cd.client_gst as consignorgst,cdd.client_name as consigneename,cdd.client_city as consigneecity,cdd.client_mobile as consigneemob,cdd.client_gst as consigneegst from stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where stock.stock_num='$lrno' ");




		return $sql;
	}

	function getlorrybyid($id)
	{
		$sql = mysqli_fetch_assoc(mysqli_query($this->conn, "select * from lorry_details where id='$id' "));
		return $sql;
	}

	function getclientname($consignor)
	{
		$whr = '';  // Bug fix: initialize before use (PHP 8 warning if not set)

		// Bug fix: is_int() always returns false for string input (from HTTP requests).
		// Use ctype_digit() to correctly detect numeric-only strings.
		if (ctype_digit((string) $consignor)) {
			$whr = "id = '" . mysqli_real_escape_string($this->conn, $consignor) . "'";
		} else {
			$safe = mysqli_real_escape_string($this->conn, $consignor);
			$whr = "client_name LIKE '%$safe%'";
		}

		// Bug fix: query now uses $whr instead of always searching by id
		$sql = mysqli_fetch_assoc(
			mysqli_query($this->conn, "SELECT * FROM client_details WHERE $whr LIMIT 1")
		);
		return $sql;
	}

	function getadmin()
	{
		$sql = mysqli_fetch_assoc(mysqli_query($this->conn, "select * from admin "));
		return $sql;
	}

	function getlorrystatusbyid($id)
	{
		//echo "select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city  from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' order by stock.stock_num ";
		$sql = mysqli_query($this->conn, "select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' order by city,stock.stock_num ");

		return $sql;
	}

	function getlorrystatusbyidcity($id)
	{
		//echo "select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' group by city order by city,stock.stock_num ";
		$sql = mysqli_query($this->conn, "select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' group by city order by city,stock.stock_num ");

		return $sql;
	}

	function getlorrystatusbyidd($id)
	{

		$sql = mysqli_query($this->conn, "select stock.* ,ast.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress,cdd.client_city as city from assign_stock ast left outer join stock on stock.id=ast.stock_id left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id where ast.lorry_id='$id' order by city,stock.stock_num limit 1");





		return $sql;
	}
	function getprofile()
	{
		//echo "select * from admin where id='".$_SESSION['adminid']."'";
		$sql = mysqli_fetch_assoc(mysqli_query($this->conn, "select * from admin where id='" . $_SESSION['adminid'] . "' "));
		return $sql;
	}
	function cityadmin()
	{
		$sql = mysqli_query($this->conn, "select * from admin where type='2'");
		return $sql;
	}
	function updateprofile()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$img = $hidimg;
		if ($_FILES['img1']['size'] > 0) {
			$uniqueid = time();
			$tempfile = $_FILES['img1']['tmp_name'];
			$img = $uniqueid . $_FILES['img1']['name'];
			move_uploaded_file($tempfile, "images/Logo/" . $img);
		}
		mysqli_query($this->conn, "update admin set company_name='$cname',company_address='$caddress',company_phone='$cphone',company_logo='$img' where id='" . $_SESSION['adminid'] . "' ");
		echo "<script>window.location='update-profile.php?update=success';</script>";
	}
	function addadmin()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$img = '';
		if ($_FILES['img1']['size'] > 0) {
			$uniqueid = time();
			$tempfile = $_FILES['img1']['tmp_name'];
			$img = $uniqueid . $_FILES['img1']['name'];
			move_uploaded_file($tempfile, "images/Logo/" . $img);
		}
		mysqli_query($this->conn, "insert into admin(username,password,city,code,type,company_name,company_address,company_phone,company_logo) values ('$username','$password','$city','$code',2,'$companyname','$companyaddress','$companyphone','$img') ");
		echo "<script>window.location='superadmin.php?add=success';</script>";
	}
	function updateadmin()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$img = $hidimg;
		if ($_FILES['img1']['size'] > 0) {
			$uniqueid = time();
			$tempfile = $_FILES['img1']['tmp_name'];
			$img = $uniqueid . $_FILES['img1']['name'];
			move_uploaded_file($tempfile, "images/Logo/" . $img);
		}
		mysqli_query($this->conn, "update admin set username='$username',password='$password',city='$city',code='$code',company_name='$companyname',company_address='$companyaddress',company_phone='$companyphone',company_logo='$img' where id='" . $id . "' ");
		echo "<script>window.location='superadmin.php?update=success';</script>";
	}

	function updatesavelorry()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET
		$datereplace = str_replace("/", "-", $date);
		$dateformat = date('Y-m-d', strtotime($datereplace));
		mysqli_query($this->conn, "UPDATE `close_lorry` SET `date`='$dateformat',`return_freight`='$return_freight',`toll_expense`='$toll_expense',`diesel_expense`='$diesel_expense',`kilometer_travelled`='$kilometer_travel',`litres_used`='$litres_used',`cleaner_driver_salary`='$cleaner_driver_salary',`lorry_maintenance`='$lorry_maintenance',`others`='$others',`total_balance`='$total_balance' WHERE invoice_id='$id'");
		echo "<script>window.location='close_lorry.php';</script>";



	}




	function updatesavecloselorry()
	{
		extract($_REQUEST); // PHP8-compat: works but consider replacing with explicit $_POST/$_GET

		$datereplace = str_replace("/", "-", $date);
		$dateformat = date('Y-m-d', strtotime($datereplace));

		mysqli_query($this->conn, "UPDATE `close_lorry` SET `date`='$dateformat',`lorry_status`='Closed',`return_freight`='$return_freight',`toll_expense`='$toll_expense',`diesel_expense`='$diesel_expense',`kilometer_travelled`='$kilometer_travel',`litres_used`='$litres_used',`cleaner_driver_salary`='$cleaner_driver_salary',`lorry_maintenance`='$lorry_maintenance',`others`='$others',`total_balance`='$total_balance' WHERE invoice_id='$id'");


		echo "<script>window.location='close_lorry.php';</script>";
	}



	function getcloselorry($id)
	{
		$sql = mysqli_query($this->conn, "select * from close_lorry where invoice_id='$id'");
		return $sql;
	}

}

?>