<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();

if (!isset($_SESSION['admin'])) {
	header('Location:index.php');
	exit;
}

$city = $obj->getcity();
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
<style>
	.modal a.close-modal {
		position: absolute;
		top: -6px;
		right: 0px;
		display: block;
		width: 20px;
		height: 30px;
	}
</style>

<form method="post" enctype="multipart/form-data">
	<div class="w-100 float-left px-2">
		<div class="col-lg-2 col-xl-2 col-md-3 col-6 p-1 float-left" style="width:40%; font-size:22px;">
			<b>City Cash Status</b><br />
		</div>

		<div class="w-100 float-left px-2">

			<div style="display:flex; align-items:flex-end; gap:16px; margin-top:8px; flex-wrap:wrap;">

				<div style="display:flex; flex-direction:column; min-width:180px; max-width:260px; flex:1;">
					<label for="city" style="font-weight:500; margin-bottom:4px;">City</label>
					<select name="city" id="city" onchange="cashc()"
						style="width:100%; background-color:#F0F0F0; height:38px;">
						<option value="0">Select City</option>
						<?php while ($val = mysqli_fetch_assoc($city)): ?>
							<option value="<?php echo intval($val['id']); ?>">
								<?php echo htmlspecialchars($val['city']); ?>
							</option>
						<?php endwhile; ?>
					</select>
				</div>

				<div style="display:flex; flex-direction:column; min-width:160px; max-width:220px; flex:1;">
					<label for="fromdate" style="font-weight:500; margin-bottom:4px;">Date</label>
					<input type="date" name="fromdate" id="fromdate" class="textbox fromdate"
						max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" onchange="cashc()"
						style="width:100%;" />
				</div>

			</div>
		</div>
	</div>
</form>

<div class="w-100 float-left" id="account_table"></div>

<script>
	function cashc() {
		var fromdate = $(".fromdate").val();
		var city = $("#city").val();

		if (!city || city === '0' || !fromdate) return; // need both city and date

		var action = "cashc";
		$.ajax({
			type: 'post',
			url: 'ajax_data.php',
			data: { city: city, fromdate: fromdate, action: action },
			success: function (response) {
				$("#account_table").html(response);
			}
		});
	}

	$(function () {
		cashc(); // auto-load on page ready if city is pre-selected
	});
</script>
</body>

</html>