<?php
error_reporting(1);
session_start();
require_once "Database/clsuser.php";
$obj = new user();
$objj = new user();
$conn = $obj->getConnection();
extract($_REQUEST);

$strdate = str_replace("/", "-", $date);
$date = date('Y-m-d', strtotime($strdate));
$dateformat = date('d-m-Y', strtotime($strdate));
$paiddateformat = date('d/m/Y', strtotime($strdate));

$balance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `balance` WHERE date='" . $date . "'"));
$paidlr = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) AS sumtotal FROM `stock` WHERE created_on='" . $date . "' AND pay_type='2'"));
$lorrycollection = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_balance) AS total_balance FROM `close_lorry` WHERE date='" . $date . "'"));
$lorryadvance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(advance_given) AS total_advance FROM `add_invoice` WHERE date='" . $date . "'"));

$balanceval = 0;
if ($balance != '') {
  $balanceval = $balance["balance"];
}
$paidlrval = 0;
if ($paidlr['sumtotal'] != '') {
  $paidlrval = $paidlr["sumtotal"];
}
$lorrycollectionval = 0;
if ($lorrycollection["total_balance"] != '') {
  $lorrycollectionval = $lorrycollection["total_balance"];
}
$lorryadvanceval = 0;
if ($lorryadvance["total_advance"] != '') {
  $lorryadvanceval = $lorryadvance["total_advance"];
}
?>
<style>
  #myBtn1 {
    background: none !important;
    border: none;
    padding: 0 !important;
    color: #069;
    text-decoration: underline;
    cursor: pointer;
  }

  #myBtn2 {
    background: none !important;
    border: none;
    padding: 0 !important;
    color: #069;
    text-decoration: underline;
    cursor: pointer;
  }

  #myBtn3 {
    background: none !important;
    border: none;
    padding: 0 !important;
    color: #069;
    text-decoration: underline;
    cursor: pointer;
  }
</style>
<script>
  function validateChittaForm(action) {
    // Collect all user-editable numeric fields
    var numericFields = [
      'cash_in_atm', 'bata', 'cartage',
      'loading_unloading', 'tea_expenses',
      'stationary', 'others', 'salary'
    ];

    var hasValue = false;

    // Check fixed numeric inputs
    for (var i = 0; i < numericFields.length; i++) {
      var el = document.querySelector('input[name="' + numericFields[i] + '"]');
      if (el && el.value.trim() !== '' && parseFloat(el.value) !== 0) {
        hasValue = true;
        break;
      }
    }

    // Check dynamic 'Add New' cashinvalue[] rows
    if (!hasValue) {
      var cashinValues = document.querySelectorAll('input[name="cashinvalue[]"]');
      for (var j = 0; j < cashinValues.length; j++) {
        if (cashinValues[j].value.trim() !== '' && parseFloat(cashinValues[j].value) !== 0) {
          hasValue = true;
          break;
        }
      }
    }

    // Check dynamic 'Add New' cashoutvalue[] rows
    if (!hasValue) {
      var cashoutValues = document.querySelectorAll('input[name="cashoutvalue[]"]');
      for (var k = 0; k < cashoutValues.length; k++) {
        if (cashoutValues[k].value.trim() !== '' && parseFloat(cashoutValues[k].value) !== 0) {
          hasValue = true;
          break;
        }
      }
    }

    if (!hasValue) {
      alert('⚠️ Please enter the details before saving!');
      return false;
    }

    // If carry_forward — show confirm after validation passes
    if (action === 'carry') {
      return confirm('⚠️ Carry Forward this entry?\nThe final balance will be carried and this entry will be CLOSED.');
    }

    return true;
  }
