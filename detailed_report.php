<?php
require_once "header.php";
$obj = new user();
$conn = $obj->getConnection();

// Check if user is logged in
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// Handle Date Filters (Default to last 30 days)
$from_date = isset($_POST['from_date']) ? $_POST['from_date'] : date('Y-m-d', strtotime('-30 days'));
// Default to tomorrow to catch future-dated entries
$to_date = isset($_POST['to_date']) ? $_POST['to_date'] : date('Y-m-d', strtotime('+1 day'));

// ==========================================
// QUERY 1: ALL LRs (Stock Table)
// ==========================================
$sql1 = "SELECT 
            s.id as stock_id, s.stock_num, s.code as stock_code, s.created_on as booking_date, 
            s.desc_no_of_items, s.weight, s.amount, s.total, s.balance, s.received_amount, s.received_date, s.delivery_status,
            c1.client_name as consignor_name, c2.client_name as consignee_name,
            i.invoice_no, i.lorry_no
        FROM stock s
        LEFT JOIN client_details c1 ON s.consignor_id = c1.id
        LEFT JOIN client_details c2 ON s.consignee_id = c2.id
        LEFT JOIN assign_stock a ON s.id = a.stock_id
        LEFT JOIN add_invoice i ON a.invoice_id = i.id
        WHERE s.created_on >= '$from_date' AND s.created_on <= '$to_date'
        ORDER BY s.created_on DESC, s.id DESC";
$result1 = mysqli_query($conn, $sql1);

$tab1_html = ""; // Overall LR
$tab3_html = ""; // Pending Amounts
$tab4_html = ""; // Collected Amounts

$overall_total_freight = 0;
$overall_total_pending = 0;
$overall_total_collected = 0;

if ($result1 && mysqli_num_rows($result1) > 0) {
    $sno1 = 1; $sno3 = 1; $sno4 = 1;
    while ($row = mysqli_fetch_assoc($result1)) {
        $lr_no = $row['stock_code'] . $row['stock_num'];
        $booking_date = ($row['booking_date'] && $row['booking_date'] != '0000-00-00') ? date('d-m-Y', strtotime($row['booking_date'])) : '';
        $consignor = !empty($row['consignor_name']) ? $row['consignor_name'] : 'Cash / Walk-in';
        $consignee = !empty($row['consignee_name']) ? $row['consignee_name'] : 'Cash / Walk-in';
        $invoice_str = $row['invoice_no'] ? $row['invoice_no'] : '-';
        $lorry_str = $row['lorry_no'] ? $row['lorry_no'] : '-';
        
        $total_amt = floatval($row['total']);
        $pending_amt = floatval($row['balance']);
        $collected_amt = floatval($row['received_amount']);

        $overall_total_freight += $total_amt;
        
        // --- TAB 1: Overall LR HTML ---
        $tab1_html .= "<tr>
            <td>{$sno1}</td>
            <td>{$booking_date}</td>
            <td><strong>{$lr_no}</strong></td>
            <td>{$consignor}</td>
            <td>{$consignee}</td>
            <td>{$row['delivery_status']}</td>
            <td>{$invoice_str}</td>
            <td>{$lorry_str}</td>
            <td class='money'>" . number_format($total_amt, 2) . "</td>
        </tr>";
        $sno1++;

        // --- TAB 3: Pending Amounts HTML ---
        if ($pending_amt > 0) {
            $overall_total_pending += $pending_amt;
            $tab3_html .= "<tr>
                <td>{$sno3}</td>
                <td>{$booking_date}</td>
                <td><strong>{$lr_no}</strong></td>
                <td>{$consignor}</td>
                <td>{$consignee}</td>
                <td class='money'>" . number_format($total_amt, 2) . "</td>
                <td class='money' style='color:#dc3545; font-weight:bold;'>" . number_format($pending_amt, 2) . "</td>
            </tr>";
            $sno3++;
        }

        // --- TAB 4: Collected Amounts HTML ---
        if ($collected_amt > 0) {
            $overall_total_collected += $collected_amt;
            $recv_date = ($row['received_date'] && $row['received_date'] != '0000-00-00') ? date('d-m-Y', strtotime($row['received_date'])) : '-';
            $tab4_html .= "<tr>
                <td>{$sno4}</td>
                <td>{$booking_date}</td>
                <td><strong>{$lr_no}</strong></td>
                <td>{$consignor}</td>
                <td>{$consignee}</td>
                <td class='money'>" . number_format($total_amt, 2) . "</td>
                <td class='money' style='color:#28a745; font-weight:bold;'>" . number_format($collected_amt, 2) . "</td>
                <td>{$recv_date}</td>
            </tr>";
            $sno4++;
        }
    }
}

