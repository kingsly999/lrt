<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
if (!isset($_SESSION['admin'])) {
	header('Location:index.php');
}
if (isset($submitcat)) {
	$obj->addcatdetails();
}
if (isset($updatecat)) {
	$obj->updatecatdetails();
}
if (isset($id)) {
	$select = $obj->select_cat($id);
	$selectuser = mysqli_fetch_assoc($select);
}
if (isset($del)) {
	$obj->delete_cat($del);
}
?>
<div class="wraper">
	<form method="post" enctype="multipart/form-data">
		<div class="w-100  float-left  px-2">
			<b>Category List</b><br />
			<div class="col-lg-3 col-xl-3 col-md-5 col-5 p-1 float-left">
				Category<br />
				<select name="category" class="select2" required style="width: 100% !important;">
					<option value="">Select Category</option>
					<option value="SS Goods" <?php if (isset($selectuser['category']) && $selectuser['category'] == "SS Goods") {
						echo "selected";
					} ?>>SS Goods</option>
					<option value="Hardware" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Hardware") {
						echo "selected";
					} ?>>Hardware</option>
					<option value="MS Goods" <?php if (isset($selectuser['category']) && $selectuser['category'] == "MS Goods") {
						echo "selected";
					} ?>>MS Goods</option>
					<option value="Leather" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Leather") {
						echo "selected";
					} ?>>Leather</option>
					<option value="Sanitary Ware" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Sanitary Ware") {
						echo "selected";
					} ?>>Sanitary Ware</option>
					<option value="Plywood" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Plywood") {
						echo "selected";
					} ?>>Plywood</option>
					<option value="Plastic Goods" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Plastic Goods") {
						echo "selected";
					} ?>>Plastic Goods</option>
					<option value="Chemical" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Chemical") {
						echo "selected";
					} ?>>Chemical</option>
					<option value="Auto Parts" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Auto Parts") {
						echo "selected";
					} ?>>Auto Parts</option>
					<option value="Fancy Goods" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Fancy Goods") {
						echo "selected";
					} ?>>Fancy Goods</option>
					<option value="Stationary Goods" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Stationary Goods") {
						echo "selected";
					} ?>>Stationary Goods</option>
					<option value="Kum Kum" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Kum Kum") {
						echo "selected";
					} ?>>Kum Kum</option>
					<option value="Electrical Goods" <?php if (isset($selectuser['category']) && $selectuser['category'] == "Electrical Goods") {
						echo "selected";
					} ?>>Electrical Goods</option>
					<option value="HLM Goods" <?php if (isset($selectuser['category']) && $selectuser['category'] == "HLM Goods") {
						echo "selected";
					} ?>>HLM Goods</option>
					<option value="Aluminium" <?php if (isset($selectuser['category']) && $selectuser['category'] == 'Aluminium') {
						echo "selected";
					} ?>>Aluminium</option>
					<option value="Others" <?php if (isset($selectuser['category']) && $selectuser['category'] == 'Others') {
						echo "selected";
					} ?>>Others</option>
				</select>
			</div>
			<div class="col-lg-4 col-xl-4 col-md-6 col-6 p-1 float-left">
				Goods Description<br />
				<input type="text" name="cate"
					value="<?php echo isset($selectuser['goods_description']) ? $selectuser['goods_description'] : ''; ?>"
					class="textbox" required style="width: 100% !important;" />
			</div>

			<div class="col-lg-1 col-xl-1 col-md-4 col-6 p-2 float-left"><br>
				<?php if (isset($id)) { ?>
					<input type="submit" name="updatecat" value="Update" class="button" />
				<?php } else { ?>
					<input type="submit" name="submitcat" value="Add" class="button" />
				<?php } ?>
			</div>
	</form>
</div>
<hr>
<div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-right">
	View by Category &nbsp;
	<select name="categor" id="categor" onchange="cat()" class="select2"
		style="width: 40% !important; text-align:left;">
		<option value="">Select category</option>
		<option selected="selected" value="SS Goods">SS Goods</option>
		<option value="Hardware">Hardware</option>
		<option value="MS Goods">MS Goods</option>
		<option value="Leather">Leather</option>
		<option value="Sanitary Ware">Sanitary Ware</option>
		<option value="Plywood">Plywood</option>
		<option value="Plastic Goods">Plastic Goods</option>
		<option value="Chemical">Chemical</option>
		<option value="Auto Parts">Auto Parts</option>
		<option value="Fancy Goods">Fancy Goods</option>
		<option value="Stationary Goods">Stationary Goods</option>
		<option value="Kum Kum">Kum Kum</option>
		<option value="Electrical Goods">Electrical Goods</option>
		<option value="HLM Goods">HLM Goods</option>
		<option value="Aluminium">Aluminium</option>
	</select>
</div>
<div id="show">
	<table class="table table-striped">
		<thead>
			<tr>
				<th>Category</th>
				<th>Goods Type</th>
				<th align="center">Action</th>
			</tr>
		</thead>
		<?php
		$res = $obj->getConnection()->query("SELECT * FROM category WHERE category='SS Goods'");
		while ($row = mysqli_fetch_array($res)) {
			?>
			<tr>
				<td><?php echo $row['category']; ?></td>
				<td><?php echo $row['goods_description']; ?></td>
				<td width="10%"><a href="category.php?id=<?= $row['id'] ?>"><img src="images/edit.png" width="20%"></a> <a
						href="category.php?del=<?= $row['id'] ?>" onclick="return confirm('Are you sure to delete !');"><img
							src="images/delete.png"></a></td>
			</tr>
		<?php } ?>
	</table>
</div>
<div class="w-100 float-left" id="cat_table"></div>
</div>
<script>

	function cat() {
		var category = $("#categor").val();
		if (!category) return; // skip if "Select category" chosen
		var action = "cat";
		$.ajax({
			type: 'post',
			url: 'ajax_data.php',
			data: { category: category, action: action },
			success: function (response) {
				$("#show").hide();
				$("#cat_table").html(response);
			}
		});
	}

	$(function () {
		cat(); // auto-load the pre-selected category (SS Goods) on page ready
	});

</script>
</body>

</html>