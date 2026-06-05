<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
}
$cid = $_GET['id'];
if (isset($submitcity)) {
    $obj->addcityrates();
}
$select = $obj->selectcity($cid);
$selectuser = mysqli_fetch_assoc($select);
$ssname = explode(",", $selectuser['ss_goods']);
$hrname = explode(",", $selectuser['hardware']);
$msname = explode(",", $selectuser['ms_goods']);
$lname = explode(",", $selectuser['leather']);
$swname = explode(",", $selectuser['sanitaryware']);
$pname = explode(",", $selectuser['plywoods']);
$pgname = explode(",", $selectuser['plastic_goods']);
$cname = explode(",", $selectuser['chemical']);
$apname = explode(",", $selectuser['auto_parts']);
$fgname = explode(",", $selectuser['fancy_goods']);
$sgname = explode(",", $selectuser['stationary_goods']);
$kkname = explode(",", $selectuser['kumkum']);
$egname = explode(",", $selectuser['electric_goods']);
$hgname = explode(",", $selectuser['hlm_goods']);
$alname = explode(",", $selectuser['aluminium']);
$ss = $obj->getConnection()->query("select * from category where category='SS Goods'");
$hr = $obj->getConnection()->query("select * from category where category='Hardware'");
$ms = $obj->getConnection()->query("select * from category where category='MS Goods'");
$l = $obj->getConnection()->query("select * from category where category='Leather'");
$sw = $obj->getConnection()->query("select * from category where category='Sanitary Ware'");
$p = $obj->getConnection()->query("select * from category where category='Plywood'");
$pg = $obj->getConnection()->query("select * from category where category='Plastic Goods'");
$c = $obj->getConnection()->query("select * from category where category='Chemical'");
$ap = $obj->getConnection()->query("select * from category where category='Auto Parts'");
$fg = $obj->getConnection()->query("select * from category where category='Fancy Goods'");
$sg = $obj->getConnection()->query("select * from category where category='Stationary Goods'");
$kk = $obj->getConnection()->query("select * from category where category='Kum Kum'");
$eg = $obj->getConnection()->query("select * from category where category='Electrical Goods'");
$hg = $obj->getConnection()->query("select * from category where category='HLM Goods'");
$al = $obj->getConnection()->query("select * from category where category='Aluminium'");
?>
<div class="wraper">
    <form method="post" enctype="multipart/form-data">
        <div class="w-100  float-left  px-2"><br>
            <b>City Name: </b><?php echo $selectuser['city']; ?><br>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>SS Goods </b><br>
                    <?php while ($ss1 = mysqli_fetch_assoc($ss)) { ?>
                        <input type="text" value="<?= $ss1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($ss); $i++) {
                        ?>
                        <input type="text" name="ssrate[]" class="textbox w-100"
                            value="<?php if (isset($ssname[$i]) && $ssname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($ssname[$i]) ? $ssname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>

                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Hardware </b><br>
                    <?php while ($hr1 = mysqli_fetch_assoc($hr)) { ?>
                        <input type="text" value="<?= $hr1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($hr); $i++) {
                        ?>
                        <input type="text" name="hrrate[]" class="textbox w-100"
                            value="<?php if (isset($hrname[$i]) && $hrname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($hrname[$i]) ? $hrname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>

                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>MS Goods </b><br>
                    <?php while ($ms1 = mysqli_fetch_assoc($ms)) { ?>
                        <input type="text" value="<?= $ms1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($ms); $i++) {
                        ?>
                        <input type="text" name="msrate[]" class="textbox w-100"
                            value="<?php if (isset($msname[$i]) && $msname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($msname[$i]) ? $msname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>

                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Leather </b><br>
                    <?php while ($l1 = mysqli_fetch_assoc($l)) { ?>
                        <input type="text" value="<?= $l1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($l); $i++) {
                        ?>
                        <input type="text" name="lrate[]" class="textbox w-100"
                            value="<?php if (isset($lname[$i]) && $lname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($lname[$i]) ? $lname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Sanitary Ware </b><br>
                    <?php while ($sw1 = mysqli_fetch_assoc($sw)) { ?>
                        <input type="text" value="<?= $sw1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($sw); $i++) {
                        ?>
                        <input type="text" name="swrate[]" class="textbox w-100"
                            value="<?php if (isset($swname[$i]) && $swname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($swname[$i]) ? $swname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>

                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Plywoods </b><br>
                    <?php while ($p1 = mysqli_fetch_assoc($p)) { ?>
                        <input type="text" value="<?= $p1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($p); $i++) {
                        ?>
                        <input type="text" name="prate[]" class="textbox w-100"
                            value="<?php if (isset($pname[$i]) && $pname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($pname[$i]) ? $pname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>

                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Plastic Goods </b><br>
                    <?php while ($pg1 = mysqli_fetch_assoc($pg)) { ?>
                        <input type="text" value="<?= $pg1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($pg); $i++) {
                        ?>
                        <input type="text" name="pgrate[]" class="textbox w-100"
                            value="<?php if (isset($pgname[$i]) && $pgname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($pgname[$i]) ? $pgname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>

                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Chemical </b><br>
                    <?php while ($c1 = mysqli_fetch_assoc($c)) { ?>
                        <input type="text" value="<?= $c1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($c); $i++) {
                        ?>
                        <input type="text" name="crate[]" class="textbox w-100"
                            value="<?php if (isset($cname[$i]) && $cname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($cname[$i]) ? $cname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Auto Parts </b><br>
                    <?php while ($ap1 = mysqli_fetch_assoc($ap)) { ?>
                        <input type="text" value="<?= $ap1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($ap); $i++) {
                        ?>
                        <input type="text" name="aprate[]" class="textbox w-100"
                            value="<?php if (isset($apname[$i]) && $apname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($apname[$i]) ? $apname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Fancy Goods </b><br>
                    <?php while ($fg1 = mysqli_fetch_assoc($fg)) { ?>
                        <input type="text" value="<?= $fg1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($fg); $i++) {
                        ?>
                        <input type="text" name="fgrate[]" class="textbox w-100"
                            value="<?php if (isset($fgname[$i]) && $fgname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($fgname[$i]) ? $fgname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Stationary Goods </b><br>
                    <?php while ($sg1 = mysqli_fetch_assoc($sg)) { ?>
                        <input type="text" value="<?= $sg1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($sg); $i++) {
                        ?>
                        <input type="text" name="sgrate[]" class="textbox w-100"
                            value="<?php if (isset($sgname[$i]) && $sgname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($sgname[$i]) ? $sgname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Kum Kum </b><br>
                    <?php while ($kk1 = mysqli_fetch_assoc($kk)) { ?>
                        <input type="text" value="<?= $kk1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($kk); $i++) {
                        ?>
                        <input type="text" name="kkrate[]" class="textbox w-100"
                            value="<?php if (isset($kkname[$i]) && $kkname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($kkname[$i]) ? $kkname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>Electrical Goods </b><br>
                    <?php while ($eg1 = mysqli_fetch_assoc($eg)) { ?>
                        <input type="text" value="<?= $eg1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($eg); $i++) {
                        ?>
                        <input type="text" name="egrate[]" class="textbox w-100"
                            value="<?php if (isset($egname[$i]) && $egname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($egname[$i]) ? $egname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b>HLM Goods </b><br>
                    <?php while ($hg1 = mysqli_fetch_assoc($hg)) { ?>
                        <input type="text" value="<?= $hg1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($hg); $i++) {
                        ?>
                        <input type="text" name="hgrate[]" class="textbox w-100"
                            value="<?php if (isset($hgname[$i]) && $hgname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($hgname[$i]) ? $hgname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
                <div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
                    <b> Aluminium </b><br>
                    <?php while ($al1 = mysqli_fetch_assoc($al)) { ?>
                        <input type="text" value="<?= $al1['goods_description'] ?>" class="textbox"
                            style="width: 100% !important;" readonly />
                    <?php } ?>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left"><br>
                    <?php for ($i = 0; $i < mysqli_num_rows($al); $i++) {
                        ?>
                        <input type="text" name="alrate[]" class="textbox w-100"
                            value="<?php if (isset($alname[$i]) && $alname[$i] == '') {
                                echo 0;
                            } else {
                                echo isset($alname[$i]) ? $alname[$i] : 0;
                            } ?>"
                            required><br /> <?php
                    } ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left" style="text-align:center;"><br>
                <input type="submit" name="submitcity" value="Submit City Rates" class="button" />
            </div>
        </div>
</div>
</form>
</div>