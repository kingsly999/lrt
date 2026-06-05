<?php
// edit-stock.php - converted to use mysqli and $conn = $obj->getConnection()
// Preserves original behavior but replaces deprecated mysql_* with mysqli_*
// and adds defensive checks to avoid undefined variable notices.

extract($_REQUEST);
require_once "header.php";
$obj = new user();

// Ensure session admin
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// Get DB connection from user object (you stated: $conn = $obj->getConnection();)
$conn = $obj->getConnection();

// Normalize $code and $lrno inputs
if (empty($code)) {
    $code = isset($_SESSION['admincode']) ? $_SESSION['admincode'] : '';
}
if (!empty($searchlrno)) {
    $lrno = $searchlrno;
}
// At this point $lrno may still be empty if not provided. We'll handle that later.

// Fetch consignor/consignee lists (your updated methods should return mysqli_result or array)
$user = $obj->getconsignordetails();
$users = $obj->getconsigneedetails();

// Fetch stock details by LR no (defensive)
$getstock = null;
$stock = null;
if (!empty($lrno) && !empty($code)) {
    $getstock = $obj->getstockdetailsbylrno($lrno, $code);
    if ($getstock && (is_object($getstock) || is_resource($getstock))) {
        // mysqli_result or resource-like
        $stock = mysqli_fetch_assoc($getstock);
    } elseif (is_array($getstock)) {
        // If your method returns an associative array directly
        $stock = $getstock;
    }
}

// If stock not found, create an empty structure to avoid notices
if (empty($stock) || !is_array($stock)) {
    $stock = [
        'rate' => '',
        'desc_no_of_items' => '',
        'desc_names' => '',
        'created_on' => '',
        'delivery_type' => '',
        'pay_type' => '',
        'billing_for' => '',
        'stock_num' => '',
        'consignor_id' => '',
        'consignee_id' => '',
        'private_mark' => '',
        'eway_bill' => '',
        'weight' => '',
        'additional_charges' => '',
        'total' => '',
    ];
}

// Explode fields (handle empty safely)
$rate = $stock['rate'] !== '' ? explode("~~~~", $stock['rate']) : [];
$item = $stock['desc_no_of_items'] !== '' ? explode("~~~~", $stock['desc_no_of_items']) : [];
$name = $stock['desc_names'] !== '' ? explode("~~~~", $stock['desc_names']) : [];

$stockdate = !empty($stock['created_on']) ? date("d/m/Y", strtotime($stock['created_on'])) : date("d/m/Y");

