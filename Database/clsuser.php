<?php
require_once "clsdatabase.php";
class user extends database
{

    protected $conn;

    function __construct()
    {
        date_default_timezone_set('Asia/Kolkata');
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function getConnection()
    {
        return $this->conn;
    }

    function admin()
    {
        // Start session if not already started
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Sanitize input to prevent SQL injection
        $username = mysqli_real_escape_string($this->conn, $_POST['username']);
        $password = mysqli_real_escape_string($this->conn, $_POST['password']);

        // Use prepared statement for better security
        $stmt = mysqli_prepare($this->conn, "SELECT * FROM admin WHERE username = ? AND password = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $sqlno = mysqli_num_rows($result);

        if ($sqlno == 0) {
            echo "<script>window.location='index.php?log=err';</script>";
            exit;
        } else {
            $sqlfetch = mysqli_fetch_assoc($result);

            // Set session variables
            $_SESSION['adminid'] = $sqlfetch['id'];
            $_SESSION['admincode'] = $sqlfetch['code'];
            $_SESSION['admin'] = $username;
            $_SESSION['type'] = $sqlfetch['type'];
            $_SESSION['company_address'] = $sqlfetch['company_address'];
            $_SESSION['company_phone'] = $sqlfetch['company_phone'];

            // Redirect based on user type
            if ($sqlfetch['type'] == 1) {
                echo "<script>window.location='superadmin.php';</script>";
            } elseif ($sqlfetch['type'] == 2) {
                echo "<script>window.location='assign-stock.php';</script>";
            } elseif ($sqlfetch['type'] == 4) {
                echo "<script>window.location='dashboard.php';</script>";
            } else {
                echo "<script>window.location='update-status.php';</script>";
            }
            exit;
        }

        mysqli_stmt_close($stmt);
    }
    function addlorry()
    {
        extract($_REQUEST);

        $dateformatchange = str_replace("/", "-", $date);
        $ldate = date('Y-m-d', strtotime($dateformatchange));
        $arr_date = date('Y-m-d', strtotime($ldate . '+ 1 day'));

        $code = $_SESSION['admincode'];
        $arr_code = "";

        switch ($to_lo) {
            case "Trichy":
                $arr_code = 'TPJ';
                break;
        }

        $stmt = $this->conn->prepare("
        INSERT INTO lorry_details(lorry_no, driver_name, driver_phone, created_on, `from`, `to`, code, arr_code, arr_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
        $stmt->bind_param("sssssssss", $lorryno, $drivername, $driverno, $ldate, $from_lo, $to_lo, $code, $arr_code, $arr_date);
        $stmt->execute();

        echo "<script>window.location='add-lorry.php?add=suc';</script>";
    }

    function addinvoice()
    {
        //extract($_REQUEST);
        $driver_name = $_REQUEST['driver_name'] ?? '';
        $phone = $_REQUEST['phone'] ?? '';
        $from_city = $_REQUEST['from_city'] ?? '';
        $to_city = $_REQUEST['to_city'] ?? '';
        $lorryno = $_REQUEST['lorryno'] ?? '';
        $status = $_REQUEST['status'] ?? 0;
        $date = $_REQUEST['date'] ?? '';

        // Server-side guard: to_city must be selected
        if (empty($to_city) || $to_city === '0') {
            echo "<script>alert('Please select a destination city (To).'); window.history.back();</script>";
            exit;
        }

        $dateformatchange = str_replace("/", "-", $date);
        $ldate = date('Y-m-d', strtotime($dateformatchange));
        $code = $_SESSION['admincode'];

        // city_details — 1. Get city_details id for the chosen To city
        $stmt = $this->conn->prepare("SELECT id FROM city_details WHERE city = ?");
        $stmt->bind_param("s", $to_city);
        $stmt->execute();
        $city = $stmt->get_result()->fetch_assoc();
        if (!$city) {
            echo "<script>alert('Selected city \"$to_city\" not found in database. Please contact admin.'); window.history.back();</script>";
            exit;
        }
        $cityid = $city['id'];

        // city 2. Get matching city.main_city (1,2,3)
        // Check both: city IS the main city, OR city is in sub_city list
        $stmt = $this->conn->prepare(
            "SELECT main_city FROM city
             WHERE main_city = ? OR FIND_IN_SET(?, sub_city)
             LIMIT 1"
        );
        $stmt->bind_param("ii", $cityid, $cityid);
        $stmt->execute();
        $city1 = $stmt->get_result()->fetch_assoc();

        $cid = $city1 ? $city1['main_city'] : 0;

        // get last invoice
        $result = $this->conn->query("SELECT invoice_no FROM add_invoice ORDER BY invoice_no DESC LIMIT 1");
        $invono = ($result->num_rows == 0) ? 1001 : ($result->fetch_assoc()['invoice_no'] + 1);

        // we MUST insert values for all those fields
        $advance_given = "";
        $freight_charges = "";
        $forward_freight = "";
        $deposited_to_bank = "";
        $actual_deposit = 0;
        $bank_date = "1970-01-01";   // since NOT NULL date
        $to_pay = "";
        $freight_balance = 0;
        $bank_expense = "";
        $description = "";
        $status = "Open"; // REQUIRED for new invoices
        $update_flag = 1; // required field

        // 4. Insert invoice
        $stmt = $this->conn->prepare("
    INSERT INTO add_invoice (
        invoice_no, fromcity, tocity, lorry_no, driver_name,
        driver_phone, date, code, advance_given, freight_charges,
        forward_freight, city_id, status, deposited_to_bank,
        actual_deposit, bank_date, to_pay, freight_balance,
        bank_expense, description, update_flag
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
   ");
        //   $stmt = $this->conn->prepare("
        //     INSERT INTO add_invoice(
        //         invoice_no, lorry_no, driver_name, driver_phone, date,
        //         fromcity, tocity, code, city_id, status,
        //         advance_given, freight_charges, forward_freight,
        //         deposited_to_bank, actual_deposit, bank_date,
        //         to_pay, freight_balance, bank_expense, description
        //     )
        //     VALUES (?,?,?,?,?,?,?,?,?,?,
        //         ?,?,?,?,?,?,?,?,?)
        // ");
        // $stmt = $this->conn->prepare("
        //     INSERT INTO add_invoice(invoice_no, lorry_no, driver_name, driver_phone, date, fromcity, tocity, code, city_id, status)
        //     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Open') ");

        // $stmt->bind_param("isssssssi", $invono, $lorryno, $driver_name, $phone, $ldate, $from_city, $to_city, $code, $cid);

        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        $stmt->bind_param(
            "isssssssssiissssssssi",

            $invono,
            $from_city,
            $to_city,
            $lorryno,
            $driver_name,
            $phone,
            $ldate,
            $code,
            $advance_given,
            $freight_charges,
            $forward_freight,
            $cid,
            $status,
            $deposited_to_bank,
            $actual_deposit,
            $bank_date,
            $to_pay,
            $freight_balance,
            $bank_expense,
            $description,
            $update_flag


            //   $invoice_no, $from_city, $to_city, $lorry_no, $driver_name,
            //   $driver_phone, $date, $code, $advance_given, $freight_charges,
            //   $forward_freight, $city_id, $status, $deposited_to_bank,
            // usually 0

            // $invono, $lorryno, $driver_name, $phone, $ldate,
            // $from_city, $to_city, $code, $cid, $status,
            // $advance_given, $freight_charges, $forward_freight,
            // $deposited_to_bank, $actual_deposit, $bank_date,
            // $to_pay, $freight_balance, $bank_expense, $description
        );
        if (!$stmt->execute()) {
            die("Insert error: " . $stmt->error);
        }

        echo "<script>window.location='add-invoice.php?add=suc';</script>";

        //     $stmt->execute();

        //     echo "<script>window.location='add-invoice.php?add=suc';</script>";
    }

    function addinvoicee($inno)
    {
        extract($_REQUEST);

        $stmt = $this->conn->prepare("
        UPDATE add_invoice 
        SET advance_given=?, freight_charges=?, forward_freight=?, to_pay=?, freight_balance=? 
        WHERE invoice_no=?
    ");
        $stmt->bind_param("dddddi", $adv_given, $fcharges, $forwardfreight, $to_pay, $freight_balance, $inno);
        $stmt->execute();

        echo "<script>window.location='print_invoice.php?ino=$inno';</script>";
    }

    public function updateinvoice($id)
    {
        // Extract request variables safely
        $driver_name = $_REQUEST['driver_name'] ?? '';
        $phone = $_REQUEST['phone'] ?? '';
        $from_city = $_REQUEST['from_city'] ?? '';
        $to_city = $_REQUEST['to_city'] ?? '';
        $lorryno = $_REQUEST['lorryno'] ?? '';
        $date = $_REQUEST['date'] ?? '';
        $status = $_REQUEST['status'] ?? '';

        // Convert date format
        $dateformatchange = str_replace("/", "-", $date);
        $dat = date('Y-m-d', strtotime($dateformatchange));

        // Get city ID
        $stmt = $this->conn->prepare("SELECT * FROM city_details WHERE city = ?");
        $stmt->bind_param("s", $to_city);
        $stmt->execute();
        $result = $stmt->get_result();
        $city = $result->fetch_assoc();
        $cityid = $city['id'] ?? 0;
        $stmt->close();

        // Get main city
        $stmt = $this->conn->prepare("SELECT * FROM city WHERE main_city = ?");
        $stmt->bind_param("i", $cityid);
        $stmt->execute();
        $result = $stmt->get_result();
        $city1 = $result->fetch_assoc();
        $cid = $city1['main_city'] ?? 0;
        $stmt->close();

        // Update invoice
        $stmt = $this->conn->prepare("
        UPDATE add_invoice 
        SET driver_name = ?, driver_phone = ?, `fromcity` = ?, `tocity` = ?, lorry_no = ?, date = ?, city_id = ?, status = ?, update_flag = 0 
        WHERE invoice_no = ?
    ");
        $stmt->bind_param("ssssssiss", $driver_name, $phone, $from_city, $to_city, $lorryno, $dat, $cid, $status, $id);
        $stmt->execute();
        $stmt->close();

        // Redirect
        echo "<script>window.location='add-invoice.php';</script>";
        exit;
    }

    // ---------- invoice list for logged-in admin (Open) ----------
    function deleteInvoice($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM add_invoice WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    function setInvoiceOnTransit($id, $advance_given, $freight)
    {
        // 1. Update invoice status
        $stmt = $this->conn->prepare("UPDATE add_invoice SET status = 'Ontransit', advance_given = ?, freight_charges = ? WHERE id = ?");
        $stmt->bind_param("ssi", $advance_given, $freight, $id);
        $stmt->execute();

        // 2. Fetch all LRs in this Invoice along with route info
        $stmt = $this->conn->prepare("
            SELECT CONCAT(s.code, s.stock_num) AS full_lr, i.fromcity, i.tocity 
            FROM assign_stock a 
            INNER JOIN stock s ON a.stock_id = s.id 
            INNER JOIN add_invoice i ON a.invoice_id = i.id 
            WHERE a.invoice_id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $assigned_lrs = $result->fetch_all(MYSQLI_ASSOC);

        // 3. Batch Insert `IN_TRANSIT` tracking events
        if (!empty($assigned_lrs)) {
            $admin_id = $_SESSION['adminid'] ?? 1;
            $insert_sql = "INSERT INTO tracking_events (lr_number, event_type, location_name, scanned_by) VALUES (?, 'IN_TRANSIT', ?, ?)";
            $insert_stmt = $this->conn->prepare($insert_sql);
            
            foreach ($assigned_lrs as $lr) {
                $location = "Enroute: " . $lr['fromcity'] . " to " . $lr['tocity'];
                $insert_stmt->bind_param("ssi", $lr['full_lr'], $location, $admin_id);
                $insert_stmt->execute();
            }
        }
    }

    function getinvoicedetails()
    {
        $date = date('Y-m-d', time());
        $code = $_SESSION['admincode'];

        $sql = "SELECT * FROM add_invoice WHERE code = ? AND status = 'Open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result; // mysqli_result
    }

    // ---------- today's admin invoices ----------
    function getadmininvoicedetails()
    {
        $date = date('Y-m-d', time());

        $sql = "SELECT * FROM add_invoice WHERE date = ? AND status = 'Open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // ---------- transit invoices for current admin ----------
    function gettransitinvoicedetails()
    {
        $date = date('Y-m-d', time());
        $code = $_SESSION['admincode'];

        $sql = "SELECT DISTINCT ad.*, cl.lorry_status 
            FROM add_invoice ad 
            JOIN close_lorry cl ON ad.id = cl.invoice_id 
            WHERE ad.code = ? AND ad.status = 'Ontransit'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // ---------- transit invoices (close) ----------
    function gettransitinvoicedetailsclose()
    {
        $date = date('Y-m-d', time());
        $code = $_SESSION['admincode'];

        $sql = "SELECT DISTINCT ad.*, cl.lorry_status 
            FROM add_invoice ad 
            JOIN close_lorry cl ON ad.id = cl.invoice_id 
            WHERE ad.code = ? AND cl.lorry_status = 'Open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // ---------- admin transit invoice details for today ----------
    function getadmintransitinvoicedetails()
    {
        $date = date('Y-m-d', time());

        $sql = "SELECT * FROM add_invoice WHERE date = ? AND (status = 'Ontransit' OR status = 'Closed')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // ---------- select close_lorry rows by invoice id ----------
    function select_closed_lorry($id)
    {
        $sql = "SELECT * FROM close_lorry WHERE invoice_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // ---------- select invoice by id ----------
    function select_invoice_date($id)
    {
        $sql = "SELECT * FROM add_invoice WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // ---------- get invoice list for today (used previously) ----------
    function getinvoicestock()
    {
        $date = date('Y-m-d', time());
        $code = $_SESSION['admincode'];

        $sql = "SELECT * FROM add_invoice WHERE code = ? AND date = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $code, $date);
        $stmt->execute();
        $res = $stmt->get_result();

        $sts = [];
        while ($row = $res->fetch_assoc()) {
            $index = $row['id'];
            $sts[$index] = $row['lorry_no'] . "-" . $row['tocity'];
        }
        return $sts; // associative array
    }

    // ---------- get invoices by posted date ----------
    function getinvoicebydate($date)
    {
        // Accepts $date as argument (string with / or -)
        $dateformatchange = str_replace("/", "-", $date);
        $date_formatted = date('Y-m-d', strtotime($dateformatchange));

        $sql = "SELECT * FROM add_invoice WHERE date = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $date_formatted);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // ---------- select invoice by invoice_no ----------
    function select_invoice_details($id)
    {
        $sql = "SELECT * FROM add_invoice WHERE invoice_no = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // ---------- select invoice by id ----------
    function select_invoice_details_id($id)
    {
        $sql = "SELECT * FROM add_invoice WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // ---------- helper queries for travel table ----------
    function getlno()
    {
        $sql = "SELECT * FROM travel WHERE `type` = '1'";
        $result = $this->conn->query($sql);
        return $result;
    }
    function getdeli()
    {
        $sql = "SELECT * FROM stock";
        $result = $this->conn->query($sql);
        return $result;
    }
    function getname()
    {
        $sql = "SELECT * FROM travel WHERE `type` = '2'";
        $result = $this->conn->query($sql);
        return $result;
    }
    function getphone()
    {
        $sql = "SELECT * FROM travel WHERE `type` = '3'";
        $result = $this->conn->query($sql);
        return $result;
    }

    // ---------- add stock ----------
    function addstock()
    {
        extract($_REQUEST);
        $dateformatchange = str_replace("/", "-", $date);
        $ldate = date('Y-m-d', strtotime($dateformatchange));
        $desc_no_items = implode("~~~~", $itemno);
        $desc_names = implode("~~~~", $itemdesc);
        $code = $_SESSION['admincode'];

        // get consignee details
        $stmt = $this->conn->prepare("SELECT * FROM client_details WHERE id = ?");
        $stmt->bind_param("i", $consignee_user);
        $stmt->execute();
        $sqlfetch = $stmt->get_result()->fetch_assoc();

        $safe_amount = isset($amount) ? $amount : 0;
        if ($code == 'TVS' || $code == 'FIN' || (isset($sqlfetch['client_city']) && $sqlfetch['client_city'] == 'Pudukkottai') || $paytype == '3') {
            $amounts = $safe_amount + 0;
        } else {
            $amounts = $safe_amount + 0;
        }

        $itemdesc_str = implode("~~~~", $itemdesc);
        $itemno_str = implode("~~~~", $itemno);
        $rate_str = implode("~~~~", $rate);

        // get max stock_num
        $stmt = $this->conn->prepare("SELECT MAX(stock_num) AS snum FROM stock WHERE code = ?");
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row['snum'] != '') {
            $stocknumfromdb = $row['snum'] + 1;
        } else {
            $stocknumfromdb = 1;
        }

        $billing_text = 0;
        if (isset($_POST["billing_for"]) && $_POST["billing_for"] == 'consignor') {
            $billing_text = 1;
        } else if (isset($_POST["billing_for"]) && $_POST["billing_for"] == 'consignee') {
            $billing_text = 2;
        }

        // Determine initial balance and received_amount based on pay type
        // pay_type=1 means "To Pay" (customer pays at delivery) → balance = total
        // pay_type=2 means "Paid" (prepaid) → balance = 0, received_amount = total
        $initial_balance = ($paytype == '1') ? $total : 0;
        $initial_received = ($paytype == '2') ? $total : 0;

        // Insert stock (prepared statement)
        $sql = "INSERT INTO stock (stock_num, desc_no_of_items, desc_names, consignor_id, consignee_id, eway_bill, weight, delivery_type, pay_type, created_on, code, additional_charges, total, rate, delivery_status, private_mark, billing_for, amount, balance, received_date, received_amount, comment, delivery_date, delivered_to, delete_reason)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Booked', ?, ?, ?, ?, NULL, ?, '', NULL, '', '')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "issiissssssssssssdd",
            $stocknumfromdb,
            $itemno_str,
            $itemdesc_str,
            $consignor_user,
            $consignee_user,
            $ewayno,
            $weight,
            $deliverytype,
            $paytype,
            $ldate,
            $code,
            $additional,
            $total,
            $rate_str,
            $private,
            $billing_text,
            $amounts,
            $initial_balance,
            $initial_received
        );
        // Note: bind_param types guessed; ensure they match your schema (change types if needed).
        $stmt->execute();

        // **REAL-TIME TRACKING: Insert Initial Order Confirmed Event**
        // We get the admin id from session if available
        $scanned_by = isset($_SESSION['adminid']) ? $_SESSION['adminid'] : 0;
        $insert_tracking = "INSERT INTO tracking_events (lr_number, event_type, location_name, scanned_by) 
                            VALUES (?, 'ORDER_PLACED', 'Booking Office', ?)";
        $stmt_track = $this->conn->prepare($insert_tracking);
        // Prefix code to match full LR number representation (e.g., 'CBE100')
        $full_lr = $code . $stocknumfromdb;
        $stmt_track->bind_param("si", $full_lr, $scanned_by);
        $stmt_track->execute();

        // Open print in new window (same behavior as original)
        echo "<script>var url='print-stock.php?lrno=" . $stocknumfromdb . "';window.open(url, '_blank');</script>";
    }

    // ---------- redirect printpage ----------
    function printpage($stocknumfromdb)
    {
        echo "<script>window.location='print-stock.php?lrno=" . $stocknumfromdb . "'; target = '_blank';</script>";
    }

    // ---------- update stock ----------
    function updatestock($lrno, $code)
    {
        extract($_REQUEST);

        // Guard: edit-stock.php does not post 'amount' — default to 0 to satisfy NOT NULL
        $amount = isset($amount) ? floatval($amount) : 0;
        $total = isset($total) ? floatval($total) : 0;
        $additional = isset($additional) ? floatval($additional) : 0;
        $consignor_user = isset($consignor_user) ? intval($consignor_user) : 0;
        $consignee_user = isset($consignee_user) ? intval($consignee_user) : 0;
        $ewayno = isset($ewayno) ? $ewayno : '';
        $weight = isset($weight) ? $weight : '';
        $deliverytype = isset($deliverytype) ? intval($deliverytype) : 0;
        $paytype = isset($paytype) ? intval($paytype) : 0;
        $private = isset($private) ? $private : '';

        $dateformatchange = str_replace("/", "-", $date ?? '');
        $ldate = $dateformatchange ? date('Y-m-d', strtotime($dateformatchange)) : date('Y-m-d');

        $desc_no_items = implode("~~~~", (array) ($itemno ?? []));
        $desc_names = implode("~~~~", (array) ($itemdesc ?? []));
        $rates = implode("~~~~", (array) ($rate ?? []));

        $billing_text = 0;
        if (isset($_POST["billing_for"]) && $_POST["billing_for"] == 'consignor') {
            $billing_text = 1;
        } else if (isset($_POST["billing_for"]) && $_POST["billing_for"] == 'consignee') {
            $billing_text = 2;
        }

        $sql = "UPDATE stock SET consignor_id = ?, created_on = ?, consignee_id = ?, amount = ?, eway_bill = ?, weight = ?, delivery_type = ?, pay_type = ?, desc_no_of_items = ?, desc_names = ?, private_mark = ?, rate = ?, total = ?, additional_charges = ?, update_flag = 0, billing_for = ? 
            WHERE stock_num = ? AND code = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "isisssisssssdisis",
            $consignor_user,
            $ldate,
            $consignee_user,
            $amount,
            $ewayno,
            $weight,
            $deliverytype,
            $paytype,
            $desc_no_items,
            $desc_names,
            $private,
            $rates,
            $total,
            $additional,
            $billing_text,
            $lrno,
            $code
        );
        // Note: types guessed; adjust if your schema differs.
        $stmt->execute();

        echo "<script>window.location='assign-stock.php';</script>";
    }

    // ---------- assignstock already provided earlier; kept for reference ----------
    function assignstock()
    {
        if (!isset($_POST['stock'], $_POST['invoice']))
            return;

        $stock = (int) $_POST['stock'];
        $invoice = (int) $_POST['invoice'];
        $ldate = date('Y-m-d');
        $lorry_id = 0;

        // Insert into assign_stock
        $stmt = $this->conn->prepare("INSERT INTO assign_stock (stock_id, invoice_id, assigned_date, lorry_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iisi", $stock, $invoice, $ldate, $lorry_id);
        $stmt->execute();

        // Update stock status
        $stmt = $this->conn->prepare("UPDATE stock SET delivery_status = 'ontransit' WHERE id = ?");
        $stmt->bind_param("i", $stock);
        $stmt->execute();

        // Auto-Insert 'ORDER_CONFIRMED' tracking event
        $lr_stmt = $this->conn->prepare("SELECT CONCAT(code, stock_num) AS full_lr FROM stock WHERE id = ?");
        $lr_stmt->bind_param("i", $stock);
        $lr_stmt->execute();
        $lr_result = $lr_stmt->get_result()->fetch_assoc();
        
        if ($lr_result) {
            $admin_id = $_SESSION['adminid'] ?? 1;
            $lr_number = $lr_result['full_lr'];
            $location = "Booking Office";
            $tracking_stmt = $this->conn->prepare("INSERT INTO tracking_events (lr_number, event_type, location_name, scanned_by) VALUES (?, 'ORDER_CONFIRMED', ?, ?)");
            $tracking_stmt->bind_param("ssi", $lr_number, $location, $admin_id);
            $tracking_stmt->execute();
        }

        echo "<script>window.location='assign-stock.php?assign=suc';</script>";
    }

    function getallstocks()
    {
        $code = $_SESSION['admincode'];
        $sql = "SELECT stock.*, cd.client_name as consignorname, cd.client_city as consignorcity,
            cdd.client_name as consigneename, cdd.client_city as consigneecity, stock.pay_type as pay
            FROM stock
            LEFT JOIN client_details cd ON stock.consignor_id = cd.id
            LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
            WHERE stock.id NOT IN (SELECT stock_id FROM assign_stock)
            AND stock.code = ?
            AND delivery_status = 'Booked'
            ORDER BY stock.stock_num DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $code);
        $stmt->execute();
        return $stmt->get_result();
    }
    function addcitydetails()
    {
        extract($_REQUEST);
        $subcity = implode(",", $subcity);

        $stmt = $this->conn->prepare("INSERT INTO city(main_city, sub_city) VALUES (?, ?)");
        $stmt->bind_param("ss", $maincity, $subcity);
        $stmt->execute();

        echo "<script>window.location='city_details.php?assign=suc';</script>";
    }

    function updatecitydetails()
    {
        extract($_REQUEST);
        $subcity = implode(",", $subcity);

        $stmt = $this->conn->prepare("UPDATE city SET main_city = ?, sub_city = ? WHERE id = ?");
        $stmt->bind_param("ssi", $maincity, $subcity, $id);
        $stmt->execute();

        echo "<script>window.location='city_details.php';</script>";
    }

    function updatedelistatus($searchlrno)
    {
        extract($_REQUEST);
        $date = date('Y-m-d', time());

        $stmt = $this->conn->prepare("UPDATE stock SET delivery_status = ?, delivery_date = ?, delivered_to = ? WHERE stock_num = ?");
        $stmt->bind_param("ssss", $delivery, $date, $delito, $searchlrno);
        $stmt->execute();

        echo "<script>window.location='update-status.php';</script>";
    }

    function select_city($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM city WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function delete_city($del)
    {
        $stmt = $this->conn->prepare("DELETE FROM city WHERE id = ?");
        $stmt->bind_param("i", $del);
        $stmt->execute();

        echo "<script>window.location='city_details.php';</script>";
    }

    function addcatdetails()
    {
        extract($_REQUEST);
        $stmt = $this->conn->prepare("INSERT INTO category(category, goods_description) VALUES (?, ?)");
        $stmt->bind_param("ss", $category, $cate);
        $stmt->execute();

        echo "<script>window.location='category.php?assign=suc';</script>";
    }

    function updatecatdetails()
    {
        extract($_REQUEST);
        $stmt = $this->conn->prepare("UPDATE category SET category = ?, goods_description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $category, $cate, $id);
        $stmt->execute();

        echo "<script>window.location='category.php';</script>";
    }

    function select_cat($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM category WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function delete_cat($del)
    {
        $stmt = $this->conn->prepare("DELETE FROM category WHERE id = ?");
        $stmt->bind_param("i", $del);
        $stmt->execute();

        echo "<script>window.location='category.php';</script>";
    }

    function addcity()
    {
        extract($_REQUEST);

        // MySQL TEXT columns cannot have a DEFAULT value, so we must explicitly list
        // every NOT NULL column and supply '' for each rate field.
        // Full column list confirmed via SHOW COLUMNS FROM city_details:
        // ss_goods, hardware, ms_goods, leather, sanitaryware, plywoods,
        // plastic_goods, chemical, auto_parts, fancy_goods, stationary_goods,
        // kumkum, electric_goods, hlm_goods, aluminium, others,
        // provision, cycle_parts, house_goods  (19 rate columns)
        $stmt = $this->conn->prepare(
            "INSERT INTO city_details
                (city,
                 ss_goods, hardware, ms_goods, leather, sanitaryware,
                 plywoods, plastic_goods, chemical, auto_parts, fancy_goods,
                 stationary_goods, kumkum, electric_goods, hlm_goods, aluminium,
                 others, provision, cycle_parts, house_goods)
             VALUES
                (?,
                 '', '', '', '', '',
                 '', '', '', '', '',
                 '', '', '', '', '',
                 '', '', '', '')"
        );
        $stmt->bind_param("s", $city);
        $stmt->execute();

        echo "<script>window.location='cityrates.php?assign=suc';</script>";
    }

    function selectrate($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM client_details WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updatecityrates()
    {
        extract($_REQUEST);
        $data = array_combine($goode, $rate);
        $r = http_build_query($data, ' ', ',');
        $rat = str_replace("=", "~", $r);

        $stmt = $this->conn->prepare("UPDATE client_details SET category_rate = ? WHERE id = ?");
        $stmt->bind_param("si", $rat, $id);
        $stmt->execute();

        echo "<script>alert('Updated Successfully');</script>";
        echo "<script>window.location='add-user.php';</script>";
    }

    function addcityrates()
    {
        extract($_REQUEST);
        $ssrates = implode(",", $ssrate);
        $hrrates = implode(",", $hrrate);
        $msrates = implode(",", $msrate);
        $lrates = implode(",", $lrate);
        $swrates = implode(",", $swrate);
        $prates = implode(",", $prate);
        $pgrates = implode(",", $pgrate);
        $crates = implode(",", $crate);
        $aprates = implode(",", $aprate);
        $fgrates = implode(",", $fgrate);
        $sgrates = implode(",", $sgrate);
        $kkrates = implode(",", $kkrate);
        $egrates = implode(",", $egrate);
        $hgrates = implode(",", $hgrate);
        $alrates = implode(",", $alrate);

        $stmt = $this->conn->prepare("
        UPDATE city_details SET
            ss_goods = ?, hardware = ?, ms_goods = ?, leather = ?, sanitaryware = ?, plywoods = ?, plastic_goods = ?,
            chemical = ?, auto_parts = ?, fancy_goods = ?, stationary_goods = ?, kumkum = ?, electric_goods = ?, hlm_goods = ?, aluminium = ?
        WHERE id = ?
    ");
        $stmt->bind_param(
            "sssssssssssssssi",
            $ssrates,
            $hrrates,
            $msrates,
            $lrates,
            $swrates,
            $prates,
            $pgrates,
            $crates,
            $aprates,
            $fgrates,
            $sgrates,
            $kkrates,
            $egrates,
            $hgrates,
            $alrates,
            $id
        );
        $stmt->execute();

        echo "<script>window.location='cityrates.php?assign=suc';</script>";
    }

    function updatecity()
    {
        extract($_REQUEST);
        $stmt = $this->conn->prepare("UPDATE city_details SET city = ? WHERE id = ?");
        $stmt->bind_param("si", $city, $id);
        $stmt->execute();

        echo "<script>window.location='cityrates.php';</script>";
    }

    function selectcity($cityid)
    {
        $stmt = $this->conn->prepare("SELECT * FROM city_details WHERE id = ?");
        $stmt->bind_param("i", $cityid);
        $stmt->execute();
        return $stmt->get_result();
    }

    function deletecity($del)
    {
        $stmt = $this->conn->prepare("DELETE FROM city_details WHERE id = ?");
        $stmt->bind_param("i", $del);
        $stmt->execute();

        echo "<script>window.location='cityrates.php';</script>";
    }

    function addlno()
    {
        extract($_REQUEST);
        $stmt = $this->conn->prepare("INSERT INTO travel(type, details) VALUES ('1', ?)");
        $stmt->bind_param("s", $lorryno);
        $stmt->execute();

        echo "<script>window.location='travel.php?assign=suc';</script>";
    }

    function updatelno()
    {
        extract($_REQUEST);
        $stmt = $this->conn->prepare("UPDATE travel SET type='1', details = ? WHERE id = ?");
        $stmt->bind_param("si", $lorryno, $lno);
        $stmt->execute();

        echo "<script>window.location='travel.php';</script>";
    }

    function select_lno($lno)
    {
        $stmt = $this->conn->prepare("SELECT * FROM travel WHERE id = ?");
        $stmt->bind_param("i", $lno);
        $stmt->execute();
        return $stmt->get_result();
    }

    function delete_lno($del)
    {
        $stmt = $this->conn->prepare("DELETE FROM travel WHERE id = ?");
        $stmt->bind_param("i", $del);
        $stmt->execute();

        echo "<script>window.location='travel.php';</script>";
    }

    function addname()
    {
        extract($_REQUEST);
        $stmt = $this->conn->prepare("INSERT INTO travel(type, details) VALUES ('2', ?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();

        echo "<script>window.location='travel.php?assign=suc';</script>";
    }

    function updatename()
    {
        extract($_REQUEST);
        $stmt = $this->conn->prepare("UPDATE travel SET type='2', details = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $nam);
        $stmt->execute();

        echo "<script>window.location='travel.php';</script>";
    }

    function select_name($nam)
    {
        $stmt = $this->conn->prepare("SELECT * FROM travel WHERE id = ?");
        $stmt->bind_param("i", $nam);
        $stmt->execute();
        return $stmt->get_result();
    }

    function delete_name($ndel)
    {
        $stmt = $this->conn->prepare("DELETE FROM travel WHERE id = ?");
        $stmt->bind_param("i", $ndel);
        $stmt->execute();

        echo "<script>window.location='travel.php';</script>";
    }

    function addphn()
    {
        extract($_REQUEST);
        $stmt = $this->conn->prepare("INSERT INTO travel(type, details) VALUES ('3', ?)");
        $stmt->bind_param("s", $phoneno);
        $stmt->execute();

        echo "<script>window.location='travel.php?assign=suc';</script>";
    }

    function updatephn()
    {
        extract($_REQUEST);
        $stmt = $this->conn->prepare("UPDATE travel SET type='3', details = ? WHERE id = ?");
        $stmt->bind_param("si", $phoneno, $phn);
        $stmt->execute();

        echo "<script>window.location='travel.php';</script>";
    }

    function select_phn($phn)
    {
        $stmt = $this->conn->prepare("SELECT * FROM travel WHERE id = ?");
        $stmt->bind_param("i", $phn);
        $stmt->execute();
        return $stmt->get_result();
    }

    function delete_phn($pdel)
    {
        $stmt = $this->conn->prepare("DELETE FROM travel WHERE id = ?");
        $stmt->bind_param("i", $pdel);
        $stmt->execute();

        echo "<script>window.location='travel.php';</script>";
    }

    function insertstock($stock, $invoiceid)
    {
        // insert assignment (no redirect in original)
        $ldate = date('Y-m-d', time());
        $stmt = $this->conn->prepare("INSERT INTO assign_stock(stock_id, invoice_id, assigned_date, lorry_id) VALUES (?, ?, ?, 0)");
        $stmt->bind_param("iis", $stock, $invoiceid, $ldate);
        $stmt->execute();
    }

    // getallstocks() - assumed already converted earlier (kept)

    function getstocksdeli()
    {
        $date = date('Y-m-d', time());
        $code = $_SESSION['admincode'];

        // Helper to get subcities (city names) for a given city name in city_details
        $getSubNames = function ($cityName) {
            $escapedCity = $this->conn->real_escape_string($cityName);
            // find main_city ids matching city name
            $q = "SELECT id FROM city_details WHERE city = '{$escapedCity}'";
            $res = $this->conn->query($q);
            $ids = [];
            while ($r = $res->fetch_assoc()) {
                $ids[] = (int) $r['id'];
            }
            if (empty($ids))
                return [];
            $ids_list = implode(",", $ids);
            $q2 = "SELECT sub_city FROM city WHERE main_city IN ($ids_list)";
            $res2 = $this->conn->query($q2);
            $subcity_str = "";
            if ($res2 && ($row2 = $res2->fetch_assoc())) {
                $subcity_str = $row2['sub_city'];
            }
            if (empty($subcity_str))
                return [];
            $subids = array_filter(array_map('trim', explode(",", $subcity_str)));
            if (empty($subids))
                return [];
            // fetch city names for those ids
            $escaped_ids = array_map(function ($v) {
                return (int) $v;
            }, $subids);
            $ids_for_in = implode(",", $escaped_ids);
            $q3 = "SELECT city FROM city_details WHERE id IN ($ids_for_in)";
            $res3 = $this->conn->query($q3);
            $subc = [];
            while ($r3 = $res3->fetch_assoc()) {
                $subc[] = $r3['city'];
            }
            return $subc;
        };

        $subc = [];
        if ($code == 'TEN') {
            $subc = $getSubNames('Tirunelveli');
            $targetCity = 'Tirunelveli';
        } elseif ($code == 'TUT') {
            $subc = $getSubNames('Tuticorin');
            $targetCity = 'Tuticorin';
        } elseif ($code == 'NGR') {
            $subc = $getSubNames('Nagercoil');
            $targetCity = 'Nagercoil';
        } else {
            // default: no special filter; return empty result set
            $final_sql = "SELECT stock.*, cd.client_name as consignorname, cd.client_city as consignorcity,
            cdd.client_name as consigneename, cdd.client_city as consigneecity, stock.pay_type as pay
            FROM stock
            LEFT JOIN client_details cd ON stock.consignor_id = cd.id
            LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
            WHERE stock.id IN (SELECT stock_id FROM assign_stock)
            AND stock.created_on < CURRENT_DATE()
            AND stock.delivery_status = '1'
            ORDER BY stock.stock_num DESC";
            return $this->conn->query($final_sql);
        }

        // escape subc names for IN clause
        $escaped = [];
        foreach ($subc as $sc) {
            $escaped[] = "'" . $this->conn->real_escape_string($sc) . "'";
        }
        $in_clause = implode(",", $escaped);
        $escapedTarget = $this->conn->real_escape_string($targetCity);

        // Build city filter — avoid IN () if no sub-cities (causes SQL syntax error)
        if (empty($subc)) {
            $city_condition = "cdd.client_city = '{$escapedTarget}'";
        } else {
            $city_condition = "(cdd.client_city = '{$escapedTarget}' OR cdd.client_city IN ($in_clause))";
        }

        $final_sql = "SELECT stock.*, cd.client_name as consignorname, cd.client_city as consignorcity,
            cdd.client_name as consigneename, cdd.client_city as consigneecity, stock.pay_type as pay
            FROM stock
            LEFT JOIN client_details cd ON stock.consignor_id = cd.id
            LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
            WHERE stock.id IN (SELECT stock_id FROM assign_stock)
            AND {$city_condition}
            AND stock.created_on < CURRENT_DATE()
            AND stock.delivery_status = '1'
            ORDER BY stock.stock_num DESC";

        return $this->conn->query($final_sql);
    }

    function getdelistockbylrno($id)
    {
        $stmt = $this->conn->prepare("
        SELECT stock.*,
               cd.client_name as consignorname, cd.client_city as consignorcity, cd.client_mobile as consignormob, cd.client_gst as consignorgst,
               cdd.client_name as consigneename, cdd.client_city as consigneecity, cdd.client_mobile as consigneemob, cdd.client_gst as consigneegst
        FROM stock
        LEFT JOIN client_details cd ON stock.consignor_id = cd.id
        LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
        WHERE stock.id IN (SELECT stock_id FROM assign_stock) AND stock.stock_num = ?
    ");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getinvoicestocks($id)
    {
        // This function was converted earlier; keep as-is if already present elsewhere
        $date = date('Y-m-d');
        $code = $_SESSION['admincode'];

        // Get invoice
        $stmt = $this->conn->prepare("SELECT * FROM add_invoice WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $invoice = $stmt->get_result()->fetch_assoc();
        $cityid = $invoice['city_id'];

        // Get main city
        $stmt = $this->conn->prepare("SELECT * FROM city WHERE id = ?");
        $stmt->bind_param("i", $cityid);
        $stmt->execute();
        $city1 = $stmt->get_result()->fetch_assoc();
        $cid = $city1['main_city'];

        // Get sub cities
        $stmt = $this->conn->prepare("SELECT sub_city FROM city WHERE main_city = ?");
        $stmt->bind_param("i", $cid);
        $stmt->execute();
        $subc1 = $stmt->get_result()->fetch_assoc();
        $subcity = explode(",", $subc1['sub_city']);

        // Fetch stock
        $in = implode("','", array_map('intval', $subcity)); // sanitize IDs
        $sql = "SELECT stock.*, cd.client_name as consignorname, cd.client_city as consignorcity,
            cdd.client_name as consigneename, cdd.client_city as consigneecity, stock.pay_type as pay
            FROM stock
            LEFT JOIN client_details cd ON stock.consignor_id = cd.id
            LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
            WHERE stock.id NOT IN (SELECT stock_id FROM assign_stock)
            AND (cdd.client_city = ? OR cdd.client_city IN ('$in'))
            AND stock.code = ?
            ORDER BY stock.stock_num DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $cid, $code);
        $stmt->execute();
        return $stmt->get_result();
    }
    function getinvoicestocksassign($id)
    {
        $conn = $this->conn;

        $date = date('Y-m-d');
        $code = $_SESSION['admincode'];

        $addin = mysqli_query($conn, "SELECT * FROM add_invoice WHERE id='$id'");
        $invoice = mysqli_fetch_assoc($addin);

        $cityid = $invoice['city_id'];
        $cit1 = mysqli_query($conn, "SELECT * FROM city WHERE id='$cityid'");
        $city1 = mysqli_fetch_assoc($cit1);
        $cid = $city1['main_city'];

        $sub = mysqli_query($conn, "SELECT sub_city FROM city WHERE main_city='$cid'");
        $subc1 = mysqli_fetch_assoc($sub);
        $subcity = explode(",", $subc1['sub_city']);

        $scity = mysqli_query($conn, "SELECT city,id FROM city_details WHERE id IN ('" . implode("','", $subcity) . "')");

        $subc = [];
        while ($sccity = mysqli_fetch_array($scity)) {
            $subc[] = $sccity['id'];
        }

        $sql = mysqli_query($conn, "
        SELECT stock.*, cd.client_name AS consignorname, cd.client_city AS consignorcity,
               cdd.client_name AS consigneename, cdd.client_city AS consigneecity, stock.pay_type AS pay
        FROM stock
        LEFT JOIN client_details cd ON stock.consignor_id = cd.id
        LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
        WHERE stock.id NOT IN (SELECT stock_id FROM assign_stock)
        AND (cdd.client_city IN (SELECT id FROM city_details WHERE id='$cid')
        OR cdd.client_city IN ('" . implode("','", $subcity) . "'))
        AND stock.code='$code'
        AND stock.delivery_status='Booked'
        ORDER BY stock.stock_num DESC
    ");

        return $sql;
    }



    function delete_invoice_stock($del, $id)
    {
        $conn = $this->conn;

        mysqli_query($conn, "DELETE FROM assign_stock WHERE stock_id='$del'");
        echo "<script>window.location='assigned-invoice.php?id=$id';</script>";
    }



    function delete_invoice_stock_assign($del, $id)
    {
        $conn = $this->conn;

        mysqli_query($conn, "DELETE FROM assign_stock WHERE stock_id='$del'");
        echo "<script>window.location='assign_lr.php?id=$id';</script>";
    }



    public function getinstocks($id)
    {
        $conn = $this->conn;

        $date = date('Y-m-d');
        $code = $_SESSION['admincode'];

        $addin = mysqli_query($conn, "SELECT * FROM add_invoice WHERE id='$id'");
        $invoice = mysqli_fetch_assoc($addin);

        $cityid = $invoice['city_id'];
        $cit1 = mysqli_query($conn, "SELECT * FROM city WHERE id='$cityid'");
        $city1 = mysqli_fetch_assoc($cit1);
        $cid = $city1['main_city'];

        $sub = mysqli_query($conn, "SELECT sub_city FROM city WHERE main_city='$cid'");
        $subc1 = mysqli_fetch_assoc($sub);
        $subcity = explode(",", $subc1['sub_city']);

        $scity = mysqli_query($conn, "SELECT city,id FROM city_details WHERE id IN ('" . implode("','", $subcity) . "')");

        $subc = [];
        while ($sccity = mysqli_fetch_array($scity)) {
            $subc[] = $sccity['id'];
        }

        $sql = mysqli_query($conn, "
        SELECT stock.*, cd.client_name AS consignorname, cd.client_city AS consignorcity,
               cdd.client_name AS consigneename, cdd.client_city AS consigneecity, stock.pay_type AS pay
        FROM stock
        LEFT JOIN client_details cd ON stock.consignor_id = cd.id
        LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
        WHERE stock.id IN (SELECT stock_id FROM assign_stock WHERE invoice_id='$id')
        AND (cdd.client_city IN (SELECT id FROM city_details WHERE id='$cid')
        OR cdd.client_city IN ('" . implode("','", $subcity) . "'))
        AND stock.code='$code'
        ORDER BY stock.stock_num DESC
    ");

        $stocks = [];
        if ($sql) {
            while ($row = mysqli_fetch_assoc($sql)) {
                $stocks[] = $row;
            }
        }
        return $stocks;
    }

    public function hasAssignedStock($invoiceId)
    {
        $conn = $this->conn;
        $res = mysqli_query($conn, "SELECT * FROM assign_stock WHERE invoice_id='$invoiceId'");
        return mysqli_num_rows($res) > 0;
    }

    function gettopaystock($id, $codenew = '')
    {
        session_start();
        $date = date('Y-m-d');
        $code = $_SESSION['admincode'] ?? '';

        // Get invoice
        $stmt = $this->conn->prepare("SELECT * FROM add_invoice WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $invoice = $stmt->get_result()->fetch_assoc();
        $cityid = $invoice['city_id'];

        // city_id in invoice stores city.main_city value — look up by main_city, not id
        $stmt = $this->conn->prepare("SELECT * FROM city WHERE main_city=? LIMIT 1");
        $stmt->bind_param("i", $cityid);
        $stmt->execute();
        $city1 = $stmt->get_result()->fetch_assoc();
        if (!$city1) {
            // city group not found — skip subcity filter, use empty array
            return [];
        }
        $cid = $city1['main_city'];

        // Get sub cities
        $stmt = $this->conn->prepare("SELECT sub_city FROM city WHERE main_city=?");
        $stmt->bind_param("i", $cid);
        $stmt->execute();
        $subc1 = $stmt->get_result()->fetch_assoc();
        $subcity = !empty($subc1['sub_city']) ? explode(",", $subc1['sub_city']) : [];

        // Fix code value
        $codeval = $code ?: $codenew;

        // Build placeholders for subcity IN clause
        $placeholders = implode(',', array_fill(0, count($subcity), '?'));

        // Prepare the main query with GROUP BY
        $sql = "
    SELECT 
        stock.consignor_id,
        stock.consignee_id,
        stock.pay_type,
        SUM(stock.total) AS topay,
        MAX(stock.id) AS last_stock_id
    FROM stock
    LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
    WHERE stock.id IN (
        SELECT stock_id FROM assign_stock WHERE invoice_id = ?
    )
    AND (cdd.client_city = ? OR cdd.client_city IN ($placeholders))
    AND stock.code = ?
    AND stock.pay_type = 1
    GROUP BY stock.consignor_id, stock.consignee_id, stock.pay_type
    ORDER BY last_stock_id DESC
    ";


        $stmt = $this->conn->prepare($sql);
        if (!$stmt)
            die("Prepare failed: " . $this->conn->error);

        // Bind parameters dynamically
        $types = str_repeat('i', count($subcity) + 2) . 's'; // invoice_id + cid + subcity + code
        $params = array_merge([$id, $cid], $subcity, [$codeval]);

        // mysqli requires references for bind_param
        $refs = [];
        foreach ($params as $key => $value)
            $refs[$key] = &$params[$key];
        array_unshift($refs, $types); // add types at the beginning

        call_user_func_array([$stmt, 'bind_param'], $refs);
        $stmt->execute();
        $result = $stmt->get_result();

        $stocks = [];
        while ($row = $result->fetch_assoc()) {
            $stocks[] = $row;
        }

        return $stocks;
    }

    function gettoforwardfreight($id)
    {
        $conn = $this->conn; // your mysqli connection

        $date = date('Y-m-d');
        $code = $_SESSION['admincode'] ?? '';

        // Fetch invoice
        $addin = mysqli_query($conn, "SELECT * FROM add_invoice WHERE id='$id'");
        $invoice = mysqli_fetch_assoc($addin);

        $cityid = $invoice['city_id'];

        // city_id in invoice stores city.main_city value — look up by main_city
        $cit1 = mysqli_query($conn, "SELECT * FROM city WHERE main_city='$cityid' LIMIT 1");
        $city1 = mysqli_fetch_assoc($cit1);
        if (!$city1) {
            return []; // city group not found
        }
        $cid = $city1['main_city'];

        // Get sub cities
        $sub = mysqli_query($conn, "SELECT sub_city FROM city WHERE main_city='$cid'");
        $subc1 = mysqli_fetch_assoc($sub);

        $subcity = [];
        if (!empty($subc1['sub_city'])) {
            $subcity = explode(",", $subc1['sub_city']);
        }

        // Fetch city_details for these sub cities
        $subc = [];
        if (!empty($subcity)) {
            $scity = mysqli_query($conn, "
            SELECT city, id 
            FROM city_details 
            WHERE id IN ('" . implode("','", $subcity) . "')
        ");

            while ($sccity = mysqli_fetch_assoc($scity)) {
                $subc[] = $sccity['id'];
            }
        }

        // Final stock query
        $sql = mysqli_query($conn, "
    SELECT 
        SUM(stock.total) AS topay,
        stock.pay_type AS pay,
        stock.consignor_id,
        stock.consignee_id,
        MAX(stock.id) AS last_stock_id
    FROM stock
    LEFT JOIN client_details cd ON stock.consignor_id = cd.id
    LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
    WHERE stock.id IN (
        SELECT stock_id FROM assign_stock WHERE invoice_id='$id'
    )
    AND cdd.client_city IN ('" . implode("','", $subcity) . "')
    AND stock.code='$code'
    GROUP BY stock.pay_type, stock.consignor_id, stock.consignee_id
    ORDER BY last_stock_id DESC
    ");

        // $sql = mysqli_query($conn, "
        //     SELECT 
        //         SUM(stock.total) AS topay,
        //         stock.pay_type AS pay,
        //         stock.consignor_id,
        //         stock.consignee_id,
        //         stock.id,
        //         cdd.id
        //     FROM stock
        //     LEFT JOIN client_details cd ON stock.consignor_id = cd.id
        //     LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
        //     WHERE stock.id IN (
        //         SELECT stock_id FROM assign_stock WHERE invoice_id='$id'
        //     )
        //     AND cdd.client_city IN ('" . implode("','", $subcity) . "')
        //     AND stock.code='$code'
        //     ORDER BY stock.stock_num DESC
        // ");

        return mysqli_fetch_all($sql, MYSQLI_ASSOC);
        //return $sql;    
    }

    function getstockbydate($dates)
    {
        $conn = $this->conn;

        $date = date('Y-m-d', strtotime($dates));

        $sql = mysqli_query($conn, "
        SELECT stock.*, cd.client_name AS consignorname, cd.client_address AS consignoraddress,
               cdd.client_name AS consigneename, cdd.client_address AS consigneeaddress
        FROM stock
        LEFT OUTER JOIN assign_stock ON stock.id = assign_stock.stock_id
        LEFT JOIN client_details cd ON stock.consignor_id = cd.id
        LEFT JOIN client_details cdd ON stock.consignee_id = cdd.id
        WHERE assign_stock.stock_id IS NULL
        AND stock.created_on='$date'
    ");

        return $sql;
    }


    function getlorry()
    {
        $conn = $this->conn;

        $date = date('Y-m-d');
        $code = $_SESSION['admincode'] ?? '';

        $sql = mysqli_query($conn, "SELECT * FROM lorry_details WHERE created_on='$date' AND code='$code'");

        $sts = [];
        while ($res = mysqli_fetch_assoc($sql)) {
            $sts[$res['id']] = $res['lorry_no'];
        }
        return $sts;
    }


    function getlorrystock()
    {
        $conn = $this->conn;

        $date = date('Y-m-d');
        $code = $_SESSION['admincode'] ?? '';

        $sql = mysqli_query($conn, "SELECT * FROM lorry_details WHERE code='$code' AND status=0");

        $sts = [];
        while ($res = mysqli_fetch_assoc($sql)) {
            $sts[$res['id']] = $res['lorry_no'];
        }
        return $sts;
    }


    function getlorryorder($id)
    {
        $conn = $this->conn;

        $code = $_SESSION['admincode'] ?? '';

        $sql = mysqli_query($conn, "SELECT sequence,status FROM lorry_details WHERE code='$code' AND status=1 AND id='$id'");
        return $sql;
    }


    function getlorrydet()
    {
        $conn = $this->conn;

        $date = date('Y-m-d');
        $code = $_SESSION['admincode'] ?? '';

        return mysqli_query($conn, "SELECT * FROM lorry_details WHERE created_on='$date' AND code='$code'");
    }


    function getlorrydet2($lid)
    {
        $conn = $this->conn;

        return mysqli_query($conn, "SELECT * FROM lorry_details WHERE lorry_no='$lid'");
    }


    function getlorrydetails()
    {
        $conn = $this->conn;

        $date = date('Y-m-d');
        $code = $_SESSION['admincode'] ?? '';

        return mysqli_query($conn, "SELECT * FROM lorry_details WHERE created_on='$date' AND code='$code'");
    }


    function getuserdetails()
    {
        $conn = $this->conn;

        return mysqli_query($conn, "SELECT * FROM client_details ORDER BY client_name");
    }


    function getconsignordetails()
    {
        $conn = $this->conn;

        return mysqli_query($conn, "SELECT * FROM client_details WHERE client_type='Consignor' ORDER BY client_name");
    }


    function getconsigneedetails()
    {
        $conn = $this->conn;

        return mysqli_query($conn, "SELECT * FROM client_details WHERE client_type='Consignee' ORDER BY client_name");
    }


    function getcode()
    {
        $conn = $this->conn;

        $code = $_SESSION['admincode'] ?? '';

        return mysqli_query($conn, "SELECT * FROM admin WHERE code!='$code' AND type=2");
    }


    function getms()
    {
        $conn = $this->conn;

        return mysqli_query($conn, "SELECT * FROM admin WHERE code='MS' AND type=2");
    }


    function getadminlorrydetailsview($id)
    {
        $conn = $this->conn;

        $whr = "";

        if (!empty($id)) {
            $whr .= " AND ld.id='$id' ";
        }

        return mysqli_query($conn, "
        SELECT ld.id, ld.created_on, ld.*, s.*
        FROM lorry_details ld
        LEFT JOIN assign_stock asst ON ld.id = asst.lorry_id
        LEFT JOIN stock s ON asst.stock_id = s.id
        WHERE s.stock_num != ''
        $whr
        ORDER BY s.stock_num ASC
    ");
    }


    function getcurrentstatus($city, $date)
    {
        $conn = $this->conn;

        $whrr = "";

        if (!empty($city)) {
            $whrr .= " AND s.code='$city' ";
        }

        $fdate = date('Y-m-d', strtotime(str_replace("/", "-", $date)));

        if (!empty($fdate)) {
            $whrr .= " AND s.created_on='$fdate' ";
        }

        return mysqli_query($conn, "
        SELECT s.*,
               cd.client_name  AS consignee_name,
               cd.client_city  AS city,
               cdr.client_name AS consignor_name
        FROM stock s
        INNER JOIN client_details cd  ON s.consignee_id = cd.id
        LEFT  JOIN client_details cdr ON s.consignor_id = cdr.id
        WHERE s.stock_num != ''
        $whrr
        ORDER BY cd.client_city
    ");
    }



    function getcurrentstatus1($city, $date)
    {
        $conn = $this->conn;

        $whrr = "";

        if (!empty($city)) {
            $whrr .= " AND s.code='$city' ";
        }

        $fdate = date('Y-m-d', strtotime(str_replace("/", "-", $date)));

        if (!empty($fdate)) {
            $whrr .= " AND s.created_on='$fdate' ";
        }

        return mysqli_query($conn, "
        SELECT s.*,
               cd.client_name  AS consignee_name,
               cd.client_city  AS city,
               cdr.client_name AS consignor_name
        FROM stock s
        INNER JOIN client_details cd  ON s.consignee_id = cd.id
        LEFT  JOIN client_details cdr ON s.consignor_id = cdr.id
        WHERE s.stock_num != ''
        $whrr
        ORDER BY s.id
    ");
    }


    function citylist($fromdate, $todate, $deliverystatus = '')
    {
        $conn = $this->conn;
        $whr = '';

        $dateformatchang = str_replace("/", "-", $fromdate);
        $fdate = date('Y-m-d', strtotime($dateformatchang));
        if (!empty($fdate)) {
            $whr .= " AND s.created_on >= '$fdate' ";
        }

        $dateformatchange = str_replace("/", "-", $todate);
        $tdate = date('Y-m-d', strtotime($dateformatchange));
        if (!empty($tdate)) {
            $whr .= " AND s.created_on <= '$tdate' ";
        }

        if (!empty($deliverystatus)) {
            $safe = mysqli_real_escape_string($conn, $deliverystatus);
            $whr .= " AND s.delivery_status = '$safe' ";
        }

        $sql = mysqli_query($conn, "SELECT cd.client_city FROM stock s INNER JOIN client_details cd ON s.consignee_id=cd.id WHERE s.stock_num != '' $whr GROUP BY cd.client_city ORDER BY cd.client_city ASC");
        return $sql;
    }

    function viewcitystock($fromdate, $todate, $city, $delivery, $code)
    {
        $conn = $this->conn;
        $whr = '';

        $dateformatchang = str_replace("/", "-", $fromdate);
        $fdate = date('Y-m-d', strtotime($dateformatchang));
        if (!empty($fdate)) {
            $whr .= " and s.created_on >='$fdate' ";
        }

        $dateformatchange = str_replace("/", "-", $todate);
        $tdate = date('Y-m-d', strtotime($dateformatchange));
        if (!empty($tdate)) {
            $whr .= " and s.created_on <='$tdate' ";
        }

        if (!empty($city)) {
            $whr .= " and client_city ='$city' ";
        }
        if (!empty($code)) {
            $whr .= " and s.code ='$code' ";
        }
        if ($delivery != '') {
            $whr .= " and s.delivery_status ='$delivery' ";
        }

        $sql = mysqli_query($conn, "SELECT ld.id, ld.created_on, ld.*, s.*, cd.*, s.code as scode, s.created_on as stockdate FROM lorry_details ld LEFT JOIN assign_stock asst ON ld.id=asst.lorry_id LEFT JOIN stock s ON asst.stock_id=s.id INNER JOIN client_details cd ON s.consignee_id=cd.id WHERE s.stock_num!='' " . $whr . " ORDER BY s.code, s.stock_num ASC");
        return $sql;
    }

    function getclientstatus($city, $fromdate, $todate, $consigner, $paytype)
    {
        $conn = $this->conn;
        $whr = '';
        $whrr = '';

        if (!empty($city)) {
            $whrr .= " and s.code='$city' ";
        }
        if (!empty($paytype)) {
            $whrr .= " and s.pay_type='$paytype' ";
        }

        $dateformatchang = str_replace("/", "-", $fromdate);
        $fdate = date('Y-m-d', strtotime($dateformatchang));
        if (!empty($fdate)) {
            $whrr .= " and s.created_on >='$fdate' ";
        }

        $dateformatchange = str_replace("/", "-", $todate);
        $ldate = date('Y-m-d', strtotime($dateformatchange));
        if (!empty($ldate)) {
            $whrr .= " and s.created_on <='$ldate' ";
        }

        if (!empty($consigner)) {
            $whrr .= " and cd.client_name like '%$consigner%'";
        }

        $sql = mysqli_query(
            $conn,
            "SELECT s.*,
                    cd.client_name  AS consignor_name,
                    cdd.client_name AS consignee_name
             FROM stock s
             INNER JOIN client_details cd  ON s.consignor_id = cd.id
             LEFT  JOIN client_details cdd ON s.consignee_id = cdd.id
             WHERE s.stock_num != '' $whrr
             ORDER BY s.id DESC"
        );
        return $sql;
    }

    function getclientstatus2($city, $fromdate, $todate, $consigner, $paytype)
    {
        $conn = $this->conn;
        $whr = '';
        $whrr = '';

        if (!empty($city)) {
            $whrr .= " and s.code='$city' ";
        }
        if (!empty($paytype)) {
            $whrr .= " and s.pay_type='$paytype' ";
        }

        $dateformatchang = str_replace("/", "-", $fromdate);
        $fdate = date('Y-m-d', strtotime($dateformatchang));
        if (!empty($fdate)) {
            $whrr .= " and s.created_on >='$fdate' ";
        }

        $dateformatchange = str_replace("/", "-", $todate);
        $ldate = date('Y-m-d', strtotime($dateformatchange));
        if (!empty($ldate)) {
            $whrr .= " and s.created_on <='$ldate' ";
        }

        if (!empty($consigner)) {
            $whrr .= " and cd.client_name like '%$consigner%'";
        }

        $sql = mysqli_query(
            $conn,
            "SELECT s.*,
                    cd.client_name  AS consignee_name,
                    cdd.client_name AS consignor_name
             FROM stock s
             INNER JOIN client_details cd  ON s.consignee_id = cd.id
             LEFT  JOIN client_details cdd ON s.consignor_id = cdd.id
             WHERE s.stock_num != '' $whrr
             ORDER BY s.id DESC"
        );
        return $sql;
    }

    function getpaidamount($city, $date)
    {
        $conn = $this->conn;
        $whr = '';
        $whrr = '';

        if (!empty($city)) {
            $whrr .= " and s.code='$city' ";
        }

        $dateformatchang = str_replace("/", "-", $date);
        $fdate = date('Y-m-d', strtotime($dateformatchang));
        if (!empty($fdate)) {
            $whrr .= " and s.created_on='$fdate' ";
        }

        $sql = mysqli_query($conn, "SELECT sum(s.amount) as bal FROM stock s WHERE s.stock_num!='' and s.pay_type='2' " . $whrr);
        return $sql;
    }

    function gettopayamount($city, $date)
    {
        $conn = $this->conn;
        $whr = '';
        $whrr = '';

        if (!empty($city)) {
            $whrr .= " and s.code='$city' ";
        }

        $dateformatchang = str_replace("/", "-", $date);
        $fdate = date('Y-m-d', strtotime($dateformatchang));
        if (!empty($fdate)) {
            $whrr .= " and s.created_on='$fdate' ";
        }

        $sql = mysqli_query($conn, "SELECT sum(s.amount) as bal FROM stock s WHERE s.stock_num!='' and s.pay_type='1' " . $whrr);
        return $sql;
    }

    function getadminlorrydetails($city, $date)
    {
        $conn = $this->conn;
        $whr = '';

        if (!empty($city)) {
            $whr .= " and code='$city' ";
        }

        $dateformatchang = str_replace("/", "-", $date);
        $fdate = date('Y-m-d', strtotime($dateformatchang));
        if (!empty($fdate)) {
            $whr .= " and created_on ='$fdate'  ";
        }

        $sql = mysqli_query($conn, "SELECT * FROM lorry_details WHERE id!='' " . $whr . " ORDER BY created_on DESC");
        return $sql;
    }

    function getarrivelorry($date)
    {
        $conn = $this->conn;
        $whr = '';
        $code = $_SESSION['admincode'];

        $dateformatchang = str_replace("/", "-", $date);
        $fdate = date('Y-m-d', strtotime($dateformatchang));
        if ($fdate) {
            $whr .= " and arr_date ='$fdate'  ";
        }

        $sql = mysqli_query($conn, "SELECT * FROM lorry_details WHERE id!='' " . $whr . " and code!='$code' ORDER BY created_on DESC");
        return $sql;
    }

    function getconsignername($consignor)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$consignor' ORDER BY id DESC");
        return $sql;
    }

    function getconsigneename($consignee)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$consignee' ORDER BY id DESC");
        return $sql;
    }

    function getaccountsuer()
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT cd.id, cd.client_name FROM client_details cd INNER JOIN stock s ON s.consignor_id=cd.id WHERE pay_type='3' GROUP BY cd.id");
        return $sql;
    }

    public function getCities()
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT * FROM city_details ORDER BY city ASC");
        $cities = [];
        if ($sql && mysqli_num_rows($sql) > 0) {
            while ($row = mysqli_fetch_assoc($sql)) {
                $cities[] = $row;
            }
        }
        return $cities;
    }


    function getacc()
    {
        $conn = $this->conn;
        $id = $_SESSION['adminid'];
        $sql = mysqli_query($conn, "SELECT * FROM admin WHERE id!='$id' and type=2");
        return $sql;
    }

    function filteruser($city, $fromdate, $todate, $client)
    {
        $conn = $this->conn;
        $whr = '';
        $sql = null;

        // Normalise date format: accept both dd/mm/yyyy and yyyy-mm-dd
        $datefromformatchange = str_replace("/", "-", $fromdate);
        $datetoformatchange = str_replace("/", "-", $todate);
        $fdate = date('Y-m-d', strtotime($datefromformatchange));
        $tdate = date('Y-m-d', strtotime($datetoformatchange));

        // Bug fix: was appending all 3 blocks when both dates set → triple filter → no results
        if (!empty($fromdate) && !empty($todate)) {
            $whr .= " AND s.created_on BETWEEN '$fdate' AND '$tdate'";
        } elseif (!empty($fromdate)) {
            $whr .= " AND s.created_on >= '$fdate'";
        } elseif (!empty($todate)) {
            $whr .= " AND s.created_on <= '$tdate'";
        }

        if (!empty($client)) {
            if (is_numeric($client)) {
                $whr .= " AND s.consignor_id = " . intval($client);
            } else {
                $safe = mysqli_real_escape_string($conn, $client);
                $whr .= " AND consignor.client_name LIKE '%$safe%'";
            }
        }

        if (!empty($city) && $city !== '0') {
            $safe_city = mysqli_real_escape_string($conn, $city);
            $whr .= " AND s.code = '$safe_city'";
        }

        if (!empty($fromdate) || !empty($todate)) {
            // JOIN both consignor & consignee names in one query — no per-row lookups needed
            $sql = mysqli_query(
                $conn,
                "SELECT s.*,
                        consignor.client_name AS consignor_name,
                        consignee.client_name AS consignee_name
                 FROM stock s
                 LEFT JOIN client_details consignor ON consignor.id = s.consignor_id
                 LEFT JOIN client_details consignee ON consignee.id = s.consignee_id
                 WHERE s.pay_type = '3'
                   AND s.delivery_status != 'Cancelled'
                   $whr
                 ORDER BY s.created_on ASC"
            );
        }
        return $sql;
    }

    function filteruser2($city, $fromdate, $todate, $client)
    {
        $conn = $this->conn;
        $whr = '';
        $sql = null;

        $datefromformatchange = str_replace("/", "-", $fromdate);
        $datetoformatchange = str_replace("/", "-", $todate);
        $fdate = date('Y-m-d', strtotime($datefromformatchange));
        $tdate = date('Y-m-d', strtotime($datetoformatchange));

        // Bug fix: was appending all 3 blocks → triple filter → no results
        if (!empty($fromdate) && !empty($todate)) {
            $whr .= " AND s.created_on BETWEEN '$fdate' AND '$tdate'";
        } elseif (!empty($fromdate)) {
            $whr .= " AND s.created_on >= '$fdate'";
        } elseif (!empty($todate)) {
            $whr .= " AND s.created_on <= '$tdate'";
        }

        // Filter by consignee name or ID
        if (!empty($client)) {
            if (is_numeric($client)) {
                $whr .= " AND s.consignee_id = " . intval($client);
            } else {
                $safe = mysqli_real_escape_string($conn, $client);
                $whr .= " AND cd.client_name LIKE '%$safe%'";
            }
        }

        // client_details.client_city stores numeric IDs referencing city_details.id
        if (!empty($city) && $city !== '0') {
            $whr .= " AND cd.client_city = " . intval($city);
        }

        if (!empty($fromdate) || !empty($todate)) {
            $sql = mysqli_query($conn, "SELECT cd.id, cd.client_name, cd.client_city, s.*
                FROM client_details cd
                INNER JOIN stock s ON s.consignee_id = cd.id
                WHERE s.pay_type = '3' $whr");
        }
        return $sql;
    }

    function filterconsignee($fromdate, $todate, $client)
    {
        $conn = $this->conn;
        $whr = '';
        $sql = null;

        $datefromformatchange = str_replace("/", "-", $fromdate);
        $datetoformatchange = str_replace("/", "-", $todate);
        $fdate = date('Y-m-d', strtotime($datefromformatchange));
        $tdate = date('Y-m-d', strtotime($datetoformatchange));

        // Bug fix: if/elseif/else — only one date clause appended
        if (!empty($fromdate) && !empty($todate)) {
            $whr .= " AND s.created_on BETWEEN '$fdate' AND '$tdate'";
        } elseif (!empty($fromdate)) {
            $whr .= " AND s.created_on >= '$fdate'";
        } elseif (!empty($todate)) {
            $whr .= " AND s.created_on <= '$tdate'";
        }

        if (!empty($client)) {
            if (is_numeric($client)) {
                $whr .= " AND s.consignee_id = " . intval($client);
            } else {
                $safe = mysqli_real_escape_string($conn, $client);
                $whr .= " AND cd.client_name LIKE '%$safe%'";
            }
        }

        if (!empty($fromdate) || !empty($todate)) {
            $sql = mysqli_query(
                $conn,
                "SELECT cd.id, cd.client_name, cd.client_city, s.*
                 FROM client_details cd
                 INNER JOIN stock s ON s.consignee_id = cd.id
                 WHERE s.pay_type = '3' AND s.delivery_status != 'Cancelled' $whr"
            );
        }
        return $sql;
    }

    function filterconsignor($fromdate, $todate, $client)
    {
        $conn = $this->conn;
        $sql = null;
        $whr = '';

        $datefromformatchange = str_replace("/", "-", $fromdate);
        $datetoformatchange = str_replace("/", "-", $todate);
        $fdate = date('Y-m-d', strtotime($datefromformatchange));
        $tdate = date('Y-m-d', strtotime($datetoformatchange));

        // Bug fix: if/elseif/else — only one date clause appended
        if (!empty($fromdate) && !empty($todate)) {
            $whr .= " AND s.created_on BETWEEN '$fdate' AND '$tdate'";
        } elseif (!empty($fromdate)) {
            $whr .= " AND s.created_on >= '$fdate'";
        } elseif (!empty($todate)) {
            $whr .= " AND s.created_on <= '$tdate'";
        }

        if (!empty($client)) {
            if (is_numeric($client)) {
                $whr .= " AND s.consignor_id = " . intval($client);
            } else {
                $safe = mysqli_real_escape_string($conn, $client);
                $whr .= " AND cd.client_name LIKE '%$safe%'";
            }
        }

        if (!empty($fromdate) || !empty($todate)) {
            $sql = mysqli_query(
                $conn,
                "SELECT cd.id, cd.client_name, cd.client_city, s.*
                 FROM client_details cd
                 INNER JOIN stock s ON s.consignor_id = cd.id
                 WHERE s.pay_type = '3' AND s.delivery_status != 'Cancelled' $whr"
            );
        }
        return $sql;
    }

    function rateupdate()
    {
        $conn = $this->conn;
        extract($_REQUEST);

        if (!empty($code) && is_array($code) && isset($rate) && is_array($rate)) {
            for ($i = 0; $i < count($code); $i++) {
                $stockNum = trim($code[$i] ?? '');
                $rateVal = floatval($rate[$i] ?? 0); // empty string '' → 0, prevents strict mode error

                if ($stockNum === '')
                    continue; // skip blank entries

                mysqli_query(
                    $conn,
                    "UPDATE stock SET amount='$rateVal' WHERE stock_num='$stockNum'"
                );
            }
        }

        $city = $city ?? '';
        $fromdate = $fromdate ?? '';
        $todate = $todate ?? '';
        $consignor = $consignor ?? '';

        echo "<script>
            var acc = 'printaccount.php?city=" . urlencode($city) . "&from=" . urlencode($fromdate) . "&to=" . urlencode($todate) . "&consignor=" . urlencode($consignor) . "';
            var win = window.open(acc, '_blank');
        </script>";
    }

    function updatereceivedamount($lrno, $id, $stockid, $status)
    {
        $conn = $this->conn;
        extract($_REQUEST);

        $dateformatchanger = str_replace("/", "-", $receiveddate);
        $ledate = date('Y-m-d', strtotime($dateformatchanger));

        $sql = mysqli_query($conn, "UPDATE stock SET received_date='$ledate', received_amount='$receivedamount', comment='$comment', delivery_status='$status' WHERE stock_num='$lrno' and id='$stockid'");

        echo "<script>window.location='viewarrivestockdetails.php?id=$id';</script>";
    }

    function delete_user_details($del)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "DELETE FROM client_details WHERE id='$del'");
        echo "<script>window.location='add-user.php';</script>";
    }

    function delete_assign_details($del)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "DELETE FROM assign_stock WHERE stock_id='$del'");
        echo "<script>window.location='adminlorrydetails.php';</script>";
    }

    function delete_current_details($del)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "DELETE FROM stock WHERE id='$del'");
        echo "<script>window.location='currentstatus.php';</script>";
    }

    function delete_lorry_details($del)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "DELETE FROM lorry_details WHERE id='$del'");
        echo "<script>window.location='adminlorrydetails.php';</script>";
    }

    function select_user_details($id)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$id'");
        return $sql;
    }

    function select_lorry_details($id)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM lorry_details WHERE id='$id'");
        return $sql;
    }

    function select_admin($id)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM admin WHERE id='$id'");
        return $sql;
    }

    function updateuser($id)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $dateformatchang = str_replace("/", "-", $date);
        $dat = date('Y-m-d', strtotime($dateformatchang));

        $sql = mysqli_query($conn, "UPDATE client_details SET client_name='$consignorname', client_address='$consignoraddress', client_city='$consignorcity', client_mobile='$consignorphone', pin_code='$pincode', client_gst='$consignorgst', billing_type='$billing_type', category='$category', client_type='$client_type', update_flag=0 WHERE id='$id'");

        echo "<script>window.location='add-user.php';</script>";
    }

    function adduser()
    {
        $conn = $this->conn;
        extract($_REQUEST);

        $sql = null;
        if (!empty($consignorgst)) {
            $sql = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM client_details WHERE client_gst='$consignorgst'"));
        }
        $clientid = isset($sql['id']) ? $sql['id'] : null;
        $code = $_SESSION['admincode'];
        $type = $_SESSION['type'];

        mysqli_query($conn, "INSERT INTO client_details(client_name, client_address, client_city, client_mobile, pin_code, client_gst, billing_type, category, client_type, rate, category_rate, update_flag) VALUES ('$consignorname', '$consignoraddress', '$consignorcity', '$consignorphone', '$pincode', '$consignorgst', '$billing_type', '$category', '$client_type', '', '', 0)");

        if ($type != 1) {
            echo "<script>window.location='add-user.php';</script>";
        }

        return $clientid;
    }

    function citysequence()
    {
        $conn = $this->conn;
        extract($_REQUEST);

        if (!empty($orderbox)) {
            $mergecity = array_combine($orderbox, $citiesname);
            ksort($mergecity);
            $sequence = implode(",", $mergecity);
            $sql = mysqli_query($conn, "UPDATE lorry_details SET sequence='$sequence', status='$status' WHERE id='$lorryid'");
        }

        echo "<script>window.location='print-lorrystatus.php?lorry=" . $lorryid . "';</script>";
    }

    function updatelorry($id)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $dateformatchange = str_replace("/", "-", $date);
        $dat = date('Y-m-d', strtotime($dateformatchange));

        $sql = mysqli_query($conn, "UPDATE lorry_details SET driver_name='$drivername', driver_phone='$driverno', `to`='$to_lo', lorry_no='$lorryno', created_on='$dat' WHERE id='$id'");

        echo "<script>window.location='add-lorry.php';</script>";
    }

    function getlorrydetailsbydate($date)
    {
        $conn = $this->conn;
        $date = date('Y-m-d', strtotime($date));
        $sql = mysqli_query($conn, "SELECT * FROM lorry_details WHERE created_on='$date'");
        return $sql;
    }

    function getlorrybydate($dates)
    {
        $conn = $this->conn;
        $dateformatchange = str_replace("/", "-", $dates);
        $date = date('Y-m-d', strtotime($dateformatchange));
        $code = $_SESSION['admincode'];

        $sql = mysqli_query($conn, "SELECT * FROM lorry_details WHERE created_on='$date' and code='$code'");

        while ($res = mysqli_fetch_assoc($sql)) {
            $index = $res['id'];
            $sts[$index] = $res['lorry_no'];
        }
        return $sts;
    }

    function getstockbyid($id)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT consignor_name, consignee_name, amount, weight FROM stock WHERE id='$id'");
        return $sql;
    }

    function searchuser($id)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$id'");
        return $sql;
    }

    function getstockdetailsbylrno($id, $code)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $code = $_SESSION['admincode'];

        $sql = mysqli_query($conn, "SELECT stock.*, cd.client_name as consignorname, cd.client_city as consignorcity, cd.client_mobile as consignormob, cd.client_gst as consignorgst, cdd.client_name as consigneename, cdd.client_city as consigneecity, cdd.client_mobile as consigneemob, cdd.client_gst as consigneegst FROM stock LEFT JOIN client_details cd ON stock.consignor_id=cd.id LEFT JOIN client_details cdd ON stock.consignee_id=cdd.id WHERE stock.stock_num='$id' and stock.code='$code'");

        return $sql;
    }

    function getlrcode($id, $code)
    {
        $conn = $this->conn;
        extract($_REQUEST);

        $sql = mysqli_query($conn, "SELECT stock.*, cd.client_name as consignorname, cd.client_city as consignorcity, cd.client_mobile as consignormob, cd.client_gst as consignorgst, cdd.client_name as consigneename, cdd.client_city as consigneecity, cdd.client_mobile as consigneemob, cdd.client_gst as consigneegst FROM stock LEFT JOIN client_details cd ON stock.consignor_id=cd.id LEFT JOIN client_details cdd ON stock.consignee_id=cdd.id WHERE stock.stock_num='$id' and stock.code='$code'");

        return $sql;
    }

    function getstockdetailsbylrnorecevied($lrno)
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $code = $_SESSION['admincode'];

        $sql = mysqli_query($conn, "SELECT stock.*, cd.id as clientid, cd.client_name as consignorname, cd.client_city as consignorcity, cd.client_mobile as consignormob, cd.client_gst as consignorgst, cdd.client_name as consigneename, cdd.client_city as consigneecity, cdd.client_mobile as consigneemob, cdd.client_gst as consigneegst FROM stock LEFT JOIN client_details cd ON stock.consignor_id=cd.id LEFT JOIN client_details cdd ON stock.consignee_id=cdd.id WHERE stock.stock_num='$lrno'");

        return $sql;
    }

    function getlorrybyid($id)
    {
        $conn = $this->conn;
        $sql = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lorry_details WHERE id='$id'"));
        return $sql;
    }

    function getclientname($consignor)
    {
        $conn = $this->conn;
        $whr = '';

        if (is_numeric($consignor) && is_int($consignor)) {
            $whr .= " id = $consignor";
        } else {
            $whr .= "client_name like '%$consignor%'";
        }

        $sql = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM client_details WHERE id='$consignor'"));
        return $sql;
    }

    function getadmin()
    {
        $conn = $this->conn;
        $sql = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admin"));
        return $sql;
    }

    function getlorrystatusbyid($id)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT stock.*, ast.*, cd.client_name as consignorname, cd.client_address as consignoraddress, cdd.client_name as consigneename, cdd.client_address as consigneeaddress, cdd.client_city as city FROM assign_stock ast LEFT OUTER JOIN stock ON stock.id=ast.stock_id LEFT JOIN client_details cd ON stock.consignor_id=cd.id LEFT JOIN client_details cdd ON stock.consignee_id=cdd.id WHERE ast.lorry_id='$id' ORDER BY city, stock.stock_num");

        return $sql;
    }

    function getlorrystatusbyidcity($id)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT stock.*, ast.*, cd.client_name as consignorname, cd.client_address as consignoraddress, cdd.client_name as consigneename, cdd.client_address as consigneeaddress, cdd.client_city as city FROM assign_stock ast LEFT OUTER JOIN stock ON stock.id=ast.stock_id LEFT JOIN client_details cd ON stock.consignor_id=cd.id LEFT JOIN client_details cdd ON stock.consignee_id=cdd.id WHERE ast.lorry_id='$id' GROUP BY city ORDER BY city, stock.stock_num");

        return $sql;
    }

    function getlorrystatusbyidd($id)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT stock.*, ast.*, cd.client_name as consignorname, cd.client_address as consignoraddress, cdd.client_name as consigneename, cdd.client_address as consigneeaddress, cdd.client_city as city FROM assign_stock ast LEFT OUTER JOIN stock ON stock.id=ast.stock_id LEFT JOIN client_details cd ON stock.consignor_id=cd.id LEFT JOIN client_details cdd ON stock.consignee_id=cdd.id WHERE ast.lorry_id='$id' ORDER BY city, stock.stock_num LIMIT 1");

        return $sql;
    }

    function getprofile()
    {
        $conn = $this->conn;
        if (empty($_SESSION['adminid'])) {
            return null; // safe fallback when called from pages without session
        }
        $sql = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admin WHERE id='" . intval($_SESSION['adminid']) . "'"));
        return $sql;
    }

    function cityadmin()
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT * FROM admin WHERE type='2'");
        return $sql;
    }

    function updateprofile()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $img = $hidimg;

        if ($_FILES['img1']['size'] > 0) {
            $uniqueid = time();
            $tempfile = $_FILES['img1']['tmp_name'];
            $img = $uniqueid . $_FILES['img1']['name'];
            move_uploaded_file($tempfile, "images/Logo/" . $img);
        }

        mysqli_query($conn, "UPDATE admin SET company_name='$cname', company_address='$caddress', company_phone='$cphone', company_logo='$img' WHERE id='" . $_SESSION['adminid'] . "'");
        echo "<script>window.location='update-profile.php?update=success';</script>";
    }

    function addadmin()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $img = '';

        if ($_FILES['img1']['size'] > 0) {
            $uniqueid = time();
            $tempfile = $_FILES['img1']['tmp_name'];
            $img = $uniqueid . $_FILES['img1']['name'];
            move_uploaded_file($tempfile, "images/Logo/" . $img);
        }

        mysqli_query($conn, "INSERT INTO admin(username, password, city, code, type, company_name, company_address, company_phone, company_logo) VALUES ('$username', '$password', '$city', '$code', 2, '$companyname', '$companyaddress', '$companyphone', '$img')");
        echo "<script>window.location='superadmin.php?add=success';</script>";
    }

    function updateadmin()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $img = $hidimg;

        if ($_FILES['img1']['size'] > 0) {
            $uniqueid = time();
            $tempfile = $_FILES['img1']['tmp_name'];
            $img = $uniqueid . $_FILES['img1']['name'];
            move_uploaded_file($tempfile, "images/Logo/" . $img);
        }

        mysqli_query($conn, "UPDATE admin SET username='$username', password='$password', city='$city', code='$code', company_name='$companyname', company_address='$companyaddress', company_phone='$companyphone', company_logo='$img' WHERE id='" . $id . "'");
        echo "<script>window.location='superadmin.php?update=success';</script>";
    }

    function updatesavelorry()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $datereplace = str_replace("/", "-", $date);
        $dateformat = date('Y-m-d', strtotime($datereplace));

        mysqli_query($conn, "UPDATE `close_lorry` SET `date`='$dateformat', `return_freight`='$return_freight', `toll_expense`='$toll_expense', `diesel_expense`='$diesel_expense', `kilometer_travelled`='$kilometer_travel', `litres_used`='$litres_used', `cleaner_driver_salary`='$cleaner_driver_salary', `lorry_maintenance`='$lorry_maintenance', `others`='$others', `total_balance`='$total_balance' WHERE invoice_id='$id'");
        echo "<script>window.location='close_lorry.php';</script>";
    }

    function updatesavecloselorry()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $datereplace = str_replace("/", "-", $date);
        $dateformat = date('Y-m-d', strtotime($datereplace));

        mysqli_query($conn, "UPDATE `close_lorry` SET `date`='$dateformat', `lorry_status`='Closed', `return_freight`='$return_freight', `toll_expense`='$toll_expense', `diesel_expense`='$diesel_expense', `kilometer_travelled`='$kilometer_travel', `litres_used`='$litres_used', `cleaner_driver_salary`='$cleaner_driver_salary', `lorry_maintenance`='$lorry_maintenance', `others`='$others', `total_balance`='$total_balance' WHERE invoice_id='$id'");

        echo "<script>window.location='close_lorry.php';</script>";
    }

    function getcloselorry($id)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT * FROM close_lorry WHERE invoice_id='$id'");
        return $sql;
    }

    function billinginsert()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $datefromreplace = str_replace("/", "-", $fromdate);
        $datefromformat = date('Y-m-d', strtotime($datefromreplace));
        $datetoreplace = str_replace("/", "-", $todate);
        $datetoformat = date('Y-m-d', strtotime($datetoreplace));

        $sql = mysqli_fetch_assoc(mysqli_query($conn, "SELECT max(bill_no) as maxid FROM billing_details"));

        if ($sql["maxid"] != '') {
            $bill_no = $sql["maxid"] + 1;
        } else {
            $bill_no = '1001';
        }

        $selecteddate = str_replace("/", "-", $selecteddate);
        $selecteddateformat = date('Y-m-d', strtotime($selecteddate));

        mysqli_query($conn, "INSERT INTO billing_details(bill_no, bill_date, from_date, to_date, consignee_id, consignor_id, lr_id, total_value) VALUES ('$bill_no', '$selecteddateformat', '$datefromformat', '$datetoformat', '$consignee', '$consignor', '$lr_id', '$totalrate')");
    }

    function getallbilling()
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT * FROM billing_details");
        return $sql;
    }

    function getallgroupbilling()
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT consignor_id, sum(total_value) as total_value FROM billing_details GROUP BY consignor_id");
        return $sql;
    }

