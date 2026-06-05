<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
$city = $obj->getcity();

if (!isset($_SESSION['admin'])) {
	header('Location:index.php');
	exit;
}

if (isset($del)) {
	$obj->delete_current_details($del);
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
			<b>Current Status</b>
			<div style="display:flex; align-items:flex-end; gap:16px; margin-top:8px; flex-wrap:wrap;">

				<div style="display:flex; flex-direction:column; min-width:200px; max-width:300px; flex:1;">
					<label for="city" style="font-weight:500; margin-bottom:4px;">City</label>
					<select name="city" id="city" onchange="lorrydetails()" class="select2" style="width:100%;">
						<option value="">Select City</option>
						<?php while ($val = mysqli_fetch_assoc($city)): ?>
							<option value="<?php echo htmlspecialchars($val['code']); ?>">
								<?php echo ucfirst($val['city']); ?>
							</option>
						<?php endwhile; ?>
					</select>
				</div>

				<div style="display:flex; flex-direction:column; min-width:180px; max-width:240px; flex:1;">
					<label for="fromdate" style="font-weight:500; margin-bottom:4px;">Date</label>
					<input type="date" name="fromdate" id="fromdate" class="textbox fromdate"
						max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>"
						onchange="lorrydetails()" style="width:100%;" />
				</div>

			</div>
		</div>
	</form>
</div>

<div class="w-100 float-left px-2" id="lorry_details"></div>

<script>
	function lorrydetails() {
		var date = $(".fromdate").val();
		var city = $("#city").val();
		var action = "currentstatus";
		$.ajax({
			type: 'post',
			url: 'ajax_data.php',
			data: { city: city, date: date, action: action },
			success: function (response) {
				$("#lorry_details").html(response);
			}
		});
	}

	$(function () {
		lorrydetails(); // auto-load today's records on page ready
	});
</script>
</body>

</html>