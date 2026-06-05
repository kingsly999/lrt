<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
$idd = $obj->getacc();
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
}

?>
<div class="wraper">


    <form action="accounts.php">



        <div class="w-100  float-left  px-2">
            <b>Cash Status</b><br />
            <div class="w-100  float-left  px-2">
                <div class="w-25  float-left p-2">

                    <select name="admid" class="select2" style="width:100%;" required />
                    <option value="0">Select City</option>
                    <?php while ($val = mysqli_fetch_assoc($idd)) {


                        ?>
                        <option value="<?php echo $val['id']; ?>"><?php echo $val['city']; ?></option>
                    <?php } ?>
                    </select>
                </div>

                <div class="w-25 float-left p-2">

                    <button type="submit" style="float:left;">Search</button>
                </div>

            </div>
        </div>
    </form>
</div>