</script>
<form method="post">
  <!-- Hidden field: passes selected date to chitta_book.php for DB storage -->
  <input type="hidden" name="chitta_date" value="<?php echo htmlspecialchars($date); ?>">

  <div class="w-100  float-left px-2" style="margin-top: 2%;">
    <div class="col-lg-4 col-xl-4 col-md-6 col-12 float-left">
      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">
        Closing Balance as on (<?php echo $dateformat; ?>)
      </div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <label class="cashinlabel"><?php echo $balanceval; ?><input type="hidden" name="closingbalance"
            value="<?php echo $balanceval; ?>"></label>
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">
        Paid LR (<?php echo $paiddateformat; ?>) <button type="button" id="myBtn1">View Details</button>
      </div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <label class="cashinlabel"><?php echo $paidlrval; ?><input type="hidden" name="paidlr"
            value="<?php echo $paidlrval; ?>"></label>
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">
        Lorry Collection <button id="myBtn2" type="button">View Details</button>
      </div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <label class="cashinlabel"><?php echo $lorrycollectionval; ?><input type="hidden" name="lorrycollection"
            value="<?php echo $lorrycollectionval; ?>"></label>
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">Cash In (ATM/Advance)</div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <input type="text" name="cash_in_atm" class="textbox cashintext" onkeyup="calcin()"
          style="width:100%; text-align:right; padding: 0 5px;" value="" />
      </div>

      <div class="col-lg-12 col-xl-12 col-md-6 col-12 float-left parentdiv p-1">
        <i class="fa fa-plus" aria-hidden="true"></i><button type="button" class="addmore button"
          onclick="addmore(this)">Add New</button>
      </div>

      <div class="col-lg-12 col-xl-12 col-md-6 col-12 float-left nextdiv p-1">
        <textarea name="description" class="textarea"
          style="width: 100%; height:50px;">Description of Cash In</textarea>
      </div>

    </div>
    <div class="col-lg-4 col-xl-4 col-md-6 col-12 float-left">
      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">
        Lorry Advance <button id="myBtn3" type="button">View Details</button>
      </div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <label class="cashoutlabel"><?php echo $lorryadvanceval; ?><input type="hidden" name="lorryadvance"
            value="<?php echo $lorryadvanceval; ?>"></label>
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">Bata</div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <input type="text" name="bata" class="textbox cashouttext" onkeyup="calcout()"
          style="width:100%; text-align:right; padding: 0 5px;" value="" />
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">Cartage</div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <input type="text" name="cartage" class="textbox cashouttext" onkeyup="calcout()"
          style="width:100%; text-align:right; padding: 0 5px;" value="" />
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">Loading & Unloading</div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <input type="text" name="loading_unloading" class="textbox cashouttext" onkeyup="calcout()"
          style="width:100%; text-align:right; padding: 0 5px;" value="" />
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">Tea Expenses</div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <input type="text" name="tea_expenses" class="textbox cashouttext" onkeyup="calcout()"
          style="width:100%; text-align:right; padding: 0 5px;" value="" />
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">Stationary</div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <input type="text" name="stationary" class="textbox cashouttext" onkeyup="calcout()"
          style="width:100%; text-align:right; padding: 0 5px;" value="" />
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">Others</div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <input type="text" name="others" class="textbox cashouttext" onkeyup="calcout()"
          style="width:100%; text-align:right; padding: 0 5px;" value="" />
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1">Salary</div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1">
        <input type="text" name="salary" class="textbox cashouttext" onkeyup="calcout()"
          style="width:100%; text-align:right; padding: 0 5px;" value="" />
      </div>

      <div class="col-lg-12 col-xl-12 col-md-6 col-12 float-left p-1">
        <i class="fa fa-plus" aria-hidden="true"></i><button class="button" type="button"
          onclick="addmorecashout(this)">Add New</button>
      </div><br>

      <div class="col-lg-12 col-xl-12 col-md-6 col-12 float-left nextdivcashout p-1">
        <textarea name="other_description" class="textarea"
          style="width: 100%; height:50px;">Other Description</textarea>
      </div><br>



    </div>
    <div class="col-lg-4 col-xl-4 col-md-6 col-12 float-left">
      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1"><b style="color: #663399;">Cash In</b></div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left p-1">
        <label class="cashinvalue" style="float:right;"></label>
        <input type="hidden" name="cashintotal" class="cashintotal">
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1"><b style="color: #663399;">Cash Out</b></div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left p-1">
        <label class="cashoutvalue" style="float:right;"></label>
        <input type="hidden" name="cashouttotal" class="cashouttotal">
      </div>

      <div class="col-lg-12 col-xl-12 col-md-6 col-12 float-left">
        <hr>
      </div>

      <div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-1"></div>
      <div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left text-right p-1"
        style="color: #663399; font-weight:bold;">
        <label class="totalvalue"></label>
        <input type="hidden" name="totalvalue" class="totalvaluehidden">
      </div>

      <div class="col-lg-12 col-xl-12 col-md-6 col-12 float-left">
        <hr>
      </div>

      <div class="col-lg-12 col-xl-12 col-md-6 col-12 float-right text-right p-1" style="margin-bottom:10px;">
        <button class="button" type="submit" name="savechitta" onclick="return validateChittaForm('save')">
          Save Book
        </button>
      </div>
      <div class="col-lg-12 col-xl-12 col-md-6 col-12 float-right text-right p-1">
        <button class="button" type="submit" name="carry_forward" onclick="return validateChittaForm('carry')">
          Carry Forward
        </button>
      </div>
    </div>
  </div>
