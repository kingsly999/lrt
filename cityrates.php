<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
if (!isset($_SESSION['admin'])) {
	header('Location:index.php');
}
if (isset($submitcity)) {
	$obj->addcity();
}
if (isset($updatecity)) {
	$obj->updatecity();
}
if (isset($id)) {
	$select = $obj->selectcity($id);
	$selectuser = mysqli_fetch_assoc($select);
	$name = explode(",", $selectuser['rates']);
}
if (isset($del)) {
	$delete = $obj->deletecity($del);
}
?>
<div class="wraper">
	<form method="post" enctype="multipart/form-data">
		<div class="w-100  float-left  px-2">
			<b>City List</b><br />
			<div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
				City &nbsp; <input type="text" name="city" class="textbox"
					value="<?php echo isset($selectuser['city']) ? $selectuser['city'] : ''; ?>" required
					style="width: 80% !important;">
			</div>
			<div class="col-lg-1 col-xl-1 col-md-4 col-6 p-3 float-left">
				<?php if (isset($id)) { ?>
					<input type="submit" name="updatecity" value="Update" class="button" />
				<?php } else { ?>
					<input type="submit" name="submitcity" value="Add" class="button" />
				<?php } ?>
			</div>
		</div>
	</form>
	<hr>

	<table class="table-striped" width="75%" align=center>
		<thead>
			<tr>
				<th>City Name</th>
				<th>Rates for Each Goods</th>
				<th align="center">Action</th>
			</tr>
		</thead>
		<?php
		$res = $obj->getConnection()->query("select * from city_details");

		while ($row = mysqli_fetch_array($res)) {
			?>
			<tr>
				<td><?php echo $row['city']; ?></td>
				<td><a href="edit_rates.php?id=<?= $row['id'] ?>" style="color:#000">View & Update Rates</a></td>
				<td width="10%"><a href="cityrates.php?id=<?= $row['id'] ?>"><img src="images/edit.png" width="20%"></a> <a
						href="cityrates.php?del=<?= $row['id'] ?>"><img src="images/delete.png"></a></td>
			</tr>
		<?php } ?>
	</table>
</div>
</body>

</html>