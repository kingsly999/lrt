<?php
require_once "header.php";

$obj = new user();

$conn = $obj->getConnection();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$adminid = $_SESSION['adminid'];
$code = $_SESSION['admincode'];

// Fetch last stock number
$stocknoQuery = mysqli_query($conn, "SELECT MAX(stock_num) AS snum FROM stock WHERE code='$code'");
$stockno = mysqli_fetch_assoc($stocknoQuery);

if (!empty($stockno['snum'])) {
    $stocknum = $stockno['snum'] + 1;
} else {
    $stocknum = 1;
}

// Fetch consignor and consignee details
$user = $obj->getconsignordetails();
$users = $obj->getconsigneedetails();

// Handle form submission
if (isset($_POST['addstock'])) {
    $stocknumfromdb = $obj->addstock();
    // $obj->printpage($stocknumfromdb);
}

// Set default radio values
$account = '';
$paytype = '';
if ($adminid == 20 || $adminid == 21) {
    $account = 'checked';
} else {
    $paytype = 'checked';
}
?>
<style>
    .newlrli {
        background-color: #663399;
    }

    .newlr {
        color: yellow !important;
        font-weight: bold !important;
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
<script>
    $(function () {
        $(".fromdate").datepicker({
            dateFormat: 'dd-mm-yy'
        });
    });

    // global option string used for new rows
    var selectcategory = '';
    var goodsarray = '';

    // Add a new item row and fill its category select with current options
    function AddTextBox() {
        var consignoruser = $("#consignoruser").val();
        if (consignoruser != 0 && selectcategory !== '') {
            var div = document.createElement('DIV');
            div.innerHTML = GetDynamicTextBox("");
            document.getElementById("AddContainer").appendChild(div);
            // fill last .catt with selectcategory
            $('.catt:last').empty().append(selectcategory);
            if ($('.catt:last').hasClass('select2')) {
                $('.catt:last').select2();
            }
        } else if (consignoruser == 0) {
            alert("Please Select Consignor");
        } else {
            // If no selectcategory yet, force reload categories then add
            loadCategories(function () {
                var div = document.createElement('DIV');
                div.innerHTML = GetDynamicTextBox("");
                document.getElementById("AddContainer").appendChild(div);
                $('.catt:last').empty().append(selectcategory);
                if ($('.catt:last').hasClass('select2')) {
                    $('.catt:last').select2();
                }
            });
        }
    }

    // load categories from server and build `selectcategory` options string
    // accepts optional callback executed after options are set
    function loadCategories(callback) {
        var consignor = $("#consignoruser").val();
        var consignee = $("#consigneeuser").val();

        // If both zero, still attempt — server may fallback
        $.ajax({
            url: "ajax_user.php",
            type: "POST",
            data: {
                consignor: consignor,
                consignee: consignee,
                action: "catsearch"
            },
            success: function (data) {
                var arr;
                try {
                    // try parse JSON (server returns JSON array of "id~~~desc")
                    arr = (typeof data === 'object') ? data : JSON.parse(data);
                } catch (e) {
                    // If not JSON, treat as raw HTML (legacy). Put directly into selectcategory.
                    selectcategory = data;
                    // populate all existing .catt selects
                    $('.catt').each(function () {
                        $(this).empty().append(selectcategory);
                        if ($(this).hasClass('select2')) {
                            $(this).select2();
                        }
                    });
                    if (typeof callback === 'function') callback();
                    return;
                }

                // build options html from array of "id~~~desc"
                var opts = '<option value="">Select Category</option>';
                for (var i = 0; i < arr.length; i++) {
                    var parts = ("" + arr[i]).split("~~~");
                    var id = parts[0];
                    var name = (parts[1] !== undefined) ? parts[1] : parts[0];
                    // clean quotes/brackets if any (original code tried to replace)
                    name = name.replace(/\"/g, "").replace(/\]/g, "");
                    var cleanId = ("" + id).replace(/\"/g, "").replace(/\]/g, "").match(/\d+/);
                    id = cleanId ? cleanId[0] : parts[0];
                    opts += '<option value="' + id + '">' + name + '</option>';
                }

                selectcategory = opts;
                // populate all existing .catt selects
                $('.catt').each(function () {
                    $(this).empty().append(selectcategory);
                    if ($(this).hasClass('select2')) {
                        $(this).select2();
                    }
                });

                if (typeof callback === 'function') callback();
            },
            error: function (xhr, status, err) {
                console.error("Category load failed:", status, err);
                if (typeof callback === 'function') callback();
            }
        });
    }

    // GetDynamicTextBox purely returns the HTML for a new row
    function GetDynamicTextBox(value) {
        return '<div class="col-lg-6 col-xl-6 col-md-6 col-12 px-2 float-left"><select name="itemdesc[]" class="textbox w-100 catt" style="width:100%;" required><option value="">Select Category</option></select></div><div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"><input type="text" name="itemno[]" class="textbox w-50 itemnoclass" onkeyup="calc()" required /></div><div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"><input type="text" name="rate[]" class="textbox w-100 rateclass" onkeyup="calc()" /></div><div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"><input type="button" name="ewayno" class="button" Value="-" onclick="RemoveTextBox(this)" /></div><br><br>';
    }

    function RemoveTextBox(div) {
        document.getElementById("AddContainer").removeChild(div.parentNode.parentNode);
        calc();
    }

    function calc() {
        var elm = document.forms["myForm"];
        var totalrate = 0;
        $(".rateclass").each(function () {
            var itemno = $(this).parent().prev().find(".itemnoclass").val();
            var rate = $(this).val();
            var total = parseFloat(itemno) * parseFloat(rate);
            totalrate += isNaN(total) ? 0 : total;
        });
        if (elm["additional"].value != "") {
            totalrate += parseFloat(elm["additional"].value);
        }
        $("#total").val(totalrate);
    }

    function showdiv(value) {
        if (value == 3) {
            $("#billlingfor").show();
        } else {
            $("#billlingfor").hide();
        }
    }

    $(document).ready(function () {
        // When consignor changes: load details and categories
        $("#consignoruser").change(function () {
            var id = $(this).val();
            $.post('ajax_user.php', { id: id, action: 'consignor_user' }, function (data) {
                $(".consignor_user_details").html(data);
                // after details loaded, load categories and populate existing .catt
                loadCategories();
            });
        });

        // When consignee changes: load details and categories
        $("#consigneeuser").change(function () {
            var id = $(this).val();
            $.post('ajax_user.php', { id: id, action: 'consignee_user' }, function (data) {
                $(".consignee_user_details").html(data);
                // after details loaded, load categories and populate existing .catt
                loadCategories();
            });
        });

        // prepare add consignor modal
        $('#addconsignor').click(function () {
            $('#insert').val("Insert");
            $('#insert_form')[0].reset();
        });

        $('#insert_form').on("submit", function (event) {
            event.preventDefault();
            if ($('#corname').val() == "" || $('#coraddr').val() == "" || $('#corphn').val() == "" || $('#corgst').val() == "" ||
                $('#corcity').val() == "" || $('#corcat').val() == "") {
                alert("Please fill all required fields");
            } else {
                $.ajax({
                    url: "insert.php",
                    method: "POST",
                    data: $('#insert_form').serialize() + '&ajax_api=1',
                    dataType: 'json',
                    beforeSend: function () { $('#insert').val("Inserting"); },
                    success: function (data) {
                        $('#insert').val("Insert");
                        if (data && data.status === 'success') {
                            $('#insert_form')[0].reset();
                            $('#add_consignor_modal').modal('hide');
                            var newOption = new Option(data.name, data.id, true, true);
                            $('#consignoruser').append(newOption).trigger('change');
                            alert("Consignor Added Successfully!");
                            location.reload();
                        } else {
                            alert("Error inserting consignor.");
                        }
                    },
                    error: function (err) {
                        $('#insert').val("Insert");
                        alert("Network error. Please try again.");
                        console.error(err);
                    }
                });
            }
        });

        // prepare add consignee modal
        $('#addconsignee').click(function () {
            $('#insertee').val("Insert");
            $('#insert_formee')[0].reset();
        });

        $('#insert_formee').on("submit", function (event) {
            event.preventDefault();
            if ($('#ceename').val() == "" || $('#ceeaddr').val() == "" || $('#ceephn').val() == "" || $('#ceegst').val() == "" ||
                $('#ceecity').val() == "" || $('#ceecat').val() == "") {
                alert("Please fill all required fields");
            } else {
                $.ajax({
                    url: "insert.php",
                    method: "POST",
                    data: $('#insert_formee').serialize() + '&ajax_api=1',
                    dataType: 'json',
                    beforeSend: function () { $('#insertee').val("Inserting"); },
                    success: function (data) {
                        $('#insertee').val("Insert");
                        if (data && data.status === 'success') {
                            $('#insert_formee')[0].reset();
                            $('#add_consignee_modal').modal('hide');
                            var newOption = new Option(data.name, data.id, true, true);
                            $('#consigneeuser').append(newOption).trigger('change');
                            alert("Consignee Added Successfully!");
                            location.reload();
                        } else {
                            alert("Error inserting consignee.");
                        }
                    },
                    error: function (err) {
                        $('#insertee').val("Insert");
                        alert("Network error. Please try again.");
                        console.error(err);
                    }
                });
            }
        });

        // initial load: if consignor already selected on page load, fetch categories
        if ($("#consignoruser").val() && $("#consignoruser").val() != '0') {
            loadCategories();
        }
    });
</script>

<div class="wraper">
    <form method="post" name="myForm" id="myForm">

        <div class="w-100 float-left px-5">
            <div class="w-100 float-left">
                <div class="col-lg-3 col-xl-3 col-md-3 col-12 p-2 float-left">
                    Date <br />
                    <input type="text" name="date" class="textbox date fromdate" required />
                </div>

                <input type="hidden" name="stocknum" value="<?php echo $stocknum; ?>" />

                <div class="col-lg-4 col-xl-4 col-md-4 col-12 py-3 float-left">
                    Delivery Type <br />
                    <input type="radio" name="deliverytype" value="2" checked /> Door Delivery &nbsp;
                    <input type="radio" name="deliverytype" value="1" /> Office Delivery &nbsp;
                </div>

                <div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
                    Payment Type <br />
                    <input type="radio" name="paytype" value="1" <?php echo $paytype; ?>
                        onclick="showdiv(this.value)" />&nbsp;To Pay &nbsp;
                    <input type="radio" name="paytype" value="2" onclick="showdiv(this.value)" />&nbsp;Paid
                    &nbsp;
                    <input type="radio" name="paytype" value="3" <?php echo $account; ?>
                        onclick="showdiv(this.value)" />&nbsp;Account
                    <div class="col-lg-12 col-xl-12 col-md-12 col-6 p-0" style="display:none;" id="billlingfor">
                        Billing For<br />
                        <input type="radio" name="billing_for" value="consignor">&nbsp;Consignor &nbsp;
                        <input type="radio" name="billing_for" value="consignee">&nbsp;Consignee
                    </div>
                </div>

                <div class="col-lg-2 col-xl-2 col-md-2 col-12 py-3 float-left">
                    LR. No. <br />
                    <span style="color:red;"><b><?php echo $code; ?> <?php echo $stocknum; ?></b></span>
                </div>
            </div>

            <!-- Consignor Select -->
            <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left" style="border-top: 1px dashed #ccc;">
                <div class="col-lg-8 col-xl-8 col-md-8 col-8 p-2 float-left">
                    <select name="consignor_user" id="consignoruser" class="select2" style="width:100%;">
                        <option value="0">Select Consignor</option>
                        <?php while ($val = mysqli_fetch_assoc($user)) { ?>
                            <option value="<?php echo $val['id']; ?>"><?php echo ucfirst($val['client_name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-2 col-2 p-3 float-left">
                    <input type="button" id="addconsignor" data-toggle="modal" data-target="#add_consignor_modal"
                        value="Add Consignor" class="button">
                </div>
                <div class="consignor_user_details col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left"></div>
            </div>

            <!-- Consignee Select -->
            <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left" style="border-top: 1px dashed #ccc;">
                <div class="col-lg-8 col-xl-8 col-md-8 col-8 p-2 float-left">
                    <select name="consignee_user" id="consigneeuser" class="select2" style="width:100%;">
                        <option value="0">Select Consignee</option>
                        <?php while ($val = mysqli_fetch_assoc($users)) { ?>
                            <option value="<?php echo $val['id']; ?>"><?php echo ucfirst($val['client_name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-2 col-2 p-3 float-left">
                    <input type="button" id="addconsignee" data-toggle="modal" data-target="#add_consignee_modal"
                        value="Add Consignee" class="button">
                </div>
                <div class="consignee_user_details col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left"></div>
            </div>

            <!-- Dynamic Items Container -->
            <div class="col-lg-8 col-xl-8 col-md-6 col-12 p-2 float-left" id="AddContainer"
                style="border-top: 1px dashed #ccc;">
                <div class="col-lg-6 col-xl-6 col-md-6 col-12 px-2 float-left">
                    Description of Goods<br />
                    <select name="itemdesc[]" class="select2 catt" style="width:100%;" required>
                        <option value="0">Select Category</option>
                    </select>
                </div>
                <div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left">
                    # of Items<br />
                    <input type="text" name="itemno[]" class="textbox w-50 itemnoclass" onkeyup="calc()" required />
                </div>
                <div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left">
                    Rate<br>
                    <input type="text" name="rate[]" class="textbox w-100 rateclass" onkeyup="calc()" />
                </div>
                <div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"><br>
                    <input type="button" name="ewayno" class="button" Value="+" onclick="AddTextBox()" />
                </div><br><br><br>
            </div>

            <!-- Remarks and Charges -->
            <div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left"
                style="border-top: 1px dashed #ccc; border-bottom: 1px dashed #333;">
                <div class="col-lg-12 col-xl-12 col-md-12 col-12 p-0 float-left">
                    <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-0 float-left">
                        Remarks<br />
                        <input type="text" name="private" class="textbox" />
                    </div>
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-0 float-left">
                    E-Way Bill<br />
                    <input type="text" name="ewayno" class="textbox w-100" />
                </div>
                <div class="col-lg-4 col-xl-4 col-md-4 col-6 p-0 float-right">
                    Approx Weight <br />
                    <input type="text" name="weight" class="textbox w-100"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '');" />
                </div>
            </div>

            <div class="col-lg-4 col-xl-4 col-md-6 col6 p-2 float-right">
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">Additional Charges</div>
                <div class="col-lg-4 col-xl-4 col-md-4 col-4 p-0 float-right"><input type="text" name="additional"
                        onkeyup="calc()" class="textbox w-100" /></div><br><br>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left"><b>Total Amount</b></div>
                <div class="col-lg-4 col-xl-4 col-md-4 col-4 p-0 float-right"><input type="text" name="total" id="total"
                        class="textbox w-100" readonly value='0' /></div>
            </div>

            <div class="w-100 float-left">
                <div class="col-lg-2 col-xl-2 col-md-6 col-12 text-right mx-auto float-right">
                    <input type="submit" name="addstock" value="Save & Print LR" class="button" />
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Add Consignor Modal -->
<div id="add_consignor_modal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add New Consignor</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form method="post" id="insert_form">
                    <input type="hidden" name="consignor_id" value="1" />
                    <input type="text" id="corname" name="consignorname" placeholder="Name" class="textbox" required />
                    <input type="text" id="coraddr" name="consignoraddress" placeholder="Address" class="textbox"
                        required />
                    <input type="text" id="corphn" name="consignorphone" placeholder="Phone" class="textbox" required />
                    <input type="text" id="corgst" name="consignorgst" placeholder="GST" class="textbox" required />
                    <?php
                    // Fetching cities for dropdown from the DB
                    $cityRes = mysqli_query($obj->getConnection(), "select * from city_details");
                    ?>
                    <select name="consignorcity" class="textbox" id="corcity" style="width: 100% !important;" required>
                        <option value="">Select City</option>
                        <?php while ($rs = mysqli_fetch_array($cityRes)) { ?>
                            <option value="<?php echo $rs['id']; ?>"><?php echo ucfirst($rs['city']); ?></option>
                        <?php } ?>
                    </select>
                    <div class="col-lg-7 col-xl-7 col-md-10 col-12 p-2  float-left">
                        Category<br />
                        <select name="category" class="select2" id="corcat" style="width: 90% !important;" required>
                            <option value="">Select Category</option>
                            <option value="SS Goods">SS Goods</option>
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
                    <input type="submit" id="insert" class="button" value="Insert" />
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Consignee Modal -->
<div id="add_consignee_modal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add New Consignee</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form method="post" id="insert_formee">
                    <input type="hidden" name="consignee_id" value="2" />
                    <input type="text" id="ceename" name="consigneename" placeholder="Name" class="textbox" required />
                    <input type="text" id="ceeaddr" name="consigneeaddress" placeholder="Address" class="textbox"
                        required />
                    <input type="text" id="ceephn" name="consigneephone" placeholder="Phone" class="textbox" required />
                    <input type="text" id="ceegst" name="consigneegst" placeholder="GST" class="textbox" required />
                    <?php
                    // Fetching cities for dropdown from the DB
                    $cityRes = mysqli_query($obj->getConnection(), "select * from city_details");
                    ?>
                    <select name="consigneecity" class="textbox" id="ceecity" style="width: 100% !important;" required>
                        <option value="">Select City</option>
                        <?php while ($rs = mysqli_fetch_array($cityRes)) { ?>
                            <option value="<?php echo $rs['id']; ?>"><?php echo ucfirst($rs['city']); ?></option>
                        <?php } ?>
                    </select>
                    <div class="col-lg-7 col-xl-7 col-md-10 col-12 p-2  float-left">
                        Category<br />
                        <select name="ccategory" class="select2" id="ceecat" style="width: 90% !important;" required>
                            <option value="">Select Category</option>
                            <option value="SS Goods">SS Goods</option>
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
                    <input type="submit" id="insertee" class="button" value="Insert" />
                </form>
            </div>
        </div>
    </div>
</div>

</div>