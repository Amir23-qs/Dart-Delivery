<?php
require '../Soft/PHP/include-db.php';

// Default values if no ID is found
$shipment_found = false;
$error_msg = "";

if (isset($_GET['id'])) {
    $tracking_number = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Query matching your screenshot columns
    $sql = "SELECT * FROM shipments WHERE tracking_number = '$tracking_number' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $shipment_found = true;
    } else {
        $error_msg = "No shipment found for ID: " . htmlspecialchars($tracking_number);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Tracking | Dart Delivery</title>
    <link rel="stylesheet" href="css/tracking.css">
</head>
<body>

    <div class="container">
        <header>
            <h1>Dart Delivery</h1>
        </header>

        <?php if ($shipment_found): ?>
            <div class="tracking-card">
                <div class="card-header">
                    <div class="tracking-id">
                        Tracking ID: <span id="track-id"><?php echo $data['tracking_number']; ?></span>
                    </div>
                    <div class="current-status" id="track-status">In Transit</div>
                </div>

                <div class="details-grid">
                    <div class="detail-item">
                        <div class="detail-label">Customer Name</div>
                        <div class="detail-value" id="ship-date"><?php echo $data['customer_name']; ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Customer Email</div>
                        <div class="detail-value" id="delivery-date"><?php echo $data['customer_email'] ?? 'N/A'; ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Origin</div>
                        <div class="detail-value" id="origin">Warehouse Hub</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Destination</div>
                        <div class="detail-value" id="destination"><?php echo $data['delivery_address']; ?></div>
                    </div>
                </div>
            </div>

            <div class="timeline-section">
                <h2>Tracking History</h2>
                <div class="tracking-timeline">
                    <div class="timeline-item completed">
                        <div class="timeline-content">
                            <div class="timeline-date">Order Processed</div>
                            <div class="timeline-title">Shipment Created</div>
                            <div class="timeline-desc">Tracking number <?php echo $data['tracking_number']; ?> has been generated.</div>
                        </div>
                    </div>

                    <div class="timeline-item active">
                        <div class="timeline-content">
                            <div class="timeline-date">Current Location</div>
                            <div class="timeline-title">At Sorting Facility</div>
                            <div class="timeline-desc">Package is currently being sorted for delivery to <?php echo $data['delivery_address']; ?>.</div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="tracking-card" style="text-align: center; padding: 40px;">
                <h3 style="color: #e63946;"><?php echo $error_msg ?: "Please enter a tracking ID to see details."; ?></h3>
            </div>
        <?php endif; ?>

        <a href="index.php" class="back-btn">← Back to Search</a>
    </div>

</body>
</html>