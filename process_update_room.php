
<?php

require_once "auth.php";
require_once "db.php";

requireAuth("landlord");
requireCsrf();

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit();
}

$landlordId = $_SESSION["account_id"];

$roomId = filter_var(
    $_POST["room_id"] ?? null,
    FILTER_VALIDATE_INT
);

$roomNumber = trim($_POST["room_number"] ?? "");
$roomType = trim($_POST["room_type"] ?? "");

$capacity = filter_var(
    $_POST["max_capacity"] ?? null,
    FILTER_VALIDATE_INT
);

$monthlyRent = $_POST["monthly_rent"] ?? null;

$allowedRoomTypes = ["Single", "Double", "Shared"];

// Validate room information.
if (
    $roomId === false ||
    $roomId === null ||
    $roomId < 1 ||
    $roomNumber === "" ||
    strlen($roomNumber) > 50 ||
    !in_array($roomType, $allowedRoomTypes, true) ||
    $capacity === false ||
    $capacity === null ||
    $capacity < 1 ||
    !is_numeric($monthlyRent) ||
    !is_finite((float)$monthlyRent) ||
    (float)$monthlyRent < 0 ||
    (float)$monthlyRent > 99999999.99
) {
    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please provide valid room information."
    ]);

    exit();
}

try {

    // Retrieve the landlord's property.
    $propertyStmt = $pdo->prepare("
        SELECT property_id
        FROM properties
        WHERE landlord_id = :landlord_id
        LIMIT 1
    ");

    $propertyStmt->execute([
        ":landlord_id" => $landlordId
    ]);

    $property = $propertyStmt->fetch();

    if (!$property) {
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "No boarding house is associated with your account."
        ]);

        exit();
    }

    $propertyId = $property["property_id"];

    // Verify that the room belongs to this landlord.
    $roomStmt = $pdo->prepare("
        SELECT room_id
        FROM rooms
        WHERE room_id = :room_id
        AND property_id = :property_id
        LIMIT 1
    ");

    $roomStmt->execute([
        ":room_id" => $roomId,
        ":property_id" => $propertyId
    ]);

    if (!$roomStmt->fetch()) {
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Room record not found."
        ]);

        exit();
    }

    // Check whether another room already uses this room number.
    $duplicateStmt = $pdo->prepare("
        SELECT room_id
        FROM rooms
        WHERE property_id = :property_id
        AND room_number = :room_number
        AND room_id <> :room_id
        LIMIT 1
    ");

    $duplicateStmt->execute([
        ":property_id" => $propertyId,
        ":room_number" => $roomNumber,
        ":room_id" => $roomId
    ]);

    if ($duplicateStmt->fetch()) {
        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "Another room already uses this room number."
        ]);

        exit();
    }

    // Count the room's current occupants.
    $occupancyStmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM room_assignments
        WHERE room_id = :room_id
    ");

    $occupancyStmt->execute([
        ":room_id" => $roomId
    ]);

    $currentOccupants = (int)$occupancyStmt->fetchColumn();

    // Prevent capacity from becoming lower than current occupancy.
    if ($capacity < $currentOccupants) {
        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Maximum capacity cannot be lower than the current number of occupants."
        ]);

        exit();
    }

    // Update the existing room.
    $updateStmt = $pdo->prepare("
        UPDATE rooms
        SET
            room_number = :room_number,
            room_type = :room_type,
            max_capacity = :max_capacity,
            monthly_rent = :monthly_rent
        WHERE room_id = :room_id
        AND property_id = :property_id
    ");

    $updateStmt->execute([
        ":room_number" => $roomNumber,
        ":room_type" => $roomType,
        ":max_capacity" => $capacity,
        ":monthly_rent" => $monthlyRent,
        ":room_id" => $roomId,
        ":property_id" => $propertyId
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Room successfully updated."
    ]);

} catch (PDOException $e) {

    error_log("Room update error: " . $e->getMessage());

    if ($e->getCode() === "23000") {
        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "A conflicting room record already exists."
        ]);

        exit();
    }

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to update the room. Please try again."
    ]);
}

?>
