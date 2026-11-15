
<?php

// Start the session only if one hasn't already been started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent protected pages from being displayed from browser cache.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");


/**
 * Checks whether the visitor is authenticated.
 * Optionally checks whether they have the required account type.
 */
function requireAuth($requiredRole = null)
{
    // Check whether an account is logged in.
    if (
        !isset($_SESSION["account_id"]) ||
        !isset($_SESSION["account_type"])
    ) {
        header("Location: index.php");
        exit();
    }

    // Check whether the stored account type is valid.
    $validRoles = ["boarder", "landlord"];

    if (!in_array($_SESSION["account_type"], $validRoles, true)) {
        http_response_code(403);
        exit("Access denied. Invalid account type.");
    }

    // Check whether the visitor has the required account type.
    if (
        $requiredRole !== null &&
        $_SESSION["account_type"] !== $requiredRole
    ) {
        http_response_code(403);
        exit("Access denied. You do not have permission to view this page.");
    }

    // Ensure the session has a CSRF token.
    if (
        !isset($_SESSION["csrf_token"]) ||
        !is_string($_SESSION["csrf_token"])
    ) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
}


/**
 * Validates the CSRF token submitted by a POST request.
 * Call this before processing a state-changing action.
 */
function requireCsrf()
{
    $submittedToken = $_POST["csrf_token"] ?? "";
    $sessionToken = $_SESSION["csrf_token"] ?? "";

    if (
        $_SERVER["REQUEST_METHOD"] !== "POST" ||
        !is_string($submittedToken) ||
        !is_string($sessionToken) ||
        $sessionToken === "" ||
        !hash_equals($sessionToken, $submittedToken)
    ) {
        http_response_code(403);
        exit("Invalid request. Please refresh the page and try again.");
    }
}

?>
