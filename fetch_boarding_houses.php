
<?php

require_once "auth.php";
require_once "db.php";

requireAuth("boarder");

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit();
}

try {

    $stmt = $pdo->prepare("
        SELECT
            p.property_id AS id,
            p.property_name AS name,
            p.property_location AS location,
            p.property_description AS description,

            a.account_id AS landlordId,
            a.full_name AS owner,
            a.full_name AS landlordName,
            a.contact_number AS contact,

            GROUP_CONCAT(
                DISTINCT r.room_type
                ORDER BY r.room_type
                SEPARATOR ', '
            ) AS roomTypes,

            MIN(r.monthly_rent) AS minimumRent,
            MAX(r.monthly_rent) AS maximumRent

        FROM properties p

        INNER JOIN accounts a
            ON p.landlord_id = a.account_id

        LEFT JOIN rooms r
            ON p.property_id = r.property_id

        GROUP BY
            p.property_id,
            p.property_name,
            p.property_location,
            p.property_description,
            a.account_id,
            a.full_name,
            a.contact_number

        ORDER BY p.created_at DESC
    ");

    $stmt->execute();

    $boardingHouses = $stmt->fetchAll();

    foreach ($boardingHouses as &$house) {

        $house["id"] = (int) $house["id"];
        $house["landlordId"] = (int) $house["landlordId"];

        if ($house["minimumRent"] !== null) {
            $house["minimumRent"] = (float) $house["minimumRent"];
        }

        if ($house["maximumRent"] !== null) {
            $house["maximumRent"] = (float) $house["maximumRent"];
        }

    }

    unset($house);

    echo json_encode([
        "success" => true,
        "boardingHouses" => $boardingHouses
    ]);

} catch (PDOException $e) {

    error_log("Boarding house retrieval error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve boarding houses."
    ]);

}
?>
