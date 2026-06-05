<?php
require_once "header.php";
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

$obj = new user();
$conn = $obj->getConnection();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Delivery Agent Portal</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="js/jquery-3.3.2.min.js"></script>
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        .delivery-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .gps-status {
            font-size: 12px;
            color: #666;
            text-align: right;
        }

        .gps-active {
            color: #28a745;
            font-weight: bold;
        }

        .gps-loading {
            color: #ffc107;
            font-weight: bold;
        }
    </style>
</head>

<body style="background-color: #f4f6f9;">

    <div class="container mt-4 mb-5">
        <div class="delivery-container">
            <h3 class="text-center" style="color:#28a745;">LRT Delivery Agent Portal</h3>
            <p class="gps-status" id="gps-indicator">GPS <span class="gps-loading">Checking Location... 📍</span></p>
            <hr>

            <div class="form-group pb-3">
                <label><strong>Mode:</strong></label>
                <select id="event_type" class="form-control">
                    <option value="OUT_FOR_DELIVERY">🚚 Set Package as OUT FOR DELIVERY</option>
                    <option value="DELIVERED">✅ Mark Package as DELIVERED</option>
                </select>
            </div>

            <div class="form-group pb-3" id="otp_div" style="display:none;">
                <label><strong>Customer OTP / Signature Code:</strong></label>
                <input type="number" id="customer_otp" class="form-control" placeholder="Enter OTP (Optional Demo)">
                <small class="text-muted">Required when Marking as Delivered</small>
            </div>

            <div class="form-group pb-3">
                <label><strong>LR Number:</strong></label>
                <input type="text" id="lr_num_box" class="form-control" placeholder="Enter or Scan LR" required>
            </div>

            <button class="btn btn-success btn-lg btn-block" id="btn_process" style="height: 60px;">PROCESS LR
                UPDATE</button>

            <div id="status_alert" class="alert mt-4" style="display:none;"></div>
        </div>
    </div>

    <script>
        let currentLat = null;
        let currentLng = null;
        let locationName = "Local Delivery Route";

        // 4. GPS TRACKING PORTION
        if (navigator.geolocation) {
            // Watch for real-time location changes
            navigator.geolocation.watchPosition(
                (position) => {
                    currentLat = position.coords.latitude;
                    currentLng = position.coords.longitude;
                    $("#gps-indicator").html('GPS <span class="gps-active">Locked & Active 🌍</span>');
                    console.log("GPS Updated: ", currentLat, currentLng);
                },
                (error) => {
                    $("#gps-indicator").html('GPS <span class="text-danger">Disabled/Denied ❌</span>');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        $("#event_type").change(function () {
            if ($(this).val() === 'DELIVERED') {
                $("#otp_div").slideDown();
            } else {
                $("#otp_div").slideUp();
            }
        });

        // Handle Submission
        $("#btn_process").click(function () {
            let lr = $("#lr_num_box").val().trim();
            let event = $("#event_type").val();
            let otp = $("#customer_otp").val();

            if (!lr) {
                alert("Please enter an LR Number first.");
                return;
            }

            if (event === "DELIVERED" && !otp) {
                // Optional strict check for OTP (Can be disabled)
                let confirmDeliver = confirm("No OTP provided. Force Mark as Delivered?");
                if (!confirmDeliver) return;
            }

            // Send AJAX including GPS coordinates!
            $.ajax({
                url: "ajax_tracking.php",
                type: "POST",
                data: {
                    action: "scan_event",
                    lr_number: lr,
                    event_type: event,
                    location_name: locationName,
                    latitude: currentLat,
                    longitude: currentLng
                },
                success: function (response) {
                    let res = JSON.parse(response);
                    let alertBox = $("#status_alert");

                    if (res.status === 'success') {
                        alertBox.removeClass("alert-danger").addClass("alert-success").text("✅ Update Sent! " + event).fadeIn().delay(3000).fadeOut();
                        $("#lr_num_box").val(''); // clear
                        $("#customer_otp").val('');
                    } else {
                        alertBox.removeClass("alert-success").addClass("alert-danger").text("⚠️ " + res.message).fadeIn().delay(3000).fadeOut();
                    }
                },
                error: function () {
                    $("#status_alert").removeClass("alert-success").addClass("alert-danger").text("Server communication error.").fadeIn().delay(3000).fadeOut();
                }
            });
        });
    </script>

</body>

</html>