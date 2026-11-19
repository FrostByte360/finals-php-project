
<?php
require_once "auth.php";
require_once "db.php";

requireAuth("boarder");

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit();
}

// Verify CSRF token.
requireCsrf();

try {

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

    $boarderId = $_SESSION["account_id"];

    // Verify that the property exists.

    $propertyStmt = $pdo->prepare("
        SELECT property_id
        FROM properties
        WHERE property_id = :property_id
        LIMIT 1
    ");

    $propertyStmt->execute([
        ":property_id" => $propertyId
    ]);

    if (!$propertyStmt->fetch()) {
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Boarding house not found."
        ]);

        exit();
    }

    // Create a conversation or retrieve the existing one.

    $conversationSql = "
        INSERT INTO conversations (
            property_id,
            boarder_id
        )
        VALUES (
            :property_id,
            :boarder_id
        )
        ON DUPLICATE KEY UPDATE
            conversation_id = LAST_INSERT_ID(conversation_id)
    ";

    $conversationStmt = $pdo->prepare($conversationSql);

    $conversationStmt->execute([
        ":property_id" => $propertyId,
        ":boarder_id" => $boarderId
    ]);

    $conversationId = (int) $pdo->lastInsertId();

    echo json_encode([
        "success" => true,
        "conversationId" => $conversationId,
        "message" => "Conversation is ready."
    ]);

} catch (PDOException $e) {

    error_log("Start conversation error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to start the conversation."
    ]);
}
