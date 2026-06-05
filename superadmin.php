<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
$admin = $obj->cityadmin();
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
}
if (isset($addadmin)) {
    $obj->addadmin();
}
if (isset($updateadmin)) {
    $obj->updateadmin();
}
if (isset($id)) {
    $select = $obj->select_admin($id);
    $selectuser = mysqli_fetch_assoc($select);

}
?>
<div class="wraper">
    <form method="post" enctype="multipart/form-data">
        <div class="w-100  float-left  px-2">
            <b>City List</b><br />
            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-1 float-left">
                Username<br />
                <input type="text" name="username" value="<?php echo $selectuser['username'] ?? ''; ?>" class="textbox"
                    required style="width: 100% !important;" />
                <input type="hidden" name="hidimg" value="<?php echo $selectuser['company_logo'] ?? ''; ?>" />
            </div>
            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-1 float-left">
                Password<br />
                <input type="password" name="password" value="<?php echo $selectuser['password'] ?? ''; ?>"
                    class="textbox" required style="width: 100% !important;" />
            </div>
            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-1 float-left">
                City<br />
                <input type="text" name="city" class="textbox" value="<?php echo $selectuser['city'] ?? ''; ?>" required
                    style="width: 100% !important;" />
            </div>
            <div class="col-lg-1 col-xl-1 col-md-2 col-3 p-1 float-left">
                Code<br />
                <input type="text" name="code" class="textbox" value="<?php echo $selectuser['code'] ?? ''; ?>" required
                    style="width: 100% !important;" />
            </div>
            <!--<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Company Name<br/>
<input type="text" name="companyname" value="<?php echo $selectuser['company_name'] ?? ''; ?>" class="textbox" required  style="width: 100% !important;" />
</div>-->
            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-1 float-left">
                Address<br />
                <input type="text" name="companyaddress" value="<?php echo $selectuser['company_address'] ?? ''; ?>"
                    class="textbox" required style="width: 100% !important;" />
            </div>
            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-1 float-left">
                Phone #<br />
                <input type="text" name="companyphone" value="<?php echo $selectuser['company_phone'] ?? ''; ?>"
                    class="textbox" required style="width: 100% !important;" />
            </div>
            <!--<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Logo<br/>
<input type="file" name="img1"  /> 
</div>-->
            <div class="col-lg-1 col-xl-1 col-md-4 col-6 p-1 float-right"><br>
                <?php if (isset($id)) { ?>
                    <input type="submit" name="updateadmin" value="Update" class="button" />
                <?php } else { ?>
                    <input type="submit" name="addadmin" value="Add" class="button" />
                <?php } ?>
            </div>
        </div>
    </form>
    <hr>
    <div id="lorryAddDetails" class="w-100 px-1 float-left">
        <table class="table table-striped">
            <tr>
                <th>Username</th>
                <th>City</th>
                <th>Code</th>
                <!--<th>Company Name</th>-->

                <th>Address</th>
                <th>Phone</th>
                <!--<th>logo</th>-->
                <th>Edit</th>
            </tr>
            <?php $count = mysqli_num_rows($admin);
            if (!$count) { ?>
                <tr>
                    <td align="center" colspan="5">No admin added !
                </tr>
            <?php } else {
                while ($val = mysqli_fetch_assoc($admin)) { ?>
                    <tr>
                        <td><?php echo $val['username']; ?></td>
                        <td><?php echo $val['city']; ?></td>
                        <td><?php echo $val['code']; ?></td>
                        <!--<td><?php echo $val['company_name']; ?></td>-->
                        <td width="25%"><?php echo $val['company_address']; ?></td>
                        <td width="12%"><?php echo $val['company_phone']; ?></td>
                        <!--<td><img src="images/Logo/<?php echo $val['company_logo']; ?>"/></td>-->
                        <td width="6%"><a href="superadmin.php?id=<?php echo $val['id']; ?>"><img src="images/edit.png"
                                    height=20 width=20></a></td>
                    </tr>
                <?php }
            } ?>
        </table>
    </div>

</div>

</body>

</html>