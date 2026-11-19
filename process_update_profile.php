
<?php

require_once "auth.php";
require_once "db.php";

// Only authenticated accounts can update their profiles.
requireAuth();

// Only accept POST requests with a valid CSRF token.
requireCsrf();

// Retrieve submitted information.
$accountId = $_SESSION["account_id"];

$fullName = trim($_POST["full_name"] ?? "");
$birthdate = trim($_POST["birthdate"] ?? "");
$contactNumber = trim($_POST["contact_number"] ?? "");
$email = trim($_POST["email"] ?? "");

// Validate full name.
if ($fullName === "" || strlen($fullName) > 150) {
    exit("Invalid full name.");
}

// Validate email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    exit("Please enter a valid email address.");
}

// Validate contact number.
if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $contactNumber)) {
    exit("Please enter a valid contact number.");
}

// Validate birthdate.
$date = DateTime::createFromFormat("!Y-m-d", $birthdate);

if (
    !$date ||
    $date->format("Y-m-d") !== $birthdate ||
    $date > new DateTime("today")
) {
    exit("Please enter a valid birthdate.");
}

try {

    // Check whether another account already uses this email.
    $checkEmail = $pdo->prepare("
        SELECT account_id
        FROM accounts
        WHERE email = :email
        AND account_id != :account_id
        LIMIT 1
    ");

    $checkEmail->execute([
        ":email" => $email,
        ":account_id" => $accountId
    ]);

    if ($checkEmail->fetch()) {
        exit("This email address is already registered to another account.");
    }

    // Update the account's personal information.
    $updateSql = "
        UPDATE accounts
        SET
            full_name = :full_name,
            birthdate = :birthdate,
            contact_number = :contact_number,
            email = :email
        WHERE account_id = :account_id
    ";

    $updateStmt = $pdo->prepare($updateSql);

    $updateStmt->execute([
        ":full_name" => $fullName,
        ":birthdate" => $birthdate,
        ":contact_number" => $contactNumber,
        ":email" => $email,
        ":account_id" => $accountId
    ]);

    // Keep the session's displayed name synchronized.
    $_SESSION["full_name"] = $fullName;

    // Return to the profile page.
    header("Location: profile.php?updated=1");
    exit();

} catch (PDOException $e) {

    error_log("Profile update error: " . $e->getMessage());

    http_response_code(500);
    exit("Unable to update profile information. Please try again later.");

}

?>
