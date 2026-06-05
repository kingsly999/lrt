<?php
require_once "Database/clsuser.php";
$obj = new user();
$conn = $obj->getConnection();

$lr_number_input = $_GET['lr'] ?? '';
$tracking_data = [];
$error_msg = "";
$stock_info = null;

if ($lr_number_input) {
    // Basic validation & cleanup
    $lr_clean = preg_replace('/[^a-zA-Z0-9]/', '', $lr_number_input);
    // Extract numbers only for stock table bridging
    $stock_num_clean = preg_replace('/[^0-9]/', '', $lr_clean);

    // Check if tracking events exist
    $query = mysqli_query($conn, "SELECT event_type, location_name, timestamp, latitude, longitude 
                                    FROM tracking_events 
                                    WHERE lr_number='$lr_clean' 
                                    ORDER BY timestamp DESC");

    if ($query && mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            $tracking_data[] = $row;
        }

        // Fetch deep customer details
        $stock_q = mysqli_query($conn, "
            SELECT s.*, 
                   c.client_name as dest_client, c.client_mobile as dest_phone, dest_city.city as dest_city_name,
                   org.client_name as org_client, org_city.city as org_city_name
            FROM stock s
            LEFT JOIN client_details c ON s.consignee_id = c.id
            LEFT JOIN city_details dest_city ON c.client_city = dest_city.id
            LEFT JOIN client_details org ON s.consignor_id = org.id
            LEFT JOIN city_details org_city ON org.client_city = org_city.id
            WHERE s.stock_num = '$stock_num_clean' LIMIT 1
        ");
        if ($stock_q && mysqli_num_rows($stock_q) > 0) {
            $stock_info = mysqli_fetch_assoc($stock_q);
        }

    } else {
        $error_msg = "No tracking information found for LR: <strong>$lr_clean</strong>. Please ensure the number is correct.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LRT Real-Time Delivery Tracking</title>
    <!-- Use Bootstrap 4 for robust compatibility and standard UI elements -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for modern icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f7f9fc;
            font-family: 'Inter', sans-serif;
            color: #333;
        }

        .header-logo-area {
            background-color: #7E3A97;
            /* Exact matching brand purple */
            padding: 15px 30px;
            color: white;
            display: flex;
            align-items: center;
        }

        /* Search Section */
        .search-container {
            max-width: 500px;
            margin: 30px auto;
        }

        /* Order Info Top Card */
        .info-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin: 0 auto 30px auto;
            max-width: 750px;
            overflow: hidden;
            border: 1px solid #eee;
        }

        .info-card-header {
            background-color: #7E3A97;
            /* Brand Purple */
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .info-card-header h5 {
            margin: 0;
            font-size: 14px;
            font-weight: 400;
            color: #e4c4ed;
        }

        .info-card-header h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .info-card-header .est-delivery {
            text-align: right;
        }

        .info-card-body {
            padding: 25px;
        }

        .icon-box {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #f0edf4;
            color: #7E3A97;
            margin-right: 15px;
            font-size: 14px;
        }

        .customer-row {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .detail-label {
            font-size: 12px;
            color: #888;
            margin: 0;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 500;
            color: #222;
            margin: 0;
        }

        .route-path {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .route-city {
            font-weight: 600;
            font-size: 14px;
            color: #333;
        }

        .route-state {
            font-size: 12px;
            color: #888;
        }

        .route-line {
            flex-grow: 1;
            height: 1px;
            background: #ddd;
            margin: 0 20px;
            position: relative;
        }

        .route-line::after {
            content: "→";
            position: absolute;
            left: 50%;
            top: -11px;
            font-size: 16px;
            color: #bbb;
            background: white;
            padding: 0 5px;
            transform: translateX(-50%);
        }

        .bottom-details {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        /* Timeline Card */
        .timeline-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin: 0 auto;
            max-width: 750px;
            padding: 30px;
            border: 1px solid #eee;
        }

        .timeline-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .live-dot {
            height: 8px;
            width: 8px;
            background-color: #28a745;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
            box-shadow: 0 0 6px #28a745;
        }

        .live-text {
            color: #28a745;
            font-size: 13px;
            font-weight: 500;
        }

        /* Modern Vertical Timeline Elements */
        .modern-timeline {
            position: relative;
            padding-left: 20px;
        }

        .modern-timeline::before {
            content: '';
            position: absolute;
            left: 35px;
            top: 15px;
            bottom: 0;
            width: 2px;
            background: #e0e0e0;
        }

        .tl-item {
            position: relative;
            margin-bottom: 30px;
            display: flex;
            align-items: flex-start;
            z-index: 10;
        }

        .tl-item:last-child {
            margin-bottom: 0;
        }

        /* The Circle Indicator */
        .tl-indicator {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fff;
            border: 2px solid #e0e0e0;
            color: #999;
            margin-right: 20px;
            z-index: 2;
            flex-shrink: 0;
            margin-top: 5px;
        }

        /* Completed/Active Stage */
        .tl-item.completed .tl-indicator {
            background: #7E3A97;
            border-color: #7E3A97;
            color: #fff;
        }

        /* Completed Line segment above component */
        .tl-item.completed+.tl-item.completed::after {
            content: '';
            position: absolute;
            left: 15px;
            top: -35px;
            height: 40px;
            width: 2px;
            background: #7E3A97;
            z-index: 1;
        }

        /* Content Box */
        .tl-content {
            flex-grow: 1;
            background: transparent;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fafafa;
        }

        .tl-item.completed .tl-content {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            border-color: #f1e6f5;
        }

        .tl-desc h5 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
            color: #333;
        }

        .tl-item.completed .tl-desc h5 {
            color: #7E3A97;
        }

        .tl-desc p {
            font-size: 13px;
            color: #777;
            margin: 0;
        }

        .tl-time {
            text-align: right;
            font-size: 12px;
            color: #888;
            white-space: nowrap;
            margin-left: 15px;
        }
    </style>
</head>

<body>

    <div class="header-logo-area">
        <h4 style="margin:0; font-weight:bold;">LRT Logistics Real-time Delivery Tracking</h4>
        <?php if (!empty($_SESSION['admin'])): ?>
            <a href="dashboard.php" class="btn btn-sm btn-light ml-auto" style="color:#7E3A97;"><b>Return to Admin</b></a>
        <?php endif; ?>
    </div>

    <!-- Search Box for Customer (Always visible) -->
    <div class="container">
        <div class="search-container">
            <form action="" method="GET">
                <div class="input-group input-group-lg shadow-sm">
                    <input type="text" class="form-control" name="lr" placeholder="Enter LR Tracking #"
                        value="<?php echo htmlspecialchars($lr_number_input); ?>" required style="font-size: 15px;">
                    <div class="input-group-append">
                        <button class="btn" type="submit" style="background-color: #7E3A97; color: white;">
                            Search <i class="fas fa-search ml-1"></i>
                        </button>
                    </div>
                </div>
            </form>
            <?php if ($error_msg): ?>
                <div class="alert alert-danger mt-3 text-center" style="font-size:14px;"><i
                        class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
            <?php endif; ?>
        </div>
    </div>


    <?php if (!empty($tracking_data)):
        // We will reverse tracking data so chronological origin is at the top OR bottom.
        // Your UI design screenshot shows new events at the TOP (top is most recent), and origin at BOTTOM.
        // Actually, the amazon screenshot shows top-to-bottom reading path: 
        //    Order Placed -> Packed -> Shipped -> Hub -> Delivered. 
        // So chronological Order Placed is TOP. That means we must REVERSE our DESC array to ASC.
        $chronological_events = array_reverse($tracking_data);

        $customer_name = $stock_info['dest_client'] ?? 'Valued Customer';
        $customer_phone = $stock_info['dest_phone'] ?? 'Number Hidden';
        $origin_city = $stock_info['org_city_name'] ?? 'LRT Origin Hub';
        $dest_city = $stock_info['dest_city_name'] ?? 'LRT Destination Hub';
        $creation_date = $stock_info['created_on'] ? date("M d, Y", strtotime($stock_info['created_on'])) : 'TBD';
        $weight_kg = (float) ($stock_info['weight'] ?? 0);

        // Calculate an estimated delivery date (naive estimation: Creation + 3 days)
        $est_time = strtotime($creation_date) + (3 * 24 * 60 * 60);
        $est_delivery = date("M d, Y", $est_time);
        ?>
        <div class="container pb-5">

            <!-- TOP INFO CARD -->
            <div class="info-card">
                <div class="info-card-header">
                    <div>
                        <h5>Tracking Number</h5>
                        <h4><i class="fas fa-cube mr-2"></i> <?php echo htmlspecialchars($lr_clean); ?></h4>
                    </div>
                    <div class="est-delivery">
                        <h5>Estimated Delivery</h5>
                        <h4><?php echo $est_delivery; ?></h4>
                    </div>
                </div>
                <div class="info-card-body">

                    <div class="customer-row">
                        <div class="icon-box"><i class="far fa-user"></i></div>
                        <div>
                            <p class="detail-label">Customer</p>
                            <p class="detail-value"><?php echo htmlspecialchars($customer_name); ?></p>
                            <p class="detail-label mt-1"><i class="fas fa-phone-alt"></i> +91
                                <?php echo htmlspecialchars($customer_phone); ?>
                            </p>
                        </div>
                    </div>

                    <div class="route-path">
                        <div class="icon-box"><i class="fas fa-map-marker-alt"></i></div>
                        <div style="flex-grow:1; display:flex; align-items:center;">
                            <div style="flex:1;">
                                <p class="detail-label">Route Origin</p>
                                <p class="route-city"><?php echo htmlspecialchars($origin_city); ?></p>
                            </div>
                            <div class="route-line"></div>
                            <div style="flex:1; text-align:right;">
                                <p class="detail-label">Destination</p>
                                <p class="route-city"><?php echo htmlspecialchars($dest_city); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="bottom-details">
                        <div>
                            <p class="detail-label">Order Date</p>
                            <p class="detail-value"><i class="far fa-calendar-alt"></i> <?php echo $creation_date; ?></p>
                        </div>
                        <div>
                            <p class="detail-label">Weight</p>
                            <p class="detail-value"><?php echo $weight_kg; ?> kg</p>
                        </div>
                        <div>
                            <p class="detail-label">Dimensions / Items</p>
                            <p class="detail-value">
                                <?php echo htmlspecialchars($stock_info['desc_no_of_items'] ?? 'Standard'); ?>
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- TIMELINE CARD -->
            <div class="timeline-card">

                <div class="timeline-header">
                    <h4 style="margin:0; font-size:18px; font-weight:700;">Complete Tracking Timeline</h4>
                    <div>
                        <span class="live-dot"></span><span class="live-text">Live Tracking</span>
                    </div>
                </div>

                <div class="modern-timeline">
                    <?php
                    // ─── Define the 12-stage blueprint ───
                    $blueprint = [
                        'ORDER_PLACED'       => ['icon' => 'fas fa-check',           'title' => 'Order Placed',                                'desc' => 'Order has been placed and payment confirmed'],
                        'ORDER_CONFIRMED'    => ['icon' => 'fas fa-check',           'title' => 'Order Confirmed',                             'desc' => 'Order assigned to warehouse for processing. Shipment ID created.'],
                        'PACKED'             => ['icon' => 'fas fa-box',             'title' => 'Packed',                                      'desc' => 'Item picked and packed. Barcode scanned at warehouse.'],
                        'SHIPPED'            => ['icon' => 'far fa-clock',           'title' => 'Shipped',                                     'desc' => 'Package handed over to logistics partner'],
                        'PICKED_UP'          => ['icon' => 'fas fa-box-open',        'title' => 'Picked up by courier',                        'desc' => 'Package collected by delivery partner'],
                        'REACHED_ORIGIN_HUB' => ['icon' => 'fas fa-building',        'title' => "Reached {$origin_city} Central Hub",          'desc' => 'Package arrived at sorting facility'],
                        'DEPARTED_ORIGIN_HUB'=> ['icon' => 'fas fa-building',        'title' => "Departed from {$origin_city} Hub",            'desc' => 'Package dispatched to destination city'],
                        'IN_TRANSIT'         => ['icon' => 'fas fa-truck',           'title' => 'In Transit',                                  'desc' => "Package is on the way to {$dest_city}", 'subtext' => "{$origin_city} to {$dest_city} Route"],
                        'REACHED_DEST_HUB'   => ['icon' => 'fas fa-building',        'title' => "Reached {$dest_city} Sorting Facility",       'desc' => 'Package arrived at destination city hub'],
                        'REACHED_LOCAL_HUB'  => ['icon' => 'fas fa-building',        'title' => "Reached {$dest_city} Local Hub",              'desc' => 'Package moved to local delivery hub'],
                        'OUT_FOR_DELIVERY'   => ['icon' => 'fas fa-location-arrow',  'title' => 'Out for Delivery',                            'desc' => 'Package is out for delivery. GPS tracking active.'],
                        'DELIVERED'          => ['icon' => 'fas fa-home',            'title' => 'Delivered',                                   'desc' => 'Package successfully delivered and confirmed']
                    ];

                    // ─── Map DB events to fast-lookup array ───
                    $completed_events = [];
                    foreach ($chronological_events as $ev) {
                        $completed_events[$ev['event_type']] = $ev;
                    }
                    // ORDER_PLACED always auto-complete using LR creation date
                    $completed_events['ORDER_PLACED'] = [
                        'timestamp'     => ($stock_info['created_on'] ? $stock_info['created_on'] . ' 00:00:00' : date('Y-m-d H:i:s')),
                        'location_name' => 'Online Portal'
                    ];

                    // ─── STEP 1: Find the index of the LAST completed stage in the blueprint ───
                    $blueprint_keys = array_keys($blueprint);
                    $last_completed_index = -1;
                    foreach ($blueprint_keys as $idx => $key) {
                        if (isset($completed_events[$key])) {
                            $last_completed_index = $idx;
                        }
                    }

                    // ─── STEP 2: Render each stage with smart skip-hiding ───
                    foreach ($blueprint as $key => $data) {
                        $current_index = array_search($key, $blueprint_keys);
                        $is_completed  = isset($completed_events[$key]);
                        $is_future     = ($current_index > $last_completed_index);
                        $is_skipped    = (!$is_completed && !$is_future);

                        // HIDE skipped steps entirely
                        if ($is_skipped) { continue; }

                        $tl_class    = $is_completed ? "completed" : "";
                        $ic_color    = $is_completed ? "" : "color:#ccc; border-color:#ddd;";
                        $bg_color    = $is_completed ? "" : "background:#fcfcfc;";
                        $title_color = $is_completed ? "" : "color:#888; font-weight:500;";
                        $desc_color  = $is_completed ? "" : "color:#bbb;";

                        $date_string = "";
                        $db_event    = null;
                        if ($is_completed) {
                            $db_event    = $completed_events[$key];
                            $date_string = date("M d, Y h:i A", strtotime($db_event['timestamp']));
                        }
                        ?>

                        <div class="tl-item <?php echo $tl_class; ?>">
                            <div class="tl-indicator" style="<?php echo $ic_color; ?>"><i class="<?php echo $data['icon']; ?>"></i></div>
                            <div class="tl-content" style="<?php echo $bg_color; ?>">
                                <div class="tl-desc">
                                    <h5 style="<?php echo $title_color; ?>"><?php echo $data['title']; ?></h5>
                                    <p style="<?php echo $desc_color; ?>"><?php echo $data['desc']; ?></p>

                                    <?php if ($is_completed && !empty($db_event['location_name'])): ?>
                                        <p style="font-size: 11px; margin-top:4px; color:#888;"><i class="fas fa-map-marker-alt" style="color:#aaa;"></i> <?php echo htmlspecialchars($db_event['location_name']); ?></p>
                                    <?php endif; ?>

                                    <?php if (!$is_completed && isset($data['subtext'])): ?>
                                        <p style="font-size: 11px; margin-top:4px; color:#bbb;"><i class="fas fa-map-marker-alt" style="color:#ccc;"></i> <?php echo $data['subtext']; ?></p>
                                    <?php elseif ($is_completed && isset($data['subtext'])): ?>
                                        <p style="font-size: 11px; margin-top:4px; color:#888;"><i class="fas fa-map-marker-alt" style="color:#aaa;"></i> <?php echo $data['subtext']; ?></p>
                                    <?php endif; ?>

                                    <?php if ($is_completed && !empty($db_event['latitude'])): ?>
                                        <p style="color:#28a745; margin-top:3px; font-size: 11px;"><i class="fas fa-satellite-dish"></i> Live GPS Ping Confirmed</p>
                                    <?php endif; ?>
                                </div>
                                <div class="tl-time">
                                    <?php echo $date_string; ?>
                                </div>
                            </div>
                        </div>

                    <?php } ?>
 



                </div>

            </div>
        </div>
    <?php endif; ?>

</body>

</html>