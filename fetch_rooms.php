
<?php

require_once "auth.php";
require_once "db.php";

requireAuth("landlord");

header("Content-Type: application/json; charset=UTF-8");

$landlordId = $_SESSION["account_id"];

try {

    $sql = "
        SELECT
            r.room_id AS id,
            r.room_number AS roomNumber,
            r.room_type AS roomType,
            r.max_capacity AS capacity,
            COUNT(ra.assignment_id) AS boarders,
            r.monthly_rent AS rent

        FROM properties p

        INNER JOIN rooms r
            ON p.property_id = r.property_id

        LEFT JOIN room_assignments ra
            ON r.room_id = ra.room_id

        WHERE p.landlord_id = :landlord_id

        GROUP BY
            r.room_id,
            r.room_number,
            r.room_type,
            r.max_capacity,
            r.monthly_rent

        ORDER BY r.room_number ASC
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":landlord_id" => $landlordId
    ]);

    $rooms = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "rooms" => $rooms
    ]);

} catch (PDOException $e) {

    error_log("Room retrieval error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve room records."
    ]);

}

?>
