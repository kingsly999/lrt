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
    <title>Hub Scanner Tracker</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="js/jquery-3.3.2.min.js"></script>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Include html5-qrcode for browser-based scanning -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        .scanner-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .success-flash {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            display: none;
            margin-top: 15px;
            text-align: center;
        }

        .error-flash {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            display: none;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>

<body style="background-color: #f4f6f9;">

    <div class="container mt-4 mb-5">
        <div class="scanner-container">
            <h3 class="text-center" style="color:#663399;">LRT Track & Scan Hub</h3>
            <hr>

            <div class="form-group pb-2">
                <label><strong>Location/Hub Name:</strong></label>
                <input type="text" id="location_name" class="form-control" placeholder="e.g. Chennai Main Hub"
                    value="Chennai Main Hub" required>
            </div>

            <div class="form-group pb-3">
                <label><strong>Event Type:</strong></label>
                <select id="event_type" class="form-control">
                    <option value="PACKED">Packed at Warehouse</option>
                    <option value="SHIPPED">Shipped to Courier</option>
                    <option value="PICKED_UP">Picked up by Courier</option>
                    <option value="REACHED_ORIGIN_HUB" selected>Reached Origin Central Hub</option>
                    <option value="DEPARTED_ORIGIN_HUB">Departed from Origin Hub</option>
                    <option value="IN_TRANSIT">In Transit</option>
                    <option value="REACHED_DEST_HUB">Reached Destination Sorting Facility</option>
                    <option value="REACHED_LOCAL_HUB">Reached Destination Local Hub</option>
                </select>
            </div>

            <!-- QR Scanner Region -->
            <div id="reader" style="width:100%; min-height: 250px; border: 2px dashed #ccc; background:#f9f9f9;"></div>

            <div class="mt-4 text-center">
                <p class="text-muted">Or manually enter LR Number below:</p>
                <div class="input-group">
                    <input type="text" id="manual_lr" class="form-control" placeholder="LR Number (e.g. CBE1001)">
                    <div class="input-group-append">
                        <button class="btn btn-primary" id="btn_manual_scan"
                            style="background-color:#663399; border-color:#663399;">Manual Submit</button>
                    </div>
                </div>
            </div>

            <div class="success-flash" id="success_msg">✅ LR Scanned & Logged Successfully!</div>
            <div class="error-flash" id="error_msg">⚠️ Error processing scan.</div>

        </div>
    </div>

    <script>
        const processScan = (lr_number) => {
            let event_type = $("#event_type").val();
            let location_name = $("#location_name").val();

            if (!location_name) {
                alert("Please enter a Hub/Location Name!");
                return;
            }

            $.ajax({
                url: "ajax_tracking.php",
                type: "POST",
                data: {
                    action: "scan_event",
                    lr_number: lr_number,
                    event_type: event_type,
                    location_name: location_name
                },
                success: function (response) {
                    let res = JSON.parse(response);
                    if (res.status === 'success') {
                        $("#success_msg").text(`✅ LR [${lr_number}] -> ${event_type} Successfully!`).fadeIn().delay(3000).fadeOut();
                        // Optional beep sound on success
                        var audio = new Audio('https://www.soundjay.com/button/beep-07.wav');
                        audio.play();

                    } else {
                        $("#error_msg").text(`⚠️ ${res.message}`).fadeIn().delay(3000).fadeOut();
                    }
                },
                error: function () {
                    $("#error_msg").text(`⚠️ Server error occurred.`).fadeIn().delay(3000).fadeOut();
                }
            });
        };

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { 
                fps: 10,
                formatsToSupport: [ 
                    Html5QrcodeSupportedFormats.CODE_128, 
                    Html5QrcodeSupportedFormats.QR_CODE 
                ],
                experimentalFeatures: {
                    useBarCodeDetectorIfSupported: true
                }
            },
        /* verbose= */ false);

        html5QrcodeScanner.render((decodedText, decodedResult) => {
            // Handle successful scan
            console.log(`Scan result: ${decodedText}`);
            html5QrcodeScanner.pause();
            processScan(decodedText);

            // Wait 3 seconds before allowing the next scan to prevent duplicate spam
            setTimeout(() => {
                html5QrcodeScanner.resume();
            }, 3000);

        }, (errorMessage) => {
            // parse errors ignored to avoid spamming console
        });

        // Handle Manual Input Button
        $("#btn_manual_scan").click(function () {
            let lr = $("#manual_lr").val();
            if (lr) {
                processScan(lr);
                $("#manual_lr").val('');
            }
        });
    </script>

</body>

</html>