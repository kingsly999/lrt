<?php
session_start();
require_once "Database/clsuser.php";
$obj = new user();
$conn = $obj->getConnection();
extract($_REQUEST);

// ---------------------------------------------------------------
// action = useraccount
// Called by totalrate() in ajax_data.php account / account2 views.
// Receives:  sum   (sum of editable rate inputs)
//            total (count * 5, pre-calculated)
// Returns:   the running total so the UI can display it.
// ---------------------------------------------------------------
if (isset($action) && $action === 'useraccount') {
	$sum = floatval($sum ?? 0);
	$total = floatval($total ?? 0);
	echo $sum + $total;
	exit;
}

// ---------------------------------------------------------------
// action = getlorrydet
// Legacy action — kept for backward compatibility.
// ---------------------------------------------------------------
if (isset($action) && $action === 'getlorrydet') {
	$id = intval($id ?? 0);

	$sq3 = mysqli_query(
		$conn,
		"SELECT ass.*, st.*, cd.client_name  AS consignorname,
                cd.client_address             AS consignoraddress,
                cdd.client_name              AS consigneename,
                cdd.client_address           AS consigneeaddress
         FROM assign_stock ass
         LEFT JOIN stock          st  ON st.id  = ass.stock_id
         LEFT JOIN client_details cd  ON cd.id  = st.consignor_id
         LEFT JOIN client_details cdd ON cdd.id = st.consignee_id
         WHERE st.stock_num = '$id'"
	);

	if (!$sq3 || mysqli_num_rows($sq3) === 0) {
		// No assigned stock for this LR — silently return nothing
		exit;
	}

	// Optional: output table of assigned stocks
	$am = 0;
	echo '<table class="table table-striped" style="width:80%">';
	echo '<tr><th>Stock #</th><th>Consignor</th><th>Consignee</th>'
		. '<th>Weight</th><th>E-Way #</th><th>Amount</th></tr>';

	while ($val = mysqli_fetch_assoc($sq3)) {
		$am += floatval($val['amount'] ?? 0);
		echo '<tr>'
			. '<td>' . htmlspecialchars($val['stock_num']) . '</td>'
			. '<td>' . htmlspecialchars($val['consignorname']) . '<br>'
			. htmlspecialchars($val['consignoraddress']) . '</td>'
			. '<td>' . htmlspecialchars($val['consigneename']) . '<br>'
			. htmlspecialchars($val['consigneeaddress']) . '</td>'
			. '<td>' . htmlspecialchars($val['weight']) . '</td>'
			. '<td>' . htmlspecialchars($val['eway_bill']) . '</td>'
			. '<td>' . htmlspecialchars($val['amount']) . '</td>'
			. '</tr>';
	}

	echo '<tr><td colspan="5">Total Amount</td><td><b>' . $am . '</b></td></tr>';
	echo '</table>';
	exit;
}

// ---------------------------------------------------------------
// action = assign_barcode_lr
// Called from assign_lr.php when an LR barcode is scanned
// ---------------------------------------------------------------
if (isset($action) && $action === 'assign_barcode_lr') {
	$lr_num = $id;
	$invoiceid = intval($invoiceid ?? 0);
	$code = $_SESSION['admincode'] ?? '';

	// 1. Find an UNASSIGNED internal stock ID using the printed LR stock_num (handles duplicate testing entries)
	$stmt = $conn->prepare("SELECT id FROM stock WHERE stock_num = ? AND code = ? AND id NOT IN (SELECT stock_id FROM assign_stock) LIMIT 1");
	$stmt->bind_param("ss", $lr_num, $code);
	$stmt->execute();
	$stock_row = $stmt->get_result()->fetch_assoc();

	if ($stock_row) {
		$stock_id = $stock_row['id'];

		// 2. Prevent duplicate assignments
		$chk = $conn->prepare("SELECT id FROM assign_stock WHERE stock_id = ? AND invoice_id = ?");
		$chk->bind_param("ii", $stock_id, $invoiceid);
		$chk->execute();
		if ($chk->get_result()->num_rows == 0) {

			// 3. Assign the Stock
			$ldate = date('Y-m-d');
			$lorry_id = 0;
			$ins = $conn->prepare("INSERT INTO assign_stock (stock_id, invoice_id, assigned_date, lorry_id) VALUES (?, ?, ?, ?)");
			$ins->bind_param("iisi", $stock_id, $invoiceid, $ldate, $lorry_id);
			$ins->execute();

			// 4. Update Stock status to ontransit
			$up = $conn->prepare("UPDATE stock SET delivery_status = 'ontransit' WHERE id = ?");
			$up->bind_param("i", $stock_id);
			$up->execute();

			// 5. Insert ORDER_CONFIRMED Tracking Event
			$admin_id = $_SESSION['adminid'] ?? 1;
			$location = "Booking Office";
			$tracking_stmt = $conn->prepare("INSERT INTO tracking_events (lr_number, event_type, location_name, scanned_by) VALUES (?, 'ORDER_CONFIRMED', ?, ?)");
			$tracking_stmt->bind_param("ssi", $lr_num, $location, $admin_id);
			$tracking_stmt->execute();

			echo "Success";
		} else {
			echo "Already assigned";
		}
	} else {
		echo "LR not found in system";
	}
	exit;
}
