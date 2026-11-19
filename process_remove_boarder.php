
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

if (!$roomId || !$boarderId) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid room or boarder."
    ]);
    exit();
}

try {

    // Verify that the room belongs to this landlord.
    $stmt = $pdo->prepare("
        SELECT r.room_id
        FROM rooms r
        INNER JOIN properties p
            ON r.property_id = p.property_id
        WHERE r.room_id = :room_id
          AND p.landlord_id = :landlord_id
    ");

    $stmt->execute([
        ":room_id" => $roomId,
        ":landlord_id" => $landlordId
    ]);

    if (!$stmt->fetch()) {
        http_response_code(403);
        echo json_encode([
            "success" => false,
            "message" => "You cannot manage this room."
        ]);
        exit();
    }

    // Remove only this boarder's room assignment.
    $stmt = $pdo->prepare("
        DELETE FROM room_assignments
        WHERE room_id = :room_id
          AND boarder_id = :boarder_id
    ");

    $stmt->execute([
        ":room_id" => $roomId,
        ":boarder_id" => $boarderId
    ]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Boarder assignment not found."
        ]);
        exit();
    }

    echo json_encode([
        "success" => true,
        "message" => "Boarder successfully removed from this room."
    ]);

} catch (PDOException $e) {

    error_log("Boarder removal error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to remove boarder."
    ]);
}
?>