</form>

<div id="mymodal" class="modal">
  <div class="modal-content">
    <span class="clse" style="float:right !important">&times;</span>
    <table width=90% align="center" cellpadding="3" cellspacing="2">

      <?php
      $st = mysqli_query($conn, "SELECT total, stock_num FROM stock WHERE pay_type='2' AND created_on='" . $date . "' AND delivery_status!='Cancelled'");
      $count = mysqli_num_rows($st);
      if (!$count) { ?>
        <tr>
          <td align="center" colspan="2" style="border-top: 1px dotted #666;">No Paid LR!</td>
        </tr>
      <?php } else { ?>
        <tr>
          <th>LR NO</th>
          <th style="text-align: right;">Amount</th>
        </tr>
        <?php
        $balance1 = 0;
        while ($stock = mysqli_fetch_array($st)) {
          $balance1 = $balance1 + $stock['total']; ?>
          <tr>
            <td style="border-top: 1px dashed #666;">LR # <?= $stock['stock_num'] ?></td>
            <td align="right" style="border-top: 1px dashed #666;"><?= $stock['total'] ?></td>
          </tr>
        <?php }
      } ?>
      <tr>
        <td align="right" colspan="2" style="border-top: 1px solid #666;">Total Paid LR:
          <b><?php if ($balance1 != '') {
            echo $balance1;
          } else {
            echo 0;
          } ?></b>
        </td>
      </tr>
    </table>
  </div>
</div>


<div id="mymodal2" class="modal">
  <div class="modal-content">
    <span class="clse2" style="float:right !important">&times;</span>
    <table width=90% align="center" cellpadding="3" cellspacing="2">

      <?php
      $st = mysqli_query($conn, "SELECT invoice_id, total_balance FROM `close_lorry` WHERE date='" . $date . "'");
      $count = mysqli_num_rows($st);
      if (!$count) { ?>
        <tr>
          <td align="center" colspan="2" style="border-top: 1px dotted #666;">No Lorry Collection!</td>
        </tr>
      <?php } else { ?>
        <tr>
          <th>Lorry Number</th>
          <th style="text-align: right;">Collection</th>
        </tr>
        <?php
        $collection = 0;
        while ($stock = mysqli_fetch_array($st)) {
          $collection = $collection + $stock['total_balance'];
          $lorry_no = mysqli_fetch_assoc(mysqli_query($conn, "SELECT lorry_no FROM `add_invoice` WHERE id='" . $stock['invoice_id'] . "'")); ?>
          <tr>
            <td style="border-top: 1px dashed #666;"><?= $lorry_no['lorry_no'] ?></td>
            <td align="right" style="border-top: 1px dashed #666;"><?= $stock['total_balance'] ?></td>
          </tr>
        <?php }
      } ?>
      <tr>
        <td align="right" colspan="2" style="border-top: 1px solid #666;">Total Lorry Collection:
          <b><?php echo ($collection != '') ? $collection : 0; ?></b>
        </td>
      </tr>
    </table>
  </div>
</div>


<div id="mymodal3" class="modal">
  <div class="modal-content">
    <span class="clse3" style="float:right !important">&times;</span>
    <table width=90% align="center" cellpadding="3" cellspacing="2">

      <?php
      $st = mysqli_query($conn, "SELECT advance_given, invoice_no FROM `add_invoice` WHERE date='" . $date . "'");
      $count = mysqli_num_rows($st);
      if (!$count) { ?>
        <tr>
          <td align="center" colspan="2" style="border-top: 1px dotted #666;">No Lorry Advance!</td>
        </tr>
      <?php } else { ?>
        <tr>
          <th>Invoice No</th>
          <th style="text-align: right;">Advance</th>
        </tr>
        <?php
        $totaladvance = 0;
        while ($stock = mysqli_fetch_array($st)) {
          $totaladvance = $totaladvance + $stock['advance_given']; ?>
          <tr>
            <td style="border-top: 1px dashed #666;"><?= $stock['invoice_no'] ?></td>
            <td align="right" style="border-top: 1px dashed #666;"><?= $stock['advance_given'] ?></td>
          </tr>
        <?php }
      } ?>
      <tr>
        <td align="right" colspan="2" style="border-top: 1px solid #666;">Total Lorry Advance:
          <b><?php echo ($totaladvance != '') ? $totaladvance : 0; ?></b>
        </td>
      </tr>
    </table>
  </div>
