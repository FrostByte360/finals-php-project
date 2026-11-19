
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

$roomNumber = trim($_POST["room_number"] ?? "");
$roomType = trim($_POST["room_type"] ?? "");
$capacity = filter_var(
    $_POST["max_capacity"] ?? null,
    FILTER_VALIDATE_INT
);
$monthlyRent = $_POST["monthly_rent"] ?? null;

$allowedRoomTypes = ["Single", "Double", "Shared"];

if ($roomNumber === "" ||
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

    // Insert the new room.
    $insertStmt = $pdo->prepare("
        INSERT INTO rooms (
            property_id,
            room_number,
            room_type,
            max_capacity,
            monthly_rent
        )
        VALUES (
            :property_id,
            :room_number,
            :room_type,
            :max_capacity,
            :monthly_rent
        )
    ");

    $insertStmt->execute([
        ":property_id" => $property["property_id"],
        ":room_number" => $roomNumber,
        ":room_type" => $roomType,
        ":max_capacity" => $capacity,
        ":monthly_rent" => $monthlyRent
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Room successfully added."
    ]);

} catch (PDOException $e) {

    error_log("Room insertion error: " . $e->getMessage());

    // Duplicate room number for the same property.
    if ($e->getCode() === "23000") {
        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "This room number already exists in your boarding house."
        ]);

        exit();
    }

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to save the room. Please try again."
    ]);
}

?>
