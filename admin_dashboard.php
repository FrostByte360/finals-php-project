
<?php

require_once "auth.php";
require_once "db.php";

requireAuth("landlord");

$landlordId = $_SESSION["account_id"];

try {

    $stmt = $pdo->prepare("
        SELECT
            a.full_name,
            a.contact_number,
            a.email,
            p.property_name,
            p.property_location,
            p.property_description
        FROM accounts a
        LEFT JOIN properties p
            ON a.account_id = p.landlord_id
        WHERE a.account_id = :landlord_id
        LIMIT 1
    ");

    $stmt->execute([
        ":landlord_id" => $landlordId
    ]);

    $propertyInfo = $stmt->fetch();

    if (!$propertyInfo) {
        exit("Unable to retrieve your account information.");
    }

} catch (PDOException $e) {

    error_log("Dashboard property retrieval error: " . $e->getMessage());

    exit("Unable to retrieve your dashboard information. Please try again later.");

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styleDashboard.css">
    <!-- <script src="roomData.js" defer></script> -->
    <script src="dashboardStatistics.js" defer></script>
    <script src="gallery.js" defer></script>
</head>
<body>

<!-- ======================================== STRICTLY DO NOT TOUCH THE CODE BELOW THIS LINE ======================================== -->

    <div class="header">
        <div class="logo-container">
            <div>
                <img class="logo" src="assets/talisay.png" alt="Talisay Logo">
            </div>
            <div class="talisay-text">
                <h1>TALISAY CITY</h1>
                <p>Boarding House Inquiry System</p>
            </div>
        </div>
        
        <div class="header-text">
        <p>Owner Workspace</p>
        </div>
        <!-- <div class="header-notifs">
            <img id="notif" src="assets/notif.png">
        </div> -->
        <div class="logo-container-profile">
    <a href="profile.php" class="header-profile">
        <img class="logo-profile"
             src="assets/user.png"
             alt="Account Profile">
    </a>
</div>
        </div>
    </div>

<!-- ======================================== STRICTLY DO NOT TOUCH THE CODE BELOW THIS LINE ======================================== -->

<div class="first-container">
    <div class="random-rectangle"></div>
    <div class="first-container-text">
        <h1>
    Welcome, <?= htmlspecialchars($propertyInfo["full_name"], ENT_QUOTES, "UTF-8") ?>!
</h1>
        <br>
        <p>Here's an overview of your boarding house.</p>
    </div>
</div>

<div class="button-container">
    <a href="admin_dashboard.php" class="custom-button">Dashboard</a>
    <a href="room_management.php" class="custom-button">Room Management</a>
    <a href="admin_messages.php" class="custom-button">
    Messages
</a>
</div>

<div class="second-container">
    <div class="property-detail">
        <div class="property-image-container"></div>
        <div class="text-container">
            <p>Property Details</p>
            <p id="nameBH">
    <?= htmlspecialchars($propertyInfo["property_name"] ?? "", ENT_QUOTES, "UTF-8") ?>
</p>

            <div class="text-container-inner">
                <img src="assets/locationpin.png">
                <p>
    <?= htmlspecialchars($propertyInfo["property_location"] ?? "", ENT_QUOTES, "UTF-8") ?>
</p>
            </div>
            <div class="text-container-inner">
    <img src="assets/phone.png">
    <p>
        <?= htmlspecialchars($propertyInfo["contact_number"] ?? "", ENT_QUOTES, "UTF-8") ?>
    </p>
</div>

<div class="text-container-inner">
    <p>
        Email:
        <?= htmlspecialchars($propertyInfo["email"] ?? "", ENT_QUOTES, "UTF-8") ?>
    </p>
</div>
            <div><hr></div>
            <div class="text-container-inner">
    <p>
        <?= nl2br(htmlspecialchars(
            $propertyInfo["property_description"] ?? "",
            ENT_QUOTES,
            "UTF-8"
        )) ?>
    </p>
</div>
        </div>
    </div>

    <div class="second-property-detail">

            <div class="text-container">
                <div class="text-container-inner">
                    <img src="assets/gallery.png">
                    <p id="nameBH">Gallery</p>
                </div>
            </div>

            <div class="another-image-container">
                    <div class="another-image-container">

    <div class="property-image-container">
        <img src="assets/gallery-1.png" alt="Boarding House Image 1" data-gallery-image>
    </div>

    <div class="property-image-container">
        <img src="assets/gallery-2.png" alt="Boarding House Image 2" data-gallery-image>
    </div>

    <div class="property-image-container">
        <img src="assets/gallery-3.png" alt="Boarding House Image 3" data-gallery-image>
    </div>

    <div class="property-image-container">
        <img src="assets/gallery-4.png" alt="Boarding House Image 4" data-gallery-image>
    </div>

</div>
            </div>

            <div class="text-container"><hr></div>

            <div class="text-container">
                <p class="randomz">A glimpse of your boarding house.</p>
            </div>
    </div>
</div>

<div class="final-container">
    <div class="final-container-left">
        <div class="up-box-first">
            <div class="gmap-box">
                <img src="assets/google-maps.png" id="gmap">
            </div>
            <div class="gmap-text">
                <p id="nameBH">Property Location</p>
                <p>
    <?= htmlspecialchars($propertyInfo["property_location"] ?? "", ENT_QUOTES, "UTF-8") ?>
</p>
                <div class="hr"><hr></div>
                <a href="https://maps.app.goo.gl/FYtnm5KcKZofEpT67" target="_blank">Open in Google Maps</a>
            </div>
        </div>
        <!-- <div class="up-box-second">sdgas</div> -->
    </div>
    <div class="final-container-right">
        <div class="up-box-third">
            <p id="nameBH">Boarding House Statistics</p>
            <div class="divide-boxes">
                <div class="divide-boxes-inner">

    <div class="boxes">
        <p class="curcial-number" id="totalBoarders">0</p>
        <p>Total Number of Boarders</p>
    </div>

    <div class="boxes">
        <p class="curcial-number" id="occupiedRooms">0</p>
        <p>Rooms Occupied</p>
    </div>

    <div class="boxes">
        <p class="curcial-number" id="availableRooms">0</p>
        <p>Available Rooms</p>
    </div>

    <div class="boxes">
        <p class="curcial-number" id="occupancyRate">0%</p>
        <p>Room Occupancy</p>
    </div>

</div>
            </div>
        </div>
    </div>
</div>

<!-- IMAGE LIGHTBOX -->

<div id="imageLightbox" class="image-lightbox">

    <button
        type="button"
        class="lightbox-close"
        id="lightboxClose"
        aria-label="Close image preview"
    >
        &times;
    </button>

    <img
        id="lightboxImage"
        src=""
        alt="Expanded gallery image"
    >

</div>
</body>
</html>