
<?php
require_once "auth.php";
require_once "db.php";

requireAuth("landlord");
requireCsrf();

header("Content-Type: application/json; charset=UTF-8");

// Accept POST requests only.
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

if (!$roomId || $roomId < 1) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid room ID."
    ]);
    exit();
}

try {
    // Verify room ownership and lock the room record.
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT r.room_id
        FROM rooms r
        INNER JOIN properties p
            ON r.property_id = p.property_id
        WHERE r.room_id = :room_id
          AND p.landlord_id = :landlord_id
        FOR UPDATE
    ");

    $stmt->execute([
        ":room_id" => $roomId,
        ":landlord_id" => $landlordId
    ]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();

        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Room not found or access denied."
        ]);
        exit();
    }

    // Check whether the room still has occupants.
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM room_assignments
        WHERE room_id = :room_id
    ");

    $stmt->execute([
        ":room_id" => $roomId
    ]);

    $occupants = (int) $stmt->fetchColumn();

    if ($occupants > 0) {
        $pdo->rollBack();

        http_response_code(409);
        echo json_encode([
            "success" => false,
            "message" => "This room still has assigned boarders. Remove all occupants before deleting it."
        ]);
        exit();
    }

    // Delete the room.
    $stmt = $pdo->prepare("
        DELETE FROM rooms
        WHERE room_id = :room_id
    ");

    $stmt->execute([
        ":room_id" => $roomId
    ]);

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "message" => "Room successfully deleted."
    ]);

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Room deletion error: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to delete this room. Please try again."
    ]);
}
?>
