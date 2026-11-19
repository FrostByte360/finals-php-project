
<?php

require_once "auth.php";
require_once "db.php";

requireAuth("landlord");

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit();
}

$landlordId = $_SESSION["account_id"];

$roomId = filter_var(
    $_GET["room_id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$roomId || $roomId < 1) {
    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Invalid room ID."
    ]);

    exit();
}

try {

    // Verify room ownership.
    $roomStmt = $pdo->prepare("
        SELECT r.room_id
        FROM rooms r
        INNER JOIN properties p
            ON r.property_id = p.property_id
        WHERE r.room_id = :room_id
        AND p.landlord_id = :landlord_id
        LIMIT 1
    ");

    $roomStmt->execute([
        ":room_id" => $roomId,
        ":landlord_id" => $landlordId
    ]);

    if (!$roomStmt->fetch()) {
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Room not found."
        ]);

        exit();
    }

    // Retrieve current occupants.
    $occupantsStmt = $pdo->prepare("
        SELECT
            a.account_id AS id,
            a.full_name AS fullName,
            a.email
        FROM room_assignments ra
        INNER JOIN accounts a
            ON ra.boarder_id = a.account_id
        WHERE ra.room_id = :room_id
        ORDER BY a.full_name ASC
    ");

    $occupantsStmt->execute([
        ":room_id" => $roomId
    ]);

    $occupants = $occupantsStmt->fetchAll();

    // Retrieve registered boarders without room assignments.
    $availableStmt = $pdo->prepare("
        SELECT
            a.account_id AS id,
            a.full_name AS fullName,
            a.email
        FROM accounts a
        LEFT JOIN room_assignments ra
            ON a.account_id = ra.boarder_id
        WHERE a.account_type = 'boarder'
        AND ra.assignment_id IS NULL
        ORDER BY a.full_name ASC
    ");

    $availableStmt->execute();

    $availableBoarders = $availableStmt->fetchAll();

    echo json_encode([
        "success" => true,
        "occupants" => $occupants,
        "availableBoarders" => $availableBoarders
    ]);

} catch (PDOException $e) {

    error_log("Room occupant retrieval error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve room occupants."
    ]);
}

?>
