
<?php

require_once "auth.php";
require_once "db.php";

requireAuth("boarder");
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

$boarderId = $_SESSION["account_id"];

$propertyId = filter_var(
    $_POST["property_id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$propertyId || $propertyId < 1) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid property ID."
    ]);

    exit();
}

try {

    // Verify that the property exists.

    $stmt = $pdo->prepare("
        SELECT property_id
        FROM properties
        WHERE property_id = :property_id
        LIMIT 1
    ");

    $stmt->execute([
        ":property_id" => $propertyId
    ]);

    if (!$stmt->fetch()) {
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Boarding house not found."
        ]);

        exit();
    }

    // Check whether the property is already a favorite.

    $stmt = $pdo->prepare("
        SELECT favorite_id
        FROM favorites
        WHERE boarder_id = :boarder_id
        AND property_id = :property_id
        LIMIT 1
    ");

    $stmt->execute([
        ":boarder_id" => $boarderId,
        ":property_id" => $propertyId
    ]);

    $favorite = $stmt->fetch();

    if ($favorite) {

        // Remove favorite.

        $stmt = $pdo->prepare("
            DELETE FROM favorites
            WHERE boarder_id = :boarder_id
            AND property_id = :property_id
        ");

        $stmt->execute([
            ":boarder_id" => $boarderId,
            ":property_id" => $propertyId
        ]);

        echo json_encode([
            "success" => true,
            "isFavorite" => false,
            "message" => "Boarding house removed from favorites."
        ]);

    } else {

        // Add favorite.

        $stmt = $pdo->prepare("
            INSERT INTO favorites (
                boarder_id,
                property_id
            )
            VALUES (
                :boarder_id,
                :property_id
            )
        ");

        $stmt->execute([
            ":boarder_id" => $boarderId,
            ":property_id" => $propertyId
        ]);

        echo json_encode([
            "success" => true,
            "isFavorite" => true,
            "message" => "Boarding house added to favorites."
        ]);

    }

} catch (PDOException $e) {

    error_log("Favorite update error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to update favorites."
    ]);

}
?>
