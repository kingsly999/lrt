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
    <title>Batch Hub Arrival Scanner</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="js/jquery-3.3.2.min.js"></script>
    <link rel="stylesheet" href="css/bootstrap.min.css">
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
            <h3 class="text-center" style="color:#663399;">Batch & Invoice Hub Scanner</h3>
            <hr>

            <div class="alert alert-info py-2" style="font-size: 14px;">
                <strong><i class="fas fa-info-circle"></i> Batch Update:</strong> Scan or type an <b>Invoice Number</b> here to instantly log a tracking event for <b>every LR</b> connected to that invoice.
            </div>

            <div class="form-group pb-2 mt-3">
                <label><strong>Location/Hub Name:</strong></label>
                <input type="text" id="location_name" class="form-control" placeholder="e.g. Coimbatore Hub"
                    value="" required>
            </div>

            <div class="form-group pb-3">
                <label><strong>Batch Event Type:</strong></label>
                <select id="event_type" class="form-control">
                    <option value="REACHED_DEST_HUB" selected>Reached Destination Sorting Facility</option>
                    <option value="REACHED_LOCAL_HUB">Reached Local Delivery Hub</option>
                    <option value="DEPARTED_ORIGIN_HUB">Departed from Origin Hub</option>
                </select>
            </div>

            <div class="mt-2 text-center">
                <label class="text-muted font-weight-bold">Scan or Enter Invoice Number:</label>
                <div class="input-group">
                    <input type="text" id="manual_invoice" class="form-control" placeholder="Invoice Number (e.g. 2940)" style="font-size:18px; text-align:center;">
                    <div class="input-group-append">
                        <button class="btn btn-primary px-4" id="btn_manual_scan"
                            style="background-color:#663399; border-color:#663399; font-weight:bold;">Submit Batch</button>
                    </div>
                </div>
            </div>

            <div class="success-flash" id="success_msg">✅ Batch Update logged Successfully!</div>
            <div class="error-flash" id="error_msg">⚠️ Error processing scan.</div>

        </div>
    </div>

    <script>
        $(document).ready(function() {
            const processBatchScan = (invoice_no) => {
                let event_type = $("#event_type").val();
                let location_name = $("#location_name").val();

                if (!location_name || !invoice_no) {
                    alert("Please enter both a Location Name and an Invoice Number!");
                    return;
                }

                // Disable button and input to prevent duplicate spamming
                $("#btn_manual_scan").prop('disabled', true);
                $("#manual_invoice").prop('disabled', true);

                $.ajax({
                    url: "ajax_tracking.php",
                    type: "POST",
                    data: {
                        action: "batch_scan_event",
                        invoice_no: invoice_no,
                        event_type: event_type,
                        location_name: location_name
                    },
                    success: function (response) {
                        try {
                            let res = JSON.parse(response);
                            if (res.status === 'success') {
                                $("#success_msg").text(res.message).fadeIn().delay(4000).fadeOut();
                                
                                // Optional beep sound on success
                                var audio = new Audio('https://www.soundjay.com/button/beep-07.wav');
                                audio.play().catch(e => {});

                                // Clear input for next scan
                                $("#manual_invoice").val("").focus();

                            } else {
                                $("#error_msg").text(`⚠️ ${res.message}`).fadeIn().delay(4000).fadeOut();
                                $("#manual_invoice").val("").focus();
                            }
                        } catch (err) {
                            $("#error_msg").text(`⚠️ Response Parse Error.`).fadeIn().delay(3000).fadeOut();
                        }
                    },
                    error: function () {
                        $("#error_msg").text(`⚠️ Server connectivity error occurred.`).fadeIn().delay(3000).fadeOut();
                    },
                    complete: function() {
                        // Re-enable input after 1.5 seconds minimum buffer
                        setTimeout(function() {
                            $("#btn_manual_scan").prop('disabled', false);
                            $("#manual_invoice").prop('disabled', false).focus();
                        }, 1500);
                    }
                });
            };

            // Process via button click
            $("#btn_manual_scan").click(function() {
                let inv = $("#manual_invoice").val().trim();
                if(inv) processBatchScan(inv);
            });

            // Process via Scanner Enter key press
            $("#manual_invoice").on("keypress", function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    let inv = $(this).val().trim();
                    if(inv) processBatchScan(inv);
                }
            });
            
            // Auto focus on load
            $("#manual_invoice").focus();
        });
    </script>
</body>
</html>
