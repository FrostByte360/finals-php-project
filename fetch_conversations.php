
<?php
require_once "auth.php";
require_once "db.php";

requireAuth();

header("Content-Type: application/json; charset=UTF-8");

try {
    $accountId = $_SESSION["account_id"];
    $accountType = $_SESSION["account_type"];

    if ($accountType === "boarder") {

        $sql = "
            SELECT
                c.conversation_id,
                c.property_id,
                p.property_name,
                a.account_id AS other_person_id,
                a.full_name AS other_person_name,

                (
                    SELECT m.message_content
                    FROM messages m
                    WHERE m.conversation_id = c.conversation_id
                    ORDER BY m.sent_at DESC, m.message_id DESC
                    LIMIT 1
                ) AS last_message,

                (
                    SELECT m.sent_at
                    FROM messages m
                    WHERE m.conversation_id = c.conversation_id
                    ORDER BY m.sent_at DESC, m.message_id DESC
                    LIMIT 1
                ) AS last_message_at

            FROM conversations c

            INNER JOIN properties p
                ON c.property_id = p.property_id

            INNER JOIN accounts a
                ON p.landlord_id = a.account_id

            WHERE c.boarder_id = :account_id

            ORDER BY
                last_message_at DESC,
                c.updated_at DESC
        ";

    } else {

        $sql = "
            SELECT
                c.conversation_id,
                c.property_id,
                p.property_name,
                a.account_id AS other_person_id,
                a.full_name AS other_person_name,

                (
                    SELECT m.message_content
                    FROM messages m
                    WHERE m.conversation_id = c.conversation_id
                    ORDER BY m.sent_at DESC, m.message_id DESC
                    LIMIT 1
                ) AS last_message,

                (
                    SELECT m.sent_at
                    FROM messages m
                    WHERE m.conversation_id = c.conversation_id
                    ORDER BY m.sent_at DESC, m.message_id DESC
                    LIMIT 1
                ) AS last_message_at

            FROM conversations c

            INNER JOIN properties p
                ON c.property_id = p.property_id

            INNER JOIN accounts a
                ON c.boarder_id = a.account_id

            WHERE p.landlord_id = :account_id

            ORDER BY
                last_message_at DESC,
                c.updated_at DESC
        ";
    }

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":account_id" => $accountId
    ]);

    $conversations = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "conversations" => $conversations
    ]);

} catch (PDOException $e) {

    error_log("Fetch conversations error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve conversations."
    ]);
}
