
<?php
require_once "auth.php";
require_once "db.php";

requireAuth();

header("Content-Type: application/json; charset=UTF-8");

try {

    if ($_SERVER["REQUEST_METHOD"] !== "GET") {
        http_response_code(405);

        echo json_encode([
            "success" => false,
            "message" => "Invalid request method."
        ]);

        exit();
    }

    $conversationId = filter_input(
        INPUT_GET,
        "conversationId",
        FILTER_VALIDATE_INT
    );

    if (!$conversationId || $conversationId < 1) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Invalid conversation ID."
        ]);

        exit();
    }

    $accountId = $_SESSION["account_id"];
    $accountType = $_SESSION["account_type"];

    // Verify conversation ownership.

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
            "message" => "You are not authorized to access this conversation."
        ]);

        exit();
    }

    // Retrieve conversation messages.

    $messageSql = "
        SELECT
            m.message_id,
            m.conversation_id,
            m.sender_id,
            m.message_content,
            m.sent_at

        FROM messages m

        WHERE m.conversation_id = :conversation_id

        ORDER BY m.sent_at ASC, m.message_id ASC
    ";

    $messageStmt = $pdo->prepare($messageSql);

    $messageStmt->execute([
        ":conversation_id" => $conversationId
    ]);

    $messages = $messageStmt->fetchAll();

    echo json_encode([
        "success" => true,
        "messages" => $messages
    ]);

} catch (PDOException $e) {

    error_log("Fetch messages error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve messages."
    ]);
}
