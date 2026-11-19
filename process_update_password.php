
<?php

require_once "auth.php";
require_once "db.php";

requireAuth();

header("Content-Type: application/json; charset=UTF-8");

// Send a JSON response and stop execution.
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

$accountId = $_SESSION["account_id"];

// Retrieve submitted passwords.
$currentPassword = $_POST["current_password"] ?? "";
$newPassword = $_POST["new_password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

// Validate input types and required fields.
if (
    !is_string($currentPassword) ||
    !is_string($newPassword) ||
    !is_string($confirmPassword) ||
    $currentPassword === "" ||
    $newPassword === "" ||
    $confirmPassword === ""
) {
    sendJsonResponse(false, "Please complete all password fields.", 400);
}

// Validate new password length.
if (strlen($newPassword) < 8) {
    sendJsonResponse(
        false,
        "Your new password must contain at least 8 characters.",
        400
    );
}

// Verify password confirmation.
if ($newPassword !== $confirmPassword) {
    sendJsonResponse(false, "The new passwords do not match.", 400);
}

try {

    // Retrieve the existing password hash.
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
    if (!password_verify($currentPassword, $account["password_hash"])) {
        sendJsonResponse(
            false,
            "Your current password is incorrect.",
            401
        );
    }

    // Generate a secure hash for the new password.
    $newPasswordHash = password_hash(
        $newPassword,
        PASSWORD_DEFAULT
    );

    if ($newPasswordHash === false) {
        sendJsonResponse(
            false,
            "Unable to secure your new password. Please try again.",
            500
        );
    }

    // Update the password in the database.
    $updateSql = "
        UPDATE accounts
        SET password_hash = :password_hash
        WHERE account_id = :account_id
    ";

    $updateStmt = $pdo->prepare($updateSql);

    $updateStmt->execute([
        ":password_hash" => $newPasswordHash,
        ":account_id" => $accountId
    ]);

    sendJsonResponse(
        true,
        "Your password has been successfully updated!"
    );

} catch (PDOException $e) {

    error_log("Password update error: " . $e->getMessage());

    sendJsonResponse(
        false,
        "Unable to update your password. Please try again later.",
        500
    );

}

?>
