<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
$city = $obj->getcity();
?>
<form method="post" enctype="multipart/form-data">
	<div class="w-100  float-left  px-2">
		<div class="col-lg-2 col-xl-2 col-md-3 col-6 p-1 float-left" style="width:40%; font-size: 22px;"><b>
				Client Status</b> <br />
		</div>

		<div class="w-100  float-left  px-2">
			<div class="col-lg-2 col-xl-2 col-md-3 col-6 p-1 float-left">
				City <br />
				<select name="city" id="city" onchange="clientstatus()" class="select2" style="width:95%;">
					<option value="0">Select city</option>
					<?php while ($val = mysqli_fetch_assoc($city)) { ?>
						<option value="<?php echo $val['code']; ?>"><?php echo ucfirst($val['city']); ?></option>
					<?php } ?>
				</select>
			</div>
			<div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
				From Date<br />
				<input type="date" name="fromdate" id="fromdate" class="textbox from-date"
					max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" onchange="clientstatus()"
					style="width: 100% !important;" />
			</div>
			<div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
				To Date<br />
				<input type="date" name="todate" id="todate" class="textbox to-date" max="<?php echo date('Y-m-d'); ?>"
					value="<?php echo date('Y-m-d'); ?>" onchange="clientstatus()" style="width: 100% !important;" />
			</div>
			<div class="col-lg-2 col-xl-2 col-md-3 col-6 p-1 float-left">
				By Consignor<br />

				<input type="text" name="consignor_user" id="consignor-user" class="textbox consignor_user"
					onkeyup="clientstatus()" style=width:80%;>
			</div>
			<div class="col-lg-2 col-xl-2 col-md-3 col-6 p-1 float-left">
				Payment Type <br />
				<select name="paytype" id="paytype" onchange="clientstatus()" class="select2"
					style="width:95%; padding-top:40px;">
					<option value="">Select Type</option>
					<option value="2">Paid</option>
					<option value="3">Account</option>
					<option value="1">To Pay</option>


				</select>
			</div>
			<!--<div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
<br/><br/><a href="clientstatus2.php">View by Consignee</a>

<input type="text" name="consignee_user" id="consignee-user" class="textbox consignee_user" onkeyup="account()" >
</div>-->


		</div>
</form>
<div class="w-100 float-left" id="account_table"></div>
<script>

	function clientstatus() {
		var fromdate = $(".from-date").val();
		var todate = $(".to-date").val();
		var consignor = $("#consignor-user").val();

		var paytype = $("#paytype").val();
		var city = $("#city").val();
		var action = "clientstatus";
		$.ajax({
			type: 'post',
			url: 'ajax_data.php',
			data: { city: city, paytype: paytype, fromdate: fromdate, todate: todate, consignor: consignor, action: action },
			success: function (response) {
				$("#account_table").html(response);
			}
		});
	}
	$(function () {
		clientstatus(); // auto-load on page ready
	});
</script>
</body>

</html>