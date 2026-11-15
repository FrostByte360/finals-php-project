
<?php

session_start();

require_once "db.php";

// Only accept POST requests.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Retrieve submitted credentials.
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Generic login error handler.
function loginError() {
    $_SESSION["login_error"] = "Invalid email address or password.";
    header("Location: index.php");
    exit();
}

// Basic validation.
if ($email === "" || $password === "") {
    loginError();
}

try {

    // Find the account using its email address.
    $sql = "SELECT
                account_id,
                account_type,
                full_name,
                email,
                password_hash
            FROM accounts
            WHERE email = :email
            LIMIT 1";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":email" => $email
    ]);

    $account = $stmt->fetch();

    // Check whether the account exists and the password matches.
    if (!$account || !password_verify($password, $account["password_hash"])) {
        loginError();
    }

    // Confirm that the account has a recognized account type.
    if (!in_array($account["account_type"], ["boarder", "landlord"], true)) {
        loginError();
    }

    // Prevent session fixation.
    session_regenerate_id(true);

    // Store authenticated account information in the session.
    $_SESSION["account_id"] = $account["account_id"];
    $_SESSION["account_type"] = $account["account_type"];
    $_SESSION["full_name"] = $account["full_name"];
    // Generate a token for protected form submissions.
$_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    // Redirect according to the account type.
    if ($account["account_type"] === "boarder") {

        header("Location: user_dashboard.php");
        exit();

    } elseif ($account["account_type"] === "landlord") {

        header("Location: admin_dashboard.php");
        exit();

    }

} catch (PDOException $e) {

    // Keep technical database errors out of the browser.
    error_log("Login error: " . $e->getMessage());

    $_SESSION["login_error"] = "Something went wrong. Please try again.";
    header("Location: index.php");
    exit();

}

?>
