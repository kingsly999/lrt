<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
if (!isset($_SESSION['admin'])) {
	header('Location:index.php');
}
if (isset($submitlno)) {
	$obj->addlno();
}
if (isset($updatelno)) {
	$obj->updatelno();
}
if (isset($lno)) {
	$select = $obj->select_lno($lno);
	$selectlno = mysqli_fetch_assoc($select);
}
if (isset($del)) {
	$delete = $obj->delete_lno($del);
}
if (isset($submitname)) {
	$obj->addname();
}
if (isset($updatename)) {
	$obj->updatename();
}
if (isset($nam)) {
	$select1 = $obj->select_name($nam);
	$selectname = mysqli_fetch_assoc($select1);
}
if (isset($ndel)) {
	$delete1 = $obj->delete_name($ndel);
}
if (isset($submitphone)) {
	$obj->addphn();
}
if (isset($updatephone)) {
	$obj->updatephn();
}
if (isset($phn)) {
	$select2 = $obj->select_phn($phn);
	$phone = mysqli_fetch_assoc($select2);
}
if (isset($pdel)) {
	$delete2 = $obj->delete_phn($pdel);
}
?>
<div class="wraper">
	<div class="col-sm-12 col-xl-12 col-lg-12 col-md-12">
		<div class="col-sm-2 col-xl-4 col-lg-4 col-md-2 float-left">
			<form method="post" enctype="multipart/form-data">
				<div class="w-100  float-left  px-2">
					<br />
					<div class="col-lg-6 col-xl-6 col-md-6 col-8 p-1 float-left">
						Lorry Number<br />
						<input type="text" name="lorryno"
							value="<?php echo isset($selectlno['details']) ? $selectlno['details'] : ''; ?>"
							class="textbox" required style="width: 100% !important;" />
					</div>
					<div class="col-lg-6 col-xl-6 col-md-6 col-8 p-1 float-left"><br>
						<?php if (isset($lno)) { ?>
							<input type="submit" name="updatelno" value="Update" class="button" />
						<?php } else { ?>
							<input type="submit" name="submitlno" value="Add" class="button" />
						<?php } ?>
					</div>
				</div>
			</form>
			<hr>

			<table class="table table-striped">
				<thead>
					<tr>
						<th>Lorry Number</th>
						<th align="center">Action</th>
					</tr>
				</thead>
				<?php
				$res = $obj->getConnection()->query("select * from travel where type='1' ");

				while ($row = mysqli_fetch_array($res)) {
					?>
					<tr>
						<td width="50%"><?php echo $row['details']; ?></td>
						<td width="12%"><a href="travel.php?lno=<?= $row['id'] ?>"><img src="images/edit.png" width="30%"></a>
							<a href="travel.php?del=<?= $row['id'] ?>"><img src="images/delete.png"></a></td>
					</tr>
				<?php } ?>
			</table>
		</div>
	</div>
	<div class="col-sm-2 col-xl-4 col-lg-4 col-md-2 float-left">
		<form method="post" enctype="multipart/form-data">
			<div class="w-100  float-left  px-2">
				<br />
				<div class="col-lg-6 col-xl-6 col-md-6 col-8 p-1 float-left">
					Driver Name<br />
					<input type="text" name="name"
						value="<?php echo isset($selectname['details']) ? $selectname['details'] : ''; ?>"
						class="textbox" required style="width: 100% !important;" />
				</div>
				<div class="col-lg-1 col-xl-1 col-md-4 col-6 p-1 float-left"><br>
					<?php if (isset($nam)) { ?>
						<input type="submit" name="updatename" value="Update" class="button" />
					<?php } else { ?>
						<input type="submit" name="submitname" value="Add" class="button" />
					<?php } ?>
				</div>
			</div>
		</form>
		<hr>

		<table class="table table-striped">
			<thead>
				<tr>
					<th>Driver Name</th>
					<th align="center">Action</th>
				</tr>
			</thead>
			<?php
			$res1 = $obj->getConnection()->query("select * from travel where type='2'");

			while ($row1 = mysqli_fetch_array($res1)) {
				?>
				<tr>
					<td width="50%"><?php echo $row1['details']; ?></td>
					<td width="10%"><a href="travel.php?nam=<?= $row1['id'] ?>"><img src="images/edit.png" width="30%"></a> <a
							href="travel.php?ndel=<?= $row1['id'] ?>"><img src="images/delete.png"></a></td>
				</tr>
			<?php } ?>
		</table>
	</div>
</div>
<div class="col-sm-2 col-xl-4 col-lg-4 col-md-2 float-left">
	<form method="post" enctype="multipart/form-data">
		<div class="w-100  float-left  px-2">
			<br />
			<div class="col-lg-6 col-xl-6 col-md-6 col-8 p-1 float-left">
				Driver Phone Number<br />
				<input type="text" name="phoneno"
					value="<?php echo isset($phone['details']) ? $phone['details'] : ''; ?>" class="textbox" required
					style="width: 100% !important;" />
			</div>
			<div class="col-lg-1 col-xl-1 col-md-4 col-6 p-1 float-left"><br>
				<?php if (isset($phn)) { ?>
					<input type="submit" name="updatephone" value="Update" class="button" />
				<?php } else { ?>
					<input type="submit" name="submitphone" value="Add" class="button" />
				<?php } ?>
			</div>
		</div>
	</form>
	<hr>

	<table class="table table-striped">
		<thead>
			<tr>
				<th>Driver Phone Number</th>
				<th align="center">Action</th>
			</tr>
		</thead>
		<?php
		$res2 = $obj->getConnection()->query("select * from travel where type='3'");

		while ($row2 = mysqli_fetch_array($res2)) {
			?>
			<tr>
				<td width="50%"><?php echo $row2['details']; ?></td>
				<td width="10%"><a href="travel.php?phn=<?= $row2['id'] ?>"><img src="images/edit.png" width="30%"></a> <a
						href="travel.php?pdel=<?= $row2['id'] ?>"><img src="images/delete.png"></a></td>
			</tr>
		<?php } ?>
	</table>
</div>
</div>
</div>
</body>

</html>