// Update stock if form submitted
if (isset($updatestock)) {
    $obj->updatestock($lrno, $code);
    header("Location: assign-stock.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Edit Stock</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.min.css">
    <style>
        .select2-container {
            margin-bottom: 10px;
        }

        .textbox {
            width: 100%;
            padding: 5px;
            margin-bottom: 5px;
        }

        .button {
            padding: 5px 10px;
        }
    </style>
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
</head>

<body>
    <script>
        function AddTextBox() {
            var div = document.createElement('DIV');
            div.innerHTML = GetDynamicTextBox("");
            document.getElementById("AddContainer").appendChild(div);
        }
        function GetDynamicTextBox(value) {
            return '<div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"># of Items<br/><input type="text" name="itemno[]" class="textbox w-50 itemno"  required /></div><div class="col-lg-7 col-xl-7 col-md-6 col-12 px-2 float-left ">Description of Goods<br/><input type="text" name="itemdesc[]" class="textbox w-100 itemname"  required /></div><div class="col-lg-3 col-xl-3 col-md-6 col-12 px-2 float-left"><br/><input type="button" name="ewayno" class="button" Value="-" onclick="RemoveTextBox(this)"/></div>';
        }
        function RemoveTextBox(div) {
            // remove the parent wrapper of the button (two levels up in original markup)
            var node = div.parentNode.parentNode;
            if (node && node.parentNode) node.parentNode.removeChild(node);
        }
        $(function () {
            $("#datepicker").datepicker({
                dateFormat: 'dd-mm-yy'
            });
        });
    </script>

    <div class="wraper">
        <form method="post" name="myForm">

            <div class="w-100 float-left px-5">
                <div class="w-100 float-left">
                    <div class="col-lg-3 col-xl-3 col-md-3 col-12 p-2 float-left">
                        Date <br />
                        <input type="text" name="date" class="textbox fromdate" id="datepicker"
                            value="<?php echo htmlspecialchars($stockdate); ?>" required />
                    </div>

                    <input type="hidden" name="stocknum"
                        value="<?php echo isset($stocknum) ? htmlspecialchars($stocknum) : ''; ?>" />

                    <div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
                        Delivery Type <br />
                        <input type="radio" name="deliverytype" value="1" <?php echo ($stock['delivery_type'] == 1) ? "checked" : ""; ?> />&nbsp;Office Delivery &nbsp;
                        <input type="radio" name="deliverytype" value="2" <?php echo ($stock['delivery_type'] == 2) ? "checked" : ""; ?> />&nbsp;Door Delivery <br />
                    </div>

                    <div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
                        Payment Type <br />
                        <input type="radio" name="paytype" value="1" <?php echo ($stock['pay_type'] == 1) ? "checked" : ""; ?> onclick="showdiv(this.value)" />&nbsp;To Pay &nbsp;
                        <input type="radio" name="paytype" value="2" <?php echo ($stock['pay_type'] == 2) ? "checked" : ""; ?> onclick="showdiv(this.value)" />&nbsp;Paid &nbsp;
                        <input type="radio" name="paytype" value="3" <?php echo ($stock['pay_type'] == 3) ? "checked" : ""; ?> onclick="showdiv(this.value)" />&nbsp;Account</br>

                        <?php if ($stock["pay_type"] == 3) { ?>
                            <div class="col-lg-12 col-xl-12 col-md-12 col-6 p-0" id="billlingfor">
                                Billing For<br />
                                <input type="radio" name="billing_for" value="consignor" <?php echo ($stock['billing_for'] == 1) ? "checked" : ""; ?> required>&nbsp;Consignor &nbsp;
                                <input type="radio" name="billing_for" value="consignee" <?php echo ($stock['billing_for'] == 2) ? "checked" : ""; ?> required>&nbsp;Consignee
                            </div>
                        <?php } ?>
                    </div>

                    <div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
                        LR. No. <br />
                        <span style="color:red;"><b><?php echo htmlspecialchars($code); ?>
                                <?php echo htmlspecialchars($stock['stock_num']); ?></b></span>
                    </div>
                </div>

                <!-- Consignor block -->
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left" style="border-top: 1px dashed #ccc;">
                    <div class="col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
                        <label>Consignor</label><br>
                        <select name="consignor_user" id="consignoruser" onchange="categoryfunction(this)"
                            class="select2" style="width:80%;" readonly>
                            <option value="0">Select Consignor</option>
                            <?php
                            if ($user) {
                                // If $user is mysqli_result
                                if (is_object($user) || is_resource($user)) {
                                    mysqli_data_seek($user, 0);
                                    while ($val = mysqli_fetch_assoc($user)) {
                                        $selected = ($stock['consignor_id'] == $val['id']) ? "selected" : "";
                                        echo '<option value="' . htmlspecialchars($val['id']) . '" ' . $selected . '>' . htmlspecialchars(ucfirst($val['client_name'])) . '</option>';
                                    }
                                } elseif (is_array($user)) {
                                    // if method returned array of rows
                                    foreach ($user as $val) {
                                        $selected = ($stock['consignor_id'] == $val['id']) ? "selected" : "";
                                        echo '<option value="' . htmlspecialchars($val['id']) . '" ' . $selected . '>' . htmlspecialchars(ucfirst($val['client_name'])) . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="consignor_user_details col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left"></div>
                </div>

                <!-- Consignee block -->
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left" style="border-top: 1px dashed #ccc;">
                    <div class="col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
                        <label>Consignee</label><br>
                        <select name="consignee_user" id="consigneeuser" onchange="categoryfunction(this)"
                            class="select2" style="width:80%;">
                            <option value="0">Select Consignee</option>
                            <?php
                            if ($users) {
                                if (is_object($users) || is_resource($users)) {
                                    mysqli_data_seek($users, 0);
                                    while ($val = mysqli_fetch_assoc($users)) {
                                        $selected = ($stock['consignee_id'] == $val['id']) ? "selected" : "";
                                        echo '<option value="' . htmlspecialchars($val['id']) . '" ' . $selected . '>' . htmlspecialchars(ucfirst($val['client_name'])) . '</option>';
                                    }
                                } elseif (is_array($users)) {
                                    foreach ($users as $val) {
                                        $selected = ($stock['consignee_id'] == $val['id']) ? "selected" : "";
                                        echo '<option value="' . htmlspecialchars($val['id']) . '" ' . $selected . '>' . htmlspecialchars(ucfirst($val['client_name'])) . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="consignee_user_details col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left"></div>
                </div>

                <!-- Stock details -->
                <div class="col-lg-8 col-xl-8 col-md-6 col-12 p-2 float-left" id="AddContainer"
                    style="border-top: 1px dashed #ccc;">
                    Stock Details<br />
                    <div class="col-lg-6 col-xl-6 col-md-6 col-12 px-2 float-left">
                        Description of Goods<br />
                        <?php for ($i = 0; $i < count($name); $i++) { ?>
                            <select name="itemdesc[]" class="itemdesc_<?php echo $i; ?> categoryclass"
                                style="width:80%; margin-bottom:10px;" onchange="categorychange(this, '<?php echo $i; ?>')"
                                required>
                                <option value="">Select Category</option>
                                <?php
                                // Load categories for consignee (matching original logic). Use $conn for queries.
                                $consignee_id_for_query = intval($stock['consignee_id']);
                                if ($consignee_id_for_query) {
                                    $row1q = "SELECT * FROM client_details WHERE id = " . $consignee_id_for_query . " LIMIT 1";
                                    $row1 = mysqli_query($conn, $row1q);
                                    if ($row1) {
                                        $rs = mysqli_fetch_assoc($row1);
                                        $ca = isset($rs['category']) ? $rs['category'] : '';
                                        if ($ca !== '') {
                                            // Fetch categories
                                            $res_q = "SELECT * FROM category WHERE category = '" . mysqli_real_escape_string($conn, $ca) . "'";
                                            $res = mysqli_query($conn, $res_q);
                                            if ($res) {
                                                while ($rowCat = mysqli_fetch_assoc($res)) {
                                                    $optVal = htmlspecialchars($rowCat['id']);
                                                    $optText = htmlspecialchars(ucfirst($rowCat['goods_description']));
                                                    $sel = ($name[$i] == $rowCat['id']) ? 'selected' : '';
                                                    echo "<option value=\"{$optVal}\" {$sel}>{$optText}</option>";
                                                }
                                            }
                                        }
                                    }
                                }
                                ?>
                            </select>
                        <?php } ?>
                    </div>

                    <div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left">
                        # of Items<br />
                        <?php
                        for ($i = 0; $i < count($item); $i++) {
                            $valItem = htmlspecialchars($item[$i]);
                            echo '<input type="text" name="itemno[]" class="textbox w-50 itemnoclass" id="itemnoclass_' . $i . '" style="margin-bottom:10px;" onkeyup="calc()" value="' . $valItem . '" required><br/>';
                        }
                        ?>
                    </div>

                    <div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left">
                        Rate<br />
                        <?php
                        for ($i = 0; $i < count($rate); $i++) {
                            $valRate = htmlspecialchars($rate[$i]);
                            echo '<input type="text" name="rate[]" id="rateclass_' . $i . '" class="textbox w-100 rateclass" style="margin-bottom:10px;" onkeyup="calc()" value="' . $valRate . '" required><br/>';
                        }
                        ?>
                    </div>
                </div>

                <div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left"
                    style="border-top:1px dashed #ccc; border-bottom:1px dashed #333;">
                    <div class="col-lg-12 col-xl-12 col-md-12 col-12 p-0 float-left">
                        Remarks<br />
                        <input type="text" name="private" class="textbox"
                            value="<?php echo htmlspecialchars($stock['private_mark']); ?>" />
                    </div>

                    <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-0 float-left">
                        E-Way Bill<br />
                        <input type="text" name="ewayno" value="<?php echo htmlspecialchars($stock['eway_bill']); ?>"
                            class="textbox w-100" />
                    </div>

                    <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-0 float-right">
                        Approx Weight <br />
                        <input type="text" name="weight" value="<?php echo htmlspecialchars($stock['weight']); ?>"
                            class="textbox w-100" oninput="this.value = this.value.replace(/[^0-9.]/g, '');" />
                    </div>
                </div>

                <div class="col-lg-4 col-xl-4 col-md-6 col6 p-2 float-right">
                    <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">Additional Charges</div>
                    <div class="col-lg-4 col-xl-4 col-md-4 col-4 p-0 float-right"><input type="text" name="additional"
                            value="<?php echo htmlspecialchars($stock['additional_charges']); ?>" onkeyup="calc()"
                            class="textbox w-100" /></div><br><br>
                    <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left"><b>Total Amount</b></div>
                    <div class="col-lg-4 col-xl-4 col-md-4 col-4 p-0 float-right"><input type="text" name="total"
                            id="total" value="<?php echo htmlspecialchars($stock['total']); ?>" class="textbox w-100"
                            readonly /></div>
                </div>

                <div class="w-100 float-left">
                    <div class="col-lg-3 col-xl-3 col-md-6 col-12 text-center py-4 mx-auto">
                        <input type="submit" name="updatestock" value="Update Stock" class="button" />
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // prepare JS arrays from PHP
        var categories = [];
        <?php for ($i = 0; $i < count($name); $i++) { ?>
            categories.push('<?php echo addslashes($name[$i]); ?>');
        <?php } ?>

        var cityrate = '';

        function categoryfunction(elm) {
            // Always populate the .categoryclass selects — never the consignor/consignee selects.
            // When called from document.ready for a specific category select, update only that one.
            // When called from consignor/consignee onchange, update ALL category selects.
            var consignoruser = $("#consignoruser").val();
            var consigneeuser = $("#consigneeuser").val();

            var $targets = $(elm).hasClass('categoryclass')
                ? $(elm)                   // called for a specific category select
                : $(".categoryclass");     // called from consignor/consignee change — update all

            if (!consignoruser && !consigneeuser) return;

            $.ajax({
                type: "post",
                url: "ajax_user.php",
                data: {
                    id: consigneeuser || consignoruser,
                    consignoruser: consignoruser,
                    consigneeuser: consigneeuser,
                    action: "catsearch"
                },
                success: function (data) {
                    var arrayval = data.split(",");
                    $targets.each(function () {
                        var $select = $(this);
                        // Remember what was previously selected (from data attribute set in document.ready)
                        var savedVal = $select.data('savedCategoryId');
                        $select.empty().append('<option value="">Select Category</option>');
                        for (var i = 0; i < arrayval.length; i++) {
                            var chunks = arrayval[i].split("~~~");
                            if (chunks.length >= 2) {
                                var id = chunks[0].replace(/["[\]\s]/g, '').match(/\d+/);
                                var name = chunks[1].replace(/["[\]]/g, '').trim();
                                if (id) {
                                    $select.append('<option value="' + id[0] + '">' + name + '</option>');
                                }
                            }
                        }
                        // Restore saved selection: try by value (numeric ID) first
                        if (savedVal) {
                            $select.val(savedVal);
                            // Fallback: if numeric ID didn't match, try matching option text
                            // (handles old data where category name was stored instead of ID)
                            if (!$select.val()) {
                                $select.find('option').each(function () {
                                    if ($(this).text().trim() === savedVal) {
                                        $select.val($(this).val());
                                        return false; // break
                                    }
                                });
                            }
                        }
                        // Notify Select2 (if active on this element) that options have changed
                        if (typeof $.fn.select2 !== 'undefined' && $select.hasClass('select2-hidden-accessible')) {
                            $select.trigger('change.select2');
                        }
                    });
                }
            });
        }

        function calc() {
            var totalrate = 0;
            $(".rateclass").each(function () {
                var idAttr = $(this).attr("id") || "";
                var parts = idAttr.split("_");
                var idx = parts.length > 1 ? parts[1] : null;
                var itemno = idx !== null ? parseFloat($("#itemnoclass_" + idx).val() || 0) : 0;
                var rate = parseFloat($(this).val() || 0);
                var total = itemno * rate;
                if (!isNaN(total)) totalrate += total;
            });
            var additional = parseFloat($("input[name='additional']").val() || 0);
            if (!isNaN(additional)) totalrate += additional;
            $("#total").val(totalrate);
        }

        function categorychange(html, index) {
            var selectid = $(html).val();
            var consignoruser = $("#consignoruser").val();
            $.ajax({
                type: "post",
                url: "ajax_user.php",
                data: { id: selectid, consignoruser: consignoruser, action: "ratesearch" },
                success: function (data) {
                    // data is expected like: "id~rate,id~rate,..." or a string of category_rate
                    var arrayval = data.split(",");
                    var idnew = "";
                    for (var i = 0; i < arrayval.length; i++) {
                        var parts = arrayval[i].split("~");
                        if (parts.length >= 2) {
                            var rid = parts[0].replace(/\"|\]|\[|\s/g, '').match(/\d+/);
                            var rval = parts[1].replace(/\"|\]|\[/g, '').trim();
                            if (rid && rid == selectid) {
                                idnew = rval.match(/\d+(\.\d+)?/);
                                if (idnew) idnew = idnew[0];
                                break;
                            }
                        }
                    }
                    if (idnew !== "") {
                        $("#rateclass_" + index).val(idnew);
                    }
                    calc();
                }
            });
        }

        // On document ready populate consignor/consignee details via ajax (like original page)
        $(document).ready(function () {
            function consignorfun() {
                var id = $("#consignoruser").val() || 0;
                $.post('ajax_user.php', { id: id, action: 'consignor_user' }, function (data) {
                    $(".consignor_user_details").html(data);
                });
            }
            function consigneefun() {
                var id = $("#consigneeuser").val() || 0;
                $.post('ajax_user.php', { id: id, action: 'consignee_user' }, function (data) {
                    $(".consignee_user_details").html(data);
                });
            }

            consignorfun();
            consigneefun();

            $("#consignoruser").change(consignorfun);
            $("#consigneeuser").change(consigneefun);

            // initialize category selects — use categories[] (direct DB value) as the authoritative source
            $(".categoryclass").each(function (idx) {
                // categories[idx] comes directly from $name[$i] (db desc_names field) — more reliable
                // than $(this).val() which may be empty if PHP rendered no <option> elements
                var savedId = (categories[idx] !== undefined && categories[idx] !== '')
                    ? String(categories[idx])
                    : $(this).val();
                $(this).data('savedCategoryId', savedId);
                categoryfunction(this);
            });
        });
    </script>
</body>

</html>