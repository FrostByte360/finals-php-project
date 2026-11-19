
<?php
require_once "auth.php";
require_once "db.php";

requireAuth();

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

    $conversationId = filter_var(
        $_POST["conversation_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    $content = trim($_POST["message_content"] ?? "");

    if (!$conversationId || $conversationId < 1) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Invalid conversation ID."
        ]);

        exit();
    }

    if ($content === "" || mb_strlen($content, "UTF-8") > 2000) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Message must contain between 1 and 2000 characters."
        ]);

        exit();
    }

    $accountId = $_SESSION["account_id"];
    $accountType = $_SESSION["account_type"];

    // Verify conversation access.

    if ($accountType === "boarder") {

        $accessSql = "
            SELECT conversation_id
            FROM conversations
            WHERE conversation_id = :conversation_id
              AND boarder_id = :account_id
            LIMIT 1
        ";

    } else {

        $accessSql = "
            SELECT c.conversation_id
            FROM conversations c

            INNER JOIN properties p
                ON c.property_id = p.property_id

            WHERE c.conversation_id = :conversation_id
              AND p.landlord_id = :account_id
            LIMIT 1
        ";
    }

    $accessStmt = $pdo->prepare($accessSql);

    $accessStmt->execute([
        ":conversation_id" => $conversationId,
        ":account_id" => $accountId
    ]);

    if (!$accessStmt->fetch()) {
        http_response_code(403);

        echo json_encode([
            "success" => false,
            "message" => "You are not authorized to send messages in this conversation."
        ]);

        exit();
    }

    // Insert message.

    $insertSql = "
        INSERT INTO messages (
            conversation_id,
            sender_id,
            message_content
        )
        VALUES (
            :conversation_id,
            :sender_id,
            :message_content
        )
    ";

    $insertStmt = $pdo->prepare($insertSql);

    $insertStmt->execute([
        ":conversation_id" => $conversationId,
        ":sender_id" => $accountId,
        ":message_content" => $content
    ]);

    $messageId = $pdo->lastInsertId();

    // Update conversation timestamp.

    $updateSql = "
        UPDATE conversations
        SET updated_at = CURRENT_TIMESTAMP
        WHERE conversation_id = :conversation_id
    ";

    $updateStmt = $pdo->prepare($updateSql);

    $updateStmt->execute([
        ":conversation_id" => $conversationId
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Message sent successfully.",
        "messageId" => (int) $messageId
    ]);

} catch (PDOException $e) {

    error_log("Send message error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to send message."
    ]);
}