</div>



<script>
  $("#myBtn1").click(function () {
    var modal1 = document.getElementById("mymodal");
    var btn1 = document.getElementById("myBtn1");
    var span1 = document.getElementsByClassName("clse")[0];
    btn1.onclick = function () {
      modal1.style.display = "block";
    }
    span1.onclick = function () {
      modal1.style.display = "none";
    }
    window.onclick = function (event) {
      if (event.target == modal) {
        modal1.style.display = "none";
      }
    }
  });
  $("#myBtn2").click(function () {
    var modal2 = document.getElementById("mymodal2");
    var btn2 = document.getElementById("myBtn2");
    var span2 = document.getElementsByClassName("clse2")[0];
    btn2.onclick = function () {
      modal2.style.display = "block";
    }
    span2.onclick = function () {
      modal2.style.display = "none";
    }
    window.onclick = function (event) {
      if (event.target == modal) {
        modal2.style.display = "none";
      }
    }
  });


  $("#myBtn3").click(function () {
    var modal3 = document.getElementById("mymodal3");
    var btn3 = document.getElementById("myBtn3");
    var span3 = document.getElementsByClassName("clse3")[0];
    btn3.onclick = function () {
      modal3.style.display = "block";
    }
    span3.onclick = function () {
      modal3.style.display = "none";
    }
    window.onclick = function (event) {
      if (event.target == modal) {
        modal3.style.display = "none";
      }
    }
  });
  function addmore(btn) {

    var html = '';
    html += '<div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-2" style="margin-top: 8px;"><input type="text" name="cashintext[]" class="textbox"  style="width:90%;" value=""/></div><div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left p-2" style="margin-top: 8px;" ><input type="text" name="cashinvalue[]" class="textbox cashintext" onkeyup="calcin()" style="width:100%; text-align:right;" value=""/></div>';

    $(html).insertBefore(".nextdiv");
    // $(btn).parent().parent().next().append(html);
  }



  function addmorecashout(btn) {

    var html = '';
    html += '<div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-2" style="margin-top: 8px;"><input type="text" name="cashouttext[]" class="textbox"  style="width:90%;" value=""/></div><div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left p-2" style="margin-top: 8px;" ><input type="text" name="cashoutvalue[]" class="textbox cashouttext" onkeyup="calcout()"  style="width:100%; text-align:right;" value=""/></div>';

    $(html).insertBefore(".nextdivcashout");
    // $(btn).parent().parent().next().append(html);
  }

  function calcin() {
    var cashinvalue = 0;
    $(".cashinlabel").each(function () {

      var value = $(this).text();
      if (value == "") {
        value = 0;
      }
      cashinvalue = parseFloat(cashinvalue) + parseFloat(value);
    });

    $(".cashintext").each(function () {

      var value = $(this).val();
      if (value == "") {
        value = 0;
      }
      cashinvalue = parseFloat(cashinvalue) + parseFloat(value);
    });

    $(".cashinvalue").text(cashinvalue);

    var cashout = $(".cashoutvalue").text();

    var total = parseFloat(cashinvalue) - parseFloat(cashout);
    $(".totalvalue").text(total);

    $(".totalvaluehidden").val(total);
    $(".cashintotal").val(cashinvalue);
  }

  function calcout() {
    var cashoutvalue = 0;
    $(".cashoutlabel").each(function () {

      var value = $(this).text();
      if (value == "") {
        value = 0;
      }
      cashoutvalue = parseFloat(cashoutvalue) + parseFloat(value);
    });

    $(".cashouttext").each(function () {

      var value = $(this).val();
      if (value == "") {
        value = 0;
      }
      cashoutvalue = parseFloat(cashoutvalue) + parseFloat(value);
    });


    $(".cashoutvalue").text(cashoutvalue);

    $(".cashouttotal").val(cashoutvalue);
    var cashinvalue = $(".cashinvalue").text();

    var total = parseFloat(cashinvalue) - parseFloat(cashoutvalue);
    $(".totalvalue").text(total);

    $(".totalvaluehidden").val(total);

  }



</script>