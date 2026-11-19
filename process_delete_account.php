
<?php

require_once "auth.php";
require_once "db.php";

requireAuth();

header("Content-Type: application/json; charset=UTF-8");

// Send a JSON response.
function sendJsonResponse($success, $message, $statusCode = 200)
{
    http_response_code($statusCode);

    echo json_encode([
        "success" => $success,
        "message" => $message
    ]);

    exit();
}

// Only accept POST requests.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendJsonResponse(false, "Invalid request method.", 405);
}

// Verify CSRF token.
$submittedToken = $_POST["csrf_token"] ?? "";
$sessionToken = $_SESSION["csrf_token"] ?? "";

if (
    !is_string($submittedToken) ||
    !is_string($sessionToken) ||
    $sessionToken === "" ||
    !hash_equals($sessionToken, $submittedToken)
) {
    sendJsonResponse(
        false,
        "Your session could not be verified. Please refresh the page.",
        403
    );
}

// Retrieve the logged-in account ID.
$accountId = $_SESSION["account_id"];

// Retrieve the submitted password.
$password = $_POST["password"] ?? "";

if (!is_string($password) || $password === "") {
    sendJsonResponse(false, "Please enter your current password.", 400);
}

try {

    // Retrieve the account's existing password hash.
    $selectSql = "
        SELECT password_hash
        FROM accounts
        WHERE account_id = :account_id
        LIMIT 1
    ";

    $selectStmt = $pdo->prepare($selectSql);

    $selectStmt->execute([
        ":account_id" => $accountId
    ]);

    $account = $selectStmt->fetch();

    if (!$account) {
        sendJsonResponse(false, "Account record not found.", 404);
    }

    // Verify the current password.
    if (!password_verify($password, $account["password_hash"])) {
        sendJsonResponse(
            false,
            "The password you entered is incorrect.",
            401
        );
    }

    // Delete the authenticated account.
    $deleteSql = "
        DELETE FROM accounts
        WHERE account_id = :account_id
    ";

    $deleteStmt = $pdo->prepare($deleteSql);

    $deleteStmt->execute([
        ":account_id" => $accountId
    ]);

    if ($deleteStmt->rowCount() !== 1) {
        sendJsonResponse(
            false,
            "Unable to delete your account. Please try again.",
            500
        );
    }

    // Destroy the user's session.
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {

        $cookieParams = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            [
                "expires" => time() - 42000,
                "path" => $cookieParams["path"],
                "domain" => $cookieParams["domain"],
                "secure" => $cookieParams["secure"],
                "httponly" => $cookieParams["httponly"],
                "samesite" => $cookieParams["samesite"] ?? "Lax"
            ]
        );
    }

    session_destroy();

    sendJsonResponse(
        true,
        "Your account has been permanently deleted."
    );

} catch (PDOException $e) {

    error_log("Account deletion error: " . $e->getMessage());

    sendJsonResponse(
        false,
        "Unable to delete your account. Please try again later.",
        500
    );

}

?>