    function getallgroupstock()
    {
        $conn = $this->conn;
        //$sql = mysqli_query($conn, "SELECT *, sum(total) as total_value FROM stock WHERE pay_type='3' and delete_reason='' and billing_for='1' GROUP BY consignor_id ORDER BY consignor_id ASC");
        $sql = mysqli_query($conn, "
    SELECT consignor_id, SUM(total) AS total_value
    FROM stock
    WHERE pay_type='3'
      AND delete_reason=''
      AND billing_for='1'
    GROUP BY consignor_id
    ORDER BY consignor_id ASC
");

        return $sql;
    }

    function getallgroupstockconsignee()
    {
        $conn = $this->conn;
        //$sql = mysqli_query($conn, "SELECT *, sum(total) as total_value FROM stock WHERE pay_type='3' and delete_reason='' and billing_for='2' GROUP BY consignee_id ORDER BY consignee_id ASC");
        $sql = mysqli_query($conn, "
        SELECT 
            consignee_id,
            SUM(total) AS total_value
        FROM stock
        WHERE pay_type='3'
          AND delete_reason=''
          AND billing_for='2'
        GROUP BY consignee_id
        ORDER BY consignee_id ASC
    ");

        return $sql;
    }

    function receiveamountinsert()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $datefromreplace = str_replace("/", "-", $date);
        $dateformat = date('Y-m-d', strtotime($datefromreplace));

        $consignor_id = empty($consignor_id) ? 0 : $consignor_id;
        $consignee_id = empty($consignee_id) ? 0 : $consignee_id;
        $cash_or_cheque = empty($cash_or_cheque) ? 0 : $cash_or_cheque;
        $tds_deducted = empty($tds_deducted) ? 0 : $tds_deducted;
        $total_amount = empty($total_amount) ? 0 : $total_amount;
        $total_receivable = empty($total_receivable) ? 0 : $total_receivable;

        mysqli_query($conn, "INSERT INTO received_payment(`date`, `consignor_id`, `consignee_id`, `total_value`, `cash_or_cheque_received`, `tds_deducted`, `amount_received`, `description`) VALUES ('$dateformat', '$consignor_id', '$consignee_id', '$total_receivable', '$cash_or_cheque', '$tds_deducted', '$total_amount', '$description')");
    }

    function receivedlist()
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT * FROM received_payment");
        return $sql;
    }

