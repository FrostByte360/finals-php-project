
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

    $boarderId = $_SESSION["account_id"];

    $stmt = $pdo->prepare("
        SELECT property_id
        FROM favorites
        WHERE boarder_id = :boarder_id
    ");

    $stmt->execute([
        ":boarder_id" => $boarderId
    ]);

    $favorites = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Convert property IDs into integers.
    $favorites = array_map("intval", $favorites);

    echo json_encode([
        "success" => true,
        "favorites" => $favorites
    ]);

} catch (PDOException $e) {

    error_log("Favorites retrieval error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve favorites."
    ]);

}
?>
