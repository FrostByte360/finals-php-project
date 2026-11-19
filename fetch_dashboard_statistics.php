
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

try {

    $sql = "
        SELECT
            COUNT(*) AS totalRooms,
            COALESCE(SUM(room_data.total_boarders), 0) AS totalBoarders,
            COALESCE(
                SUM(
                    CASE
                        WHEN room_data.total_boarders >= room_data.max_capacity
                        THEN 1
                        ELSE 0
                    END
                ), 0
            ) AS occupiedRooms
        FROM (
            SELECT
                r.room_id,
                r.max_capacity,
                COUNT(ra.assignment_id) AS total_boarders
            FROM properties p
            INNER JOIN rooms r
                ON p.property_id = r.property_id
            LEFT JOIN room_assignments ra
                ON r.room_id = ra.room_id
            WHERE p.landlord_id = :landlord_id
            GROUP BY r.room_id, r.max_capacity
        ) AS room_data
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":landlord_id" => $landlordId
    ]);

    $statistics = $stmt->fetch();

    $totalRooms = (int) $statistics["totalRooms"];
    $totalBoarders = (int) $statistics["totalBoarders"];
    $occupiedRooms = (int) $statistics["occupiedRooms"];

    $availableRooms = $totalRooms - $occupiedRooms;

    $occupancyRate = $totalRooms > 0
        ? ($occupiedRooms / $totalRooms) * 100
        : 0;

    echo json_encode([
        "success" => true,
        "statistics" => [
            "totalBoarders" => $totalBoarders,
            "occupiedRooms" => $occupiedRooms,
            "availableRooms" => $availableRooms,
            "occupancyRate" => round($occupancyRate, 1)
        ]
    ]);

} catch (PDOException $e) {

    error_log("Dashboard statistics error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve dashboard statistics."
    ]);
}
?>
