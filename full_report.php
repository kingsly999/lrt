<?php
require_once "header.php";
session_start();
if (!isset($_SESSION['admin'])) {
  header('Location:index.php');
  exit;
}

$conn = mysqli_connect("localhost", "root", "", "lrtlogis_bill");
mysqli_set_charset($conn, "utf8");
$code = $_SESSION['admincode'] ?? '';

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

/* ── 1. ALL LRs ── */
$q1 = "SELECT s.id, CONCAT(s.code, s.stock_num) AS lr_no,
        s.created_on, s.delivery_status, s.pay_type,
        s.total, s.balance, s.received_amount, s.received_date,
        s.weight,
        cr.client_name AS consignor, cr.client_city AS cr_city, cr.client_mobile AS cr_phone,
        ce.client_name AS consignee, ce.client_city AS ce_city, ce.client_mobile AS ce_phone,
        ai.invoice_no, ai.lorry_no, ai.fromcity, ai.tocity, ai.status AS trip_status
       FROM stock s
       LEFT JOIN client_details cr ON s.consignor_id = cr.id
       LEFT JOIN client_details ce ON s.consignee_id = ce.id
       LEFT JOIN assign_stock a   ON a.stock_id = s.id
       LEFT JOIN add_invoice  ai  ON ai.id = a.invoice_id
       WHERE s.code = '$code'
         AND s.created_on BETWEEN '$from' AND '$to'
       ORDER BY s.created_on DESC, s.id DESC";
$r1 = mysqli_query($conn, $q1);
$lrs = [];
while ($row = mysqli_fetch_assoc($r1))
  $lrs[] = $row;

/* ── 2. CONSIGNOR SUMMARY ── */
$q2 = "SELECT cr.client_name AS name, cr.client_city AS city, cr.client_mobile AS phone,
        COUNT(s.id) AS total_lrs,
        SUM(CAST(s.total AS DECIMAL(12,2))) AS total_freight,
        SUM(s.balance) AS pending,
        SUM(s.received_amount) AS collected
       FROM stock s
       JOIN client_details cr ON s.consignor_id = cr.id
       WHERE s.code='$code' AND s.created_on BETWEEN '$from' AND '$to'
       GROUP BY s.consignor_id ORDER BY total_freight DESC";
$r2 = mysqli_query($conn, $q2);
$consignors = [];
while ($row = mysqli_fetch_assoc($r2))
  $consignors[] = $row;

/* ── 3. CONSIGNEE SUMMARY ── */
$q3 = "SELECT ce.client_name AS name, ce.client_city AS city, ce.client_mobile AS phone,
        COUNT(s.id) AS total_lrs,
        SUM(CAST(s.total AS DECIMAL(12,2))) AS total_freight,
        SUM(s.balance) AS pending,
        SUM(s.received_amount) AS collected
       FROM stock s
       JOIN client_details ce ON s.consignee_id = ce.id
       WHERE s.code='$code' AND s.created_on BETWEEN '$from' AND '$to'
       GROUP BY s.consignee_id ORDER BY total_freight DESC";
$r3 = mysqli_query($conn, $q3);
$consignees = [];
while ($row = mysqli_fetch_assoc($r3))
  $consignees[] = $row;

/* ── 4. LORRY TRIP FINANCIALS ── */
$q4 = "SELECT ai.invoice_no, ai.date, ai.lorry_no, ai.driver_name,
        ai.fromcity, ai.tocity, ai.status,
        COALESCE(SUM(CAST(s.total AS DECIMAL(12,2))),0) AS revenue,
        cl.advance_given, cl.toll_expense, cl.diesel_expense,
        cl.cleaner_driver_salary, cl.lorry_maintenance, cl.others,
        cl.return_freight, cl.total_balance,
        (cl.advance_given + cl.toll_expense + cl.diesel_expense +
         cl.cleaner_driver_salary + cl.lorry_maintenance + cl.others) AS total_expense
       FROM add_invoice ai
       LEFT JOIN assign_stock a ON a.invoice_id = ai.id
       LEFT JOIN stock s        ON s.id = a.stock_id
       LEFT JOIN close_lorry cl ON cl.invoice_id = ai.id
       WHERE ai.code = '$code'
         AND ai.date BETWEEN '$from' AND '$to'
       GROUP BY ai.id ORDER BY ai.date DESC";
$r4 = mysqli_query($conn, $q4);
$trips = [];
while ($row = mysqli_fetch_assoc($r4))
  $trips[] = $row;

/* ── 5. PENDING (balance > 0) ── */
$pending = array_filter($lrs, fn($r) => floatval($r['balance']) > 0);

/* ── 6. COLLECTED (received_amount > 0) ── */
$collected = array_filter($lrs, fn($r) => floatval($r['received_amount']) > 0);

/* ── SUMMARY TOTALS ── */
$tot_freight = array_sum(array_column($lrs, 'total'));
$tot_pending = array_sum(array_column($lrs, 'balance'));
$tot_collected = array_sum(array_column($lrs, 'received_amount'));
$tot_revenue = array_sum(array_column($trips, 'revenue'));
$tot_expense = array_sum(array_column($trips, 'total_expense'));
$tot_profit = $tot_revenue - $tot_expense;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Full Reports Dashboard — LRT</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Inter', sans-serif;
    }

    body {
      background: #f0f2f7;
      color: #333;
    }

    .rpt-header {
      background: linear-gradient(135deg, #4a148c, #7b1fa2);
      color: #fff;
      padding: 22px 28px;
      border-radius: 12px;
      margin-bottom: 22px;
    }

    .rpt-header h2 {
      margin: 0;
      font-size: 22px;
      font-weight: 700;
    }

    .rpt-header p {
      margin: 4px 0 0;
      opacity: .8;
      font-size: 13px;
    }

    .kpi-row {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      margin-bottom: 22px;
    }

    .kpi {
      flex: 1;
      min-width: 150px;
      background: #fff;
      border-radius: 10px;
      padding: 16px 20px;
      border-left: 5px solid #7b1fa2;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .07);
    }

    .kpi.green {
      border-left-color: #27ae60;
    }

    .kpi.red {
      border-left-color: #e74c3c;
    }

    .kpi.blue {
      border-left-color: #2980b9;
    }

    .kpi.orange {
      border-left-color: #e67e22;
    }

    .kpi label {
      font-size: 11px;
      font-weight: 600;
      color: #888;
      text-transform: uppercase;
      letter-spacing: .5px;
    }

    .kpi h3 {
      margin: 4px 0 0;
      font-size: 22px;
      font-weight: 700;
    }

    .filter-bar {
      background: #fff;
      border-radius: 10px;
      padding: 14px 20px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 14px;
      flex-wrap: wrap;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
    }

    .filter-bar label {
      font-weight: 600;
      font-size: 13px;
      margin: 0;
    }

    .filter-bar input[type=date] {
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 5px 10px;
      font-size: 13px;
    }

    .filter-bar button {
      background: #7b1fa2;
      color: #fff;
      border: none;
      border-radius: 6px;
      padding: 6px 18px;
      font-size: 13px;
      cursor: pointer;
    }

    .nav-tabs .nav-link {
      color: #555;
      font-weight: 600;
      font-size: 13px;
    }

    .nav-tabs .nav-link.active {
      color: #7b1fa2;
      border-bottom: 3px solid #7b1fa2;
      background: transparent;
    }

    .tab-content {
      background: #fff;
      border-radius: 0 0 10px 10px;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, .07);
      overflow: hidden;
    }

    table.dataTable {
      border-collapse: collapse !important;
    }

    table.dataTable th {
      background: #f8f0ff !important;
      color: #4a148c;
      font-size: 12px;
      padding: 8px 10px !important;
      border-bottom: 2px solid #e0ccff !important;
      white-space: nowrap !important;
    }

    table.dataTable td {
      font-size: 12px;
      padding: 7px 10px !important;
      vertical-align: middle !important;
      border-top: 1px solid #f0f0f0 !important;
      white-space: nowrap !important;
    }

    table.dataTable tbody tr:nth-child(even) {
      background: #fdf9ff;
    }

    table.dataTable tbody tr:hover {
      background: #ede7f6 !important;
    }

    /* Force horizontal scroll on DataTables scroll body */
    .dataTables_scrollBody {
      overflow-x: auto !important;
      overflow-y: auto !important;
    }

    div.dataTables_wrapper div.dataTables_scroll div.dataTables_scrollBody table {
      margin-top: 0 !important;
    }

    /* Absolute no-wrap on ALL table cells */
    table.dataTable tbody td,
    table.dataTable thead th {
      white-space: nowrap !important;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 250px;
    }

    /* DataTables outer wrapper full width */
    .dataTables_wrapper {
      width: 100%;
      overflow-x: auto;
    }

    /* Badges */
    .badge-paid {
      background: #27ae60;
      color: #fff;
      padding: 2px 9px;
      border-radius: 10px;
      font-size: 11px;
      display: inline-block;
      font-weight: 600;
    }

    .badge-topay {
      background: #e67e22;
      color: #fff;
      padding: 2px 9px;
      border-radius: 10px;
      font-size: 11px;
      display: inline-block;
      font-weight: 600;
    }

    .badge-delivered {
      background: #27ae60;
      color: #fff;
      padding: 2px 9px;
      border-radius: 10px;
      font-size: 11px;
      display: inline-block;
      font-weight: 600;
    }

    .badge-ontransit {
      background: #2980b9;
      color: #fff;
      padding: 2px 9px;
      border-radius: 10px;
      font-size: 11px;
      display: inline-block;
      font-weight: 600;
    }

    .badge-closed {
      background: #6c3483;
      color: #fff;
      padding: 2px 9px;
      border-radius: 10px;
      font-size: 11px;
      display: inline-block;
      font-weight: 600;
    }

    .badge-booked {
      background: #95a5a6;
      color: #fff;
      padding: 2px 9px;
      border-radius: 10px;
      font-size: 11px;
      display: inline-block;
      font-weight: 600;
    }

    .badge-count {
      background: #7b1fa2;
      color: #fff;
      padding: 2px 10px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: 700;
      display: inline-block;
    }

    /* Money pill cells */
    .pill-green {
      background: #e8f8f0;
      color: #1e8449;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 8px;
      display: inline-block;
    }

    .pill-red {
      background: #fdecea;
      color: #c0392b;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 8px;
      display: inline-block;
    }

    .pill-blue {
      background: #eaf4fd;
      color: #1a5276;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 8px;
      display: inline-block;
    }

    .pill-orange {
      background: #fef5e7;
      color: #935116;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 8px;
      display: inline-block;
    }

    .pill-zero {
      background: #f2f3f4;
      color: #95a5a6;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 8px;
      display: inline-block;
    }

    td.money,
    th.money {
      text-align: right !important;
      font-weight: 600;
    }

    .profit-pos {
      color: #1e8449;
      font-weight: 700;
    }

    .profit-neg {
      color: #c0392b;
      font-weight: 700;
    }

    .route-arrow {
      color: #7b1fa2;
      font-weight: 600;
      font-size: 12px;
    }

    /* DataTables toolbar */
    .dataTables_wrapper .dt-buttons {
      float: left;
      margin-bottom: 10px;
    }

    .dataTables_wrapper .dataTables_filter {
      float: right;
      margin-bottom: 10px;
    }

    .dataTables_wrapper .dataTables_filter label {
      font-size: 12px;
      font-weight: 600;
      color: #555;
    }

    .dataTables_wrapper .dataTables_filter input {
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 5px 10px;
      font-size: 12px;
      margin-left: 6px;
      outline: none;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
      border-color: #7b1fa2;
      box-shadow: 0 0 0 2px rgba(123, 31, 162, .15);
    }

    .dataTables_wrapper .dataTables_info {
      font-size: 12px;
      color: #888;
      margin-top: 6px;
    }

    .dataTables_wrapper .dataTables_paginate {
      margin-top: 6px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
      font-size: 12px;
      padding: 3px 8px;
      border-radius: 4px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: #7b1fa2 !important;
      color: #fff !important;
      border-color: #7b1fa2 !important;
    }

    .dt-buttons .btn {
      font-size: 12px;
      padding: 5px 14px;
      margin-right: 5px;
      border-radius: 5px;
      font-weight: 600;
    }

    .dt-buttons .btn-success {
      background: #27ae60;
      border-color: #27ae60;
    }

    .dt-buttons .btn-secondary {
      background: #555;
      border-color: #555;
    }
  </style>
</head>

<body>

  <div style="width:98%;margin:0 auto;padding:20px 0;">

    <div class="rpt-header">
      <h2>📊 Full Reports Dashboard</h2>
      <p>Comprehensive view — LRs, Consignors, Consignees, Lorry Financials, Pending &amp; Collections</p>
    </div>

    <!-- Date Filter -->
    <form method="GET" class="filter-bar">
      <label>From:</label>
      <input type="date" name="from" value="<?= $from ?>">
      <label>To:</label>
      <input type="date" name="to" value="<?= $to ?>">
      <button type="submit">Apply Filter</button>
      <a href="full_report.php" style="font-size:13px;color:#888;margin-left:8px;">Reset</a>
    </form>

    <!-- KPI Cards -->
    <div class="kpi-row">
      <div class="kpi"><label>Total LRs</label>
        <h3><?= count($lrs) ?></h3>
      </div>
      <div class="kpi blue"><label>Total Freight</label>
        <h3>₹<?= number_format($tot_freight, 2) ?></h3>
      </div>
      <div class="kpi red"><label>Pending Balance</label>
        <h3>₹<?= number_format($tot_pending, 2) ?></h3>
      </div>
      <div class="kpi green"><label>Amount Collected</label>
        <h3>₹<?= number_format($tot_collected, 2) ?></h3>
      </div>
      <div class="kpi"><label>Trip Revenue</label>
        <h3>₹<?= number_format($tot_revenue, 2) ?></h3>
      </div>
      <div class="kpi orange"><label>Trip Expenses</label>
        <h3>₹<?= number_format($tot_expense, 2) ?></h3>
      </div>
      <div class="kpi <?= $tot_profit >= 0 ? 'green' : 'red' ?>"><label>Net Profit</label>
        <h3>₹<?= number_format($tot_profit, 2) ?></h3>
      </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs" id="rptTabs" role="tablist">
      <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#t1">📦 All LRs</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#t2">🏭 Consignor</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#t3">🏪 Consignee</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#t4">🚛 Lorry Trips</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#t5">⏳ Pending</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#t6">✅ Collected</a></li>
    </ul>

    <div class="tab-content" id="rptTabContent">

      <!-- TAB 1: All LRs -->
      <div class="tab-pane fade show active" id="t1">
        <div class="table-responsive mt-2">
          <table id="tbl1" class="table table-hover table-sm display nowrap" style="width:100%">
            <thead>
              <tr>
                <th>#</th>
                <th>Date</th>
                <th>LR No</th>
                <th>Consignor</th>
                <th>CR City</th>
                <th>CR Phone</th>
                <th>Consignee</th>
                <th>CE City</th>
                <th>CE Phone</th>
                <th>Weight</th>
                <th>Pay Type</th>
                <th>Status</th>
                <th>Invoice</th>
                <th>Lorry</th>
                <th>Route</th>
                <th class="money">Total (₹)</th>
                <th class="money">Pending (₹)</th>
                <th class="money">Collected (₹)</th>
                <th>Recv Date</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1;
              foreach ($lrs as $r):
                $pt = $r['pay_type'] == '1' ? '<span class="badge-topay">To Pay</span>' : '<span class="badge-paid">Paid</span>';
                $st = strtolower($r['delivery_status']);
                $sb = in_array($st, ['delivered']) ? '<span class="badge-delivered">Delivered</span>' : (in_array($st, ['ontransit', 'on transit']) ? '<span class="badge-ontransit">On Transit</span>' : '<span class="badge-booked">' . htmlspecialchars($r['delivery_status']) . '</span>');
                $route = $r['fromcity'] && $r['tocity'] ? htmlspecialchars($r['fromcity']) . ' → ' . htmlspecialchars($r['tocity']) : '-';
                $rd = $r['received_date'] && $r['received_date'] != '0000-00-00' ? date('d-m-Y', strtotime($r['received_date'])) : '-';
                ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><?= date('d-m-Y', strtotime($r['created_on'])) ?></td>
                  <td><strong><?= htmlspecialchars($r['lr_no']) ?></strong></td>
                  <td><?= htmlspecialchars($r['consignor'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($r['cr_city'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['cr_phone'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['consignee'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($r['ce_city'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['ce_phone'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['weight']) ?> kg</td>
                  <td><?= $pt ?></td>
                  <td><?= $sb ?></td>
                  <td><?= htmlspecialchars($r['invoice_no'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($r['lorry_no'] ?? '-') ?></td>
                  <td><?= $route ?></td>
                  <td class="money"><?= number_format(floatval($r['total']), 2) ?></td>
                  <td class="money" style="color:#e74c3c"><?= number_format(floatval($r['balance']), 2) ?></td>
                  <td class="money" style="color:#27ae60"><?= number_format(floatval($r['received_amount']), 2) ?></td>
                  <td><?= $rd ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- TAB 2: Consignor -->
      <div class="tab-pane fade" id="t2">
        <div class="table-responsive mt-2">
          <table id="tbl2" class="table table-hover table-sm display nowrap" style="width:100%">
            <thead>
              <tr>
                <th>#</th>
                <th>Consignor Name</th>
                <th>City</th>
                <th>Phone</th>
                <th>Total LRs</th>
                <th class="money">Total Freight (₹)</th>
                <th class="money">Pending (₹)</th>
                <th class="money">Collected (₹)</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1;
              foreach ($consignors as $r):
                $pend = floatval($r['pending']);
                $coll = floatval($r['collected']);
                $freq = floatval($r['total_freight']);
                ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><strong style="color:#4a148c"><?= htmlspecialchars($r['name'] ?? '—') ?></strong></td>
                  <td><?= htmlspecialchars($r['city'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($r['phone'] ?? '—') ?></td>
                  <td class="text-center"><span class="badge-count"><?= $r['total_lrs'] ?></span></td>
                  <td class="money"><?= number_format($freq, 2) ?></td>
                  <td class="money" style="color:#e74c3c"><?= number_format($pend, 2) ?></td>
                  <td class="money" style="color:#27ae60"><?= number_format($coll, 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- TAB 3: Consignee -->
      <div class="tab-pane fade" id="t3">
        <div class="table-responsive mt-2">
          <table id="tbl3" class="table table-hover table-sm display nowrap" style="width:100%">
            <thead>
              <tr>
                <th>#</th>
                <th>Consignee Name</th>
                <th>City</th>
                <th>Phone</th>
                <th>Total LRs</th>
                <th class="money">Total Freight (₹)</th>
                <th class="money">Pending (₹)</th>
                <th class="money">Collected (₹)</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1;
              foreach ($consignees as $r):
                $pend = floatval($r['pending']);
                $coll = floatval($r['collected']);
                $freq = floatval($r['total_freight']);
                ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><strong style="color:#4a148c"><?= htmlspecialchars($r['name'] ?? '—') ?></strong></td>
                  <td><?= htmlspecialchars($r['city'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($r['phone'] ?? '—') ?></td>
                  <td class="text-center"><span class="badge-count"><?= $r['total_lrs'] ?></span></td>
                  <td class="money"><?= number_format($freq, 2) ?></td>
                  <td class="money" style="color:#e74c3c"><?= number_format($pend, 2) ?></td>
                  <td class="money" style="color:#27ae60"><?= number_format($coll, 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- TAB 4: Lorry Trip Financials -->
      <div class="tab-pane fade" id="t4">
        <div class="table-responsive mt-2">
          <table id="tbl4" class="table table-hover table-sm display nowrap" style="width:100%">
            <thead>
              <tr>
                <th>#</th>
                <th>Date</th>
                <th>Invoice</th>
                <th>Lorry No</th>
                <th>Driver</th>
                <th>Route</th>
                <th>Status</th>
                <th class="money">Revenue (₹)</th>
                <th class="money">Advance (₹)</th>
                <th class="money">Toll (₹)</th>
                <th class="money">Diesel (₹)</th>
                <th class="money">Salary (₹)</th>
                <th class="money">Maint.(₹)</th>
                <th class="money">Others (₹)</th>
                <th class="money">Total Exp (₹)</th>
                <th class="money">Net Profit (₹)</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1;
              foreach ($trips as $r):
                $rev = floatval($r['revenue']);
                $exp = floatval($r['total_expense']);
                $prof = $rev - $exp;
                $route = htmlspecialchars($r['fromcity']) . ' → ' . htmlspecialchars($r['tocity']);
                $dt = $r['date'] && $r['date'] != '0000-00-00' ? date('d-m-Y', strtotime($r['date'])) : '-';
                $st = strtolower($r['status']);
                $sb = ($st == 'closed' || $st == 'close') ? '<span class="badge-closed">Closed</span>' : (($st == 'ontransit' || $st == 'on transit') ? '<span class="badge-ontransit">On Transit</span>' : '<span class="badge-booked">' . htmlspecialchars($r['status']) . '</span>');
                ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><?= $dt ?></td>
                  <td><strong style="color:#4a148c"><?= htmlspecialchars($r['invoice_no']) ?></strong></td>
                  <td><span
                      style="font-weight:700;color:#333;text-transform:uppercase"><?= htmlspecialchars($r['lorry_no']) ?></span>
                  </td>
                  <td><?= htmlspecialchars($r['driver_name']) ?></td>
                  <td><span class="route-arrow"><?= $route ?></span></td>
                  <td><?= $sb ?></td>
                  <td class="money"><span class="pill-blue">₹<?= number_format($rev, 2) ?></span></td>
                  <td class="money"><span
                      class="pill-orange">₹<?= number_format(floatval($r['advance_given']), 2) ?></span>
                  </td>
                  <td class="money"><?= number_format(floatval($r['toll_expense']), 2) ?></td>
                  <td class="money"><?= number_format(floatval($r['diesel_expense']), 2) ?></td>
                  <td class="money"><?= number_format(floatval($r['cleaner_driver_salary']), 2) ?></td>
                  <td class="money"><?= number_format(floatval($r['lorry_maintenance']), 2) ?></td>
                  <td class="money"><?= number_format(floatval($r['others']), 2) ?></td>
                  <td class="money"><span class="pill-red">₹<?= number_format($exp, 2) ?></span></td>
                  <td class="money"><span
                      class="<?= $prof >= 0 ? 'pill-green' : 'pill-red' ?>">₹<?= number_format($prof, 2) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- TAB 5: Pending -->
      <div class="tab-pane fade" id="t5">
        <div class="table-responsive mt-2">
          <table id="tbl5" class="table table-hover table-sm display nowrap" style="width:100%">
            <thead>
              <tr>
                <th>#</th>
                <th>Date</th>
                <th>LR No</th>
                <th>Consignor</th>
                <th>Consignee</th>
                <th>Invoice</th>
                <th>Lorry</th>
                <th>Route</th>
                <th class="money">Total (₹)</th>
                <th class="money">Pending (₹)</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1;
              foreach ($pending as $r):
                $route = $r['fromcity'] && $r['tocity'] ? htmlspecialchars($r['fromcity']) . ' → ' . htmlspecialchars($r['tocity']) : '-';
                ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><?= date('d-m-Y', strtotime($r['created_on'])) ?></td>
                  <td><strong style="color:#4a148c"><?= htmlspecialchars($r['lr_no']) ?></strong></td>
                  <td><?= htmlspecialchars($r['consignor'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($r['consignee'] ?? '—') ?></td>
                  <td><strong><?= htmlspecialchars($r['invoice_no'] ?? '-') ?></strong></td>
                  <td style="font-weight:700;text-transform:uppercase"><?= htmlspecialchars($r['lorry_no'] ?? '-') ?></td>
                  <td><span class="route-arrow"><?= $route ?></span></td>
                  <td class="money"><span class="pill-blue">₹<?= number_format(floatval($r['total']), 2) ?></span></td>
                  <td class="money"><span class="pill-red">₹<?= number_format(floatval($r['balance']), 2) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- TAB 6: Collected -->
      <div class="tab-pane fade" id="t6">
        <div class="table-responsive mt-2">
          <table id="tbl6" class="table table-hover table-sm display nowrap" style="width:100%">
            <thead>
              <tr>
                <th>#</th>
                <th>Booking Date</th>
                <th>LR No</th>
                <th>Consignor</th>
                <th>Consignee</th>
                <th>Invoice</th>
                <th>Lorry</th>
                <th>Route</th>
                <th class="money">Total (₹)</th>
                <th class="money">Collected (₹)</th>
                <th>Received Date</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1;
              foreach ($collected as $r):
                $rd = $r['received_date'] && $r['received_date'] != '0000-00-00' ? date('d-m-Y', strtotime($r['received_date'])) : '-';
                $route = $r['fromcity'] && $r['tocity'] ? htmlspecialchars($r['fromcity']) . ' → ' . htmlspecialchars($r['tocity']) : '-';
                ?>
                <tr>
                  <td><?= $i++ ?></td>
                  <td><?= date('d-m-Y', strtotime($r['created_on'])) ?></td>
                  <td><strong style="color:#4a148c"><?= htmlspecialchars($r['lr_no']) ?></strong></td>
                  <td><?= htmlspecialchars($r['consignor'] ?? '—') ?></td>
                  <td><?= htmlspecialchars($r['consignee'] ?? '—') ?></td>
                  <td><strong><?= htmlspecialchars($r['invoice_no'] ?? '-') ?></strong></td>
                  <td style="font-weight:700;text-transform:uppercase"><?= htmlspecialchars($r['lorry_no'] ?? '-') ?></td>
                  <td><span class="route-arrow"><?= $route ?></span></td>
                  <td class="money"><span class="pill-blue">₹<?= number_format(floatval($r['total']), 2) ?></span></td>
                  <td class="money"><span
                      class="pill-green">₹<?= number_format(floatval($r['received_amount']), 2) ?></span>
                  </td>
                  <td><?= $rd ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div><!-- end tab-content -->
  </div><!-- end container -->

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="css/bootstrap.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
  <script>
    $(function () {
      var btns = [
        { extend: 'excelHtml5', text: '📥 Excel', className: 'btn btn-success' },
        { extend: 'print', text: '🖨️ Print', className: 'btn btn-secondary', exportOptions: { stripHtml: true } }
      ];
      var common = {
        dom: "<'row mb-2'<'col-sm-6'B><'col-sm-6'f>>" +
          "<'row'<'col-sm-12'tr>>" +
          "<'row mt-2'<'col-sm-5'i><'col-sm-7'p>>",
        buttons: btns,
        pageLength: 25,
        scrollX: true,
        scrollCollapse: true,
        language: {
          search: 'Search:',
          info: 'Showing _START_–_END_ of _TOTAL_ entries',
          paginate: { previous: '‹', next: '›' }
        }
      };

      // Tab 1 is visible on load — initialize immediately
      $('#tbl1').DataTable(common);

      // Track which tabs have been initialized
      var initialized = { t1: true, t2: false, t3: false, t4: false, t5: false, t6: false };

      // Lazy-init: only initialize a table when its tab is first SHOWN (fully visible)
      $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var id = $(e.target).attr('href').replace('#', ''); // e.g. 't2'
        if (!initialized[id]) {
          $('#tbl' + id.replace('t', '')).DataTable(common);
          initialized[id] = true;
        } else {
          // Already initialized — just re-adjust columns
          var tbl = $.fn.dataTable.tables({ visible: true, api: true });
          tbl.columns.adjust();
        }
      });
    });
  </script>
</body>

</html>