    function apitest($values)
    {
        // Function placeholder - no database operations
    }

    function getadminlist()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM admin WHERE update_flag=0");

        $sqladmins = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admin WHERE update_flag=0"));

        mysqli_query($conn, "UPDATE admin SET update_flag=1 WHERE update_flag=0");

        return $sql;
    }

    function getinvoice()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM add_invoice WHERE update_flag=0");
        mysqli_query($conn, "UPDATE add_invoice SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getaccount()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM account WHERE update_flag=0");
        mysqli_query($conn, "UPDATE account SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getassign_stock()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM assign_stock WHERE update_flag=0");
        mysqli_query($conn, "UPDATE assign_stock SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getbalance()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM balance WHERE update_flag=0");
        mysqli_query($conn, "UPDATE balance SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getbilling_details()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM billing_details WHERE update_flag=0");
        mysqli_query($conn, "UPDATE billing_details SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getcategory()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM category WHERE update_flag=0");
        mysqli_query($conn, "UPDATE category SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getchitta_book()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM chitta_book WHERE update_flag=0");
        mysqli_query($conn, "UPDATE chitta_book SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getcitylist()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM city WHERE update_flag=0");
        mysqli_query($conn, "UPDATE city SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getcity_details()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM city_details WHERE update_flag=0");
        mysqli_query($conn, "UPDATE city_details SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getclient_details()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM client_details WHERE update_flag=0");
        mysqli_query($conn, "UPDATE client_details SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getclose_lorry()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM close_lorry WHERE update_flag=0");
        mysqli_query($conn, "UPDATE close_lorry SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getnewinvoice()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM invoice WHERE update_flag=0");
        mysqli_query($conn, "UPDATE invoice SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getlorry_details()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM lorry_details WHERE update_flag=0");
        mysqli_query($conn, "UPDATE lorry_details SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getreceived_payment()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM received_payment WHERE update_flag=0");
        mysqli_query($conn, "UPDATE received_payment SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function getstock()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM stock WHERE update_flag=0");
        mysqli_query($conn, "UPDATE stock SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function gettravel()
    {
        $conn = $this->conn;
        extract($_REQUEST);
        $sql = mysqli_query($conn, "SELECT * FROM travel WHERE update_flag=0");
        mysqli_query($conn, "UPDATE travel SET update_flag=1 WHERE update_flag=0");
        return $sql;
    }

    function receivedlistconsignee($consignee)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT sum(amount_received) as totalreceived FROM received_payment WHERE consignee_id='" . $consignee . "' GROUP BY consignee_id");
        return $sql;
    }

    function receivedlistconsignor($consignor)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "SELECT sum(amount_received) as totalreceived FROM received_payment WHERE consignor_id='" . $consignor . "' GROUP BY consignor_id");
        return $sql;
    }

    function deletebilling($deleteid)
    {
        $conn = $this->conn;
        $sql = mysqli_query($conn, "DELETE FROM billing_details WHERE id='" . $deleteid . "'");
        echo "<script>window.location='viewbilling.php';</script>";
    }

    public function getcity()
    {
        $sql = "SELECT * FROM city_details ORDER BY city ASC";
        $result = mysqli_query($this->conn, $sql);

        return $result; // mysqli result set
    }


    public function getCityName($city_id)
    {
        $conn = $this->conn;
        $city_id = mysqli_real_escape_string($conn, $city_id);

        $query = "SELECT city FROM city_details WHERE id = '$city_id'";
        $run = mysqli_query($conn, $query);

        if ($run && mysqli_num_rows($run) > 0) {
            $data = mysqli_fetch_assoc($run);
            return $data['city'];
        }
        return "";
    }
    public function getinvoicestockbycity($consigneecity)
    {
        $conn = $this->conn;
        $date = date('Y-m-d', time());
        $code = $_SESSION['admincode'] ?? '';
        $sts = [];

        $consigneecity = mysqli_real_escape_string($conn, $consigneecity);

        $cit = mysqli_query($conn, "SELECT * FROM city WHERE main_city='$consigneecity'");
        $city = mysqli_fetch_assoc($cit);
        $currentcityid = '';

        if (empty($city)) {
            $citarray = mysqli_query($conn, "SELECT * FROM city");
            while ($rescity = mysqli_fetch_assoc($citarray)) {
                $rescityarray = explode(",", $rescity['sub_city']);
                foreach ($rescityarray as $singlecity) {
                    if ($singlecity == $consigneecity) {
                        $currentcityid = $rescity["main_city"];
                    }
                }
            }
        } else {
            $currentcityid = $consigneecity;
        }

        $currentcityid = mysqli_real_escape_string($conn, $currentcityid);
        $code = mysqli_real_escape_string($conn, $code);

        $sql = mysqli_query($conn, "SELECT * FROM add_invoice WHERE code='$code' AND status='Open' AND city_id='$currentcityid'");
        if ($sql && mysqli_num_rows($sql) > 0) {
            while ($res = mysqli_fetch_assoc($sql)) {
                $index = $res['id'];
                $sts[$index] = $res['lorry_no'] . "-" . $res['tocity'];
            }
        }
        return $sts;
    }

    public function getLastStockNum($code)
    {
        $stmt = $this->conn->prepare("SELECT MAX(stock_num) AS snum FROM stock WHERE code = ?");
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row && $row['snum'] != null) {
            return $row['snum'];
        } else {
            return null; // No stock found for this code
        }
    }

    public function selectUserDetails($id)
    {
        $conn = $this->conn;

        $id = mysqli_real_escape_string($conn, $id);

        $qry = "SELECT * FROM client_details WHERE id='$id' LIMIT 1";
        $run = mysqli_query($conn, $qry);

        if ($run && mysqli_num_rows($run) > 0) {
            return mysqli_fetch_assoc($run);
        }

        return null;
    }

}


?>