// ==========================================
// QUERY 2: Financial Trips (Invoice Table)
// ==========================================
$sql2 = "SELECT 
            i.id as invoice_id, i.invoice_no, i.date as trip_date, i.lorry_no, i.fromcity, i.tocity, i.status as invoice_status,
            IFNULL((SELECT SUM(CAST(st.total AS DECIMAL(10,2))) FROM assign_stock a JOIN stock st ON a.stock_id = st.id WHERE a.invoice_id = i.id), 0) as total_revenue,
            cl.advance_given as cl_advance, cl.lorry_freight as cl_freight, cl.return_freight, cl.toll_expense, cl.diesel_expense, cl.cleaner_driver_salary, cl.lorry_maintenance, cl.others,
            i.advance_given as i_advance, i.freight_charges as i_freight
        FROM add_invoice i
        LEFT JOIN close_lorry cl ON i.id = cl.invoice_id
        WHERE i.date >= '$from_date' AND i.date <= '$to_date'
        ORDER BY i.date DESC, i.id DESC";
$result2 = mysqli_query($conn, $sql2);

$tab2_html = ""; // Financial Trips
$grand_revenue = 0;
$grand_expense = 0;
$grand_profit = 0;

if ($result2 && mysqli_num_rows($result2) > 0) {
    $sno2 = 1;
    while ($row = mysqli_fetch_assoc($result2)) {
        $revenue = floatval($row['total_revenue']);
        $expense_advance = floatval($row['cl_advance'] ?? $row['i_advance']);
        $expense_freight = floatval($row['cl_freight'] ?? $row['i_freight']);
        $toll = floatval($row['toll_expense']);
        $diesel = floatval($row['diesel_expense']);
        $salary = floatval($row['cleaner_driver_salary']);
        $maint = floatval($row['lorry_maintenance']);
        $others = floatval($row['others']);
        $return_freight = floatval($row['return_freight']);

        $total_expense = $expense_advance + $expense_freight + $toll + $diesel + $salary + $maint + $others + $return_freight;
        $net_profit = $revenue - $total_expense;

        // SKIP COMPLETELY EMPTY GHOST TRIPS
        if ($revenue == 0 && $total_expense == 0) {
            continue;
        }

        $grand_revenue += $revenue;
        $grand_expense += $total_expense;
        $grand_profit += $net_profit;

        $trip_date = ($row['trip_date'] && $row['trip_date'] != '0000-00-00') ? date('d-m-Y', strtotime($row['trip_date'])) : '';
        $route = $row['fromcity'] . " to " . $row['tocity'];
        $profit_class = ($net_profit >= 0) ? 'profit-positive' : 'profit-negative';

        $tab2_html .= "<tr>
            <td>{$sno2}</td>
            <td>{$trip_date}</td>
            <td><strong>{$row['invoice_no']}</strong></td>
            <td>" . ($row['lorry_no'] ? $row['lorry_no'] : '-') . "</td>
            <td>{$route}</td>
            <td>{$row['invoice_status']}</td>
            <td class='money'>" . number_format($revenue, 2) . "</td>
            <td class='money'>" . number_format($total_expense, 2) . "</td>
            <td class='money {$profit_class}'>" . number_format($net_profit, 2) . "</td>
        </tr>";
        $sno2++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Comprehensive Reports Dashboard</title>
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">
    
    <style>
        .report-container {
            width: 98%;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .report-title {
            color: #663399;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .nav-tabs .nav-link {
            color: #666;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            color: #663399;
            font-weight: bold;
            border-bottom: 3px solid #663399;
        }
        .tab-content {
            padding-top: 20px;
        }
        table.dataTable thead th {
            background-color: #663399;
            color: white;
            font-size: 13px;
        }
        table.dataTable tbody td {
            font-size: 13px;
            vertical-align: middle;
        }
        .dt-buttons .dt-button {
            background-color: #663399 !important;
            color: white !important;
            border: none !important;
            border-radius: 4px !important;
            padding: 5px 15px !important;
            margin-bottom: 15px;
        }
        .dt-buttons .dt-button:hover {
            background-color: #52277d !important;
        }
        .filter-form {
            background: #f9f9f9;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #eee;
            display: flex;
            align-items: center;
        }
        .filter-form form {
            margin: 0;
            display: flex;
            align-items: center;
        }
        .money {
            text-align: right;
            font-weight: 500;
        }
        .profit-positive { color: #155724; font-weight: bold; }
        .profit-negative { color: #721c24; font-weight: bold; }
        .summary-cards {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        .summary-card {
            flex: 1;
            background: #f8f9fa;
            border-left: 4px solid #663399;
            padding: 15px;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .summary-card h4 { margin: 0 0 10px 0; font-size: 14px; color: #666; }
        .summary-card h2 { margin: 0; font-size: 24px; color: #333; }
        .sc-revenue { border-left-color: #007bff; }
        .sc-expense { border-left-color: #dc3545; }
        .sc-profit { border-left-color: #28a745; }
    </style>
</head>
<body>

<div class="report-container">
    <h3 class="report-title">Reports Dashboard</h3>
    
    <div class="filter-form">
        <form method="post" action="">
            <label style="margin-bottom:0;"><strong>From Date:</strong></label>
            <input type="date" name="from_date" value="<?php echo date('Y-m-d', strtotime($from_date)); ?>" style="padding:5px; margin-left:10px; margin-right:20px;" required>
            
            <label style="margin-bottom:0;"><strong>To Date:</strong></label>
            <input type="date" name="to_date" value="<?php echo date('Y-m-d', strtotime($to_date)); ?>" style="padding:5px; margin-left:10px; margin-right:20px;" required>
            
            <button type="submit" class="btn btn-success" style="background-color:#663399; color:white; border:none; padding:6px 20px; border-radius:4px;">Filter Dates</button>
        </form>
    </div>

    <!-- Nav Tabs -->
    <ul class="nav nav-tabs" id="reportTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="tab1-tab" data-toggle="tab" href="#tab1" role="tab">Overall LR Report</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab2-tab" data-toggle="tab" href="#tab2" role="tab">Lorry Trip Financials</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab3-tab" data-toggle="tab" href="#tab3" role="tab">Pending Amounts</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab4-tab" data-toggle="tab" href="#tab4" role="tab">Amount Collected</a>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="reportTabsContent">
        
        <!-- TAB 1: Overall LR Report -->
        <div class="tab-pane fade show active" id="tab1" role="tabpanel">
            <div class="summary-cards">
                <div class="summary-card" style="border-left-color: #17a2b8;">
                    <h4>Total Freight Value (Current View)</h4>
                    <h2>₹<?php echo number_format($overall_total_freight, 2); ?></h2>
                </div>
            </div>
            <div class="table-responsive">
                <table id="table1" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Date</th>
                            <th>LR No</th>
                            <th>Consignor</th>
                            <th>Consignee</th>
                            <th>LR Status</th>
                            <th>Invoice No</th>
                            <th>Lorry No</th>
                            <th class="money">Total Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $tab1_html; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: Lorry Trip Financials -->
        <div class="tab-pane fade" id="tab2" role="tabpanel">
            <div class="summary-cards">
                <div class="summary-card sc-revenue">
                    <h4>Total Revenue</h4>
                    <h2>₹<?php echo number_format($grand_revenue, 2); ?></h2>
                </div>
                <div class="summary-card sc-expense">
                    <h4>Total Expenses</h4>
                    <h2>₹<?php echo number_format($grand_expense, 2); ?></h2>
                </div>
                <div class="summary-card sc-profit">
                    <h4>Net Profit</h4>
                    <h2 class="<?php echo ($grand_profit < 0) ? 'profit-negative' : 'profit-positive'; ?>">₹<?php echo number_format($grand_profit, 2); ?></h2>
                </div>
            </div>
            <div class="table-responsive">
                <table id="table2" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Trip Date</th>
                            <th>Invoice No</th>
                            <th>Lorry No</th>
                            <th>Route</th>
                            <th>Status</th>
                            <th class="money">Revenue (₹)</th>
                            <th class="money">Total Expense (₹)</th>
                            <th class="money">Net Profit (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $tab2_html; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: Pending Amounts -->
        <div class="tab-pane fade" id="tab3" role="tabpanel">
            <div class="summary-cards">
                <div class="summary-card sc-expense">
                    <h4>Total Pending Balance</h4>
                    <h2>₹<?php echo number_format($overall_total_pending, 2); ?></h2>
                </div>
            </div>
            <div class="table-responsive">
                <table id="table3" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Date</th>
                            <th>LR No</th>
                            <th>Consignor</th>
                            <th>Consignee</th>
                            <th class="money">Total Amount (₹)</th>
                            <th class="money">Pending Balance (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $tab3_html; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 4: Collected Amounts -->
        <div class="tab-pane fade" id="tab4" role="tabpanel">
            <div class="summary-cards">
                <div class="summary-card sc-profit">
                    <h4>Total Amount Collected</h4>
                    <h2>₹<?php echo number_format($overall_total_collected, 2); ?></h2>
                </div>
            </div>
            <div class="table-responsive">
                <table id="table4" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Date</th>
                            <th>LR No</th>
                            <th>Consignor</th>
                            <th>Consignee</th>
                            <th class="money">Total Amount (₹)</th>
                            <th class="money">Collected Amount (₹)</th>
                            <th>Received Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $tab4_html; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTables for each tab
    var dtConfig = {
        dom: 'Bfrtip',
        pageLength: 50,
        buttons: [
            { extend: 'excelHtml5', title: 'LRT_Report_' + new Date().toISOString().slice(0,10) },
            { extend: 'print', title: 'LRT Operations Report' }
        ],
        language: { search: "Search Records:" }
    };

    $('#table1').DataTable($.extend(true, {}, dtConfig));
    $('#table2').DataTable($.extend(true, {}, dtConfig));
    $('#table3').DataTable($.extend(true, {}, dtConfig));
    $('#table4').DataTable($.extend(true, {}, dtConfig));
    
    // Fix DataTables header alignment on tab change
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
    });
});
</script>

</body>
</html>
