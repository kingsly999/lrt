<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
if (!isset($_SESSION['admin'])) {
	header('Location:index.php');
}
if (isset($submitcity)) {
	$obj->addcitydetails();
}
if (isset($updatecity)) {
	$obj->updatecitydetails();
}
if (isset($id)) {
	$select = $obj->select_city($id);
	$selectuser = mysqli_fetch_assoc($select);
}
if (isset($del)) {
	$delete = $obj->delete_city($del);
}
?>
<style>
	.select2-container-multi .select2-choices .select2-search-choice {
		line-height: 23px;
	}

	.select2-container-multi .select2-choices {
		width: 100%;
	}
</style>
<div class="wraper">
	<form method="post" enctype="multipart/form-data">
		<div class="w-100  float-left  px-2">
			<b>City Mapping</b><br />
			<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-1 float-left">
				Main City<br />
				<select name="maincity" class="select2" required style="width: 100% !important;">
					<option value="">Select City</option>
					<?php $ro = $obj->getConnection()->query("select * from city_details where city in ('Tirunelveli','Nagercoil','Tuticorin')");
					while ($rs = mysqli_fetch_array($ro)) {
						?>
						<option value="<?php echo $rs['id']; ?>" <?php echo (isset($selectuser['main_city']) && $selectuser['main_city'] == $rs['id']) ? "selected" : ""; ?>><?php echo ucfirst($rs['city']); ?>
						</option><?php } ?>

				</select>
			</div>
			<div class="col-lg-9 col-xl-9 col-md-9 col-6 p-1 float-left">
				Sub Cities<br />
				<select name="subcity[]" id="subcity" class="select2" placeholder="Select Sub Cities" required
					style="width: 95% !important;" multiple="multiple">
					<option value="">Select City</option>
					<?php $roo = $obj->getConnection()->query("select * from city_details where city not in ('Tirunelveli','Nagercoil','Tuticorin')");
					while ($ros = mysqli_fetch_array($roo)) {
						$subc = explode(",", $selectuser['sub_city'] ?? '');
						if (in_array($ros["id"], $subc)) {
							$sel = "selected";
						} else {
							$sel = "";
						}
						?>
						<option value="<?php echo $ros['id']; ?>" <?php echo $sel; ?>><?php echo ucfirst($ros['city']); ?>
						</option><?php } ?>
				</select>
			</div>
			<div class="col-lg-1 col-xl-1 col-md-2 col-6 p-1 float-left"><br>
				<?php if (isset($id)) { ?>
					<input type="submit" name="updatecity" value="Update" class="button" />
				<?php } else { ?>
					<input type="submit" name="submitcity" value="Add" class="button" />
				<?php } ?>
			</div>
		</div>
	</form>
	<hr>

	<table class="table table-striped">
		<thead>
			<tr>
				<th>Main City</th>
				<th>Sub Cities</th>
				<th align="center">Action</th>
			</tr>
		</thead>
		<?php
		$res = $obj->getConnection()->query("SELECT c.*,mc.city as maincity,sc.city as subcity FROM city c left join city_details mc on c.main_city=mc.id left join city_details sc on c.sub_city=sc.id");
		while ($row = mysqli_fetch_array($res)) {
			?>
			<tr>
				<td><b><?php echo $row['maincity']; ?></b></td>
				<td><?php $subc = $row['sub_city'];
				$re = $obj->getConnection()->query("SELECT * from city_details where id in ($subc)");
				$n = mysqli_num_rows($re);
				$i = 1;
				while ($roe = mysqli_fetch_array($re)) {
					echo $roe['city'];
					if ($i < $n) {
						echo ', ';
					}
					$i++;
				} ?>
				</td>
				<td width="10%"><a href="city_details.php?id=<?= $row['id'] ?>"><img src="images/edit.png" width="20%"></a> <a
						href="city_details.php?del=<?= $row['id'] ?>"><img src="images/delete.png"></a></td>
			</tr>
		<?php } ?>
	</table>
</div>

</body>

</html>