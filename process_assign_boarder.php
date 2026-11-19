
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

$boarderId = filter_var(
    $_POST["boarder_id"] ?? null,
    FILTER_VALIDATE_INT
);

if (
    !$roomId || $roomId < 1 ||
    !$boarderId || $boarderId < 1
) {
    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Invalid room or boarder information."
    ]);

    exit();
}

try {

    $pdo->beginTransaction();

    // Verify room ownership and lock the room during assignment.
    $roomStmt = $pdo->prepare("
        SELECT
            r.room_id,
            r.max_capacity
        FROM rooms r
        INNER JOIN properties p
            ON r.property_id = p.property_id
        WHERE r.room_id = :room_id
        AND p.landlord_id = :landlord_id
        LIMIT 1
        FOR UPDATE
    ");

    $roomStmt->execute([
        ":room_id" => $roomId,
        ":landlord_id" => $landlordId
    ]);

    $room = $roomStmt->fetch();

    if (!$room) {
        $pdo->rollBack();

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Room not found."
        ]);

        exit();
    }

    // Verify that the selected account is a registered boarder.
    $boarderStmt = $pdo->prepare("
        SELECT account_id
        FROM accounts
        WHERE account_id = :boarder_id
        AND account_type = 'boarder'
        LIMIT 1
    ");

    $boarderStmt->execute([
        ":boarder_id" => $boarderId
    ]);

    if (!$boarderStmt->fetch()) {
        $pdo->rollBack();

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Registered boarder not found."
        ]);

        exit();
    }

    // Check whether the boarder already has an assignment.
    $assignmentStmt = $pdo->prepare("
        SELECT assignment_id
        FROM room_assignments
        WHERE boarder_id = :boarder_id
        LIMIT 1
    ");

    $assignmentStmt->execute([
        ":boarder_id" => $boarderId
    ]);

    if ($assignmentStmt->fetch()) {
        $pdo->rollBack();

        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "This boarder is already assigned to a room."
        ]);

        exit();
    }

    // Count current occupants.
    $countStmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM room_assignments
        WHERE room_id = :room_id
    ");

    $countStmt->execute([
        ":room_id" => $roomId
    ]);

    $currentOccupants = (int)$countStmt->fetchColumn();

    // Check available capacity.
    if ($currentOccupants >= (int)$room["max_capacity"]) {
        $pdo->rollBack();

        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "This room has reached its maximum capacity."
        ]);

        exit();
    }

    // Insert the new assignment.
    $insertStmt = $pdo->prepare("
        INSERT INTO room_assignments (
            room_id,
            boarder_id
        )
        VALUES (
            :room_id,
            :boarder_id
        )
    ");

    $insertStmt->execute([
        ":room_id" => $roomId,
        ":boarder_id" => $boarderId
    ]);

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "message" => "Boarder successfully assigned to the room."
    ]);

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Boarder assignment error: " . $e->getMessage());

    // Handles a duplicate boarder assignment.
    if ($e->getCode() === "23000") {
        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "This boarder already has a room assignment."
        ]);

        exit();
    }

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to assign boarder. Please try again."
    ]);
}

?>
