
<?php

session_start();

require_once "db.php";

// =====================================================
// REGISTRATION PROCESSING
// =====================================================

// Only accept POST requests.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup.php");
    exit;
}


// =====================================================
// 1. RETRIEVE FORM DATA
// =====================================================

$accountType = $_POST["account_type"] ?? "";

$fullName = trim($_POST["full_name"] ?? "");
$birthdate = $_POST["birthdate"] ?? "";
$contactNumber = trim($_POST["contact_number"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));

$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";


// Landlord-only information
$boardingHouseName = trim($_POST["boarding_house_name"] ?? "");
$mayorPermit = trim($_POST["mayor_permit"] ?? "");
$businessPermit = trim($_POST["business_permit"] ?? "");
$propertyLocation = trim($_POST["property_location"] ?? "");
$propertyDescription = trim($_POST["property_description"] ?? "");


// =====================================================
// 2. VALIDATE ACCOUNT INFORMATION
// =====================================================

function signupError($message) {

    $_SESSION["signup_error"] = $message;

    header("Location: signup.php");
    exit;
}


// Validate account type
if (!in_array($accountType, ["boarder", "landlord"], true)) {
    signupError("Invalid account type selected.");
}


// Check required personal information
if (
    empty($fullName) ||
    empty($birthdate) ||
    empty($contactNumber) ||
    empty($email) ||
    empty($password) ||
    empty($confirmPassword)
) {
    signupError("Please complete all required fields.");
}


// Validate full name
if (mb_strlen($fullName) > 150) {
    signupError("Your full name is too long.");
}


// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    signupError("Please provide a valid email address.");
}


// Validate contact number length
if (strlen($contactNumber) > 20) {
    signupError("Your contact number is too long.");
}


// Validate birthdate
$date = DateTime::createFromFormat("!Y-m-d", $birthdate);

if (!$date || $date->format("Y-m-d") !== $birthdate) {
    signupError("Please provide a valid birthdate.");
}

if ($date > new DateTime("today")) {
    signupError("Birthdate cannot be in the future.");
}


// Validate password
if (strlen($password) < 8) {
    signupError("Password must contain at least 8 characters.");
}

if ($password !== $confirmPassword) {
    signupError("Passwords do not match.");
}


// =====================================================
// 3. VALIDATE LANDLORD INFORMATION
// =====================================================

if ($accountType === "landlord") {

    if (
        empty($boardingHouseName) ||
        empty($mayorPermit) ||
        empty($businessPermit) ||
        empty($propertyLocation)
    ) {
        signupError("Please complete all boarding house information.");
    }

    if (
        mb_strlen($boardingHouseName) > 150 ||
        mb_strlen($propertyLocation) > 255 ||
        mb_strlen($mayorPermit) > 100 ||
        mb_strlen($businessPermit) > 100
    ) {
        signupError("One or more property fields exceed their allowed length.");
    }
}


// =====================================================
// 4. HASH PASSWORD
// =====================================================

$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);


// =====================================================
// 5. DATABASE TRANSACTION
// =====================================================

try {

    $pdo->beginTransaction();


    // -------------------------------------------------
    // Check whether email already exists
    // -------------------------------------------------

    $checkEmail = $pdo->prepare(
        "SELECT account_id
         FROM accounts
         WHERE email = :email"
    );

    $checkEmail->execute([
        ":email" => $email
    ]);

    if ($checkEmail->fetch()) {
        $pdo->rollBack();
        signupError("This email address is already registered.");
    }


    // -------------------------------------------------
    // Insert account information
    // -------------------------------------------------

    $insertAccount = $pdo->prepare(
        "INSERT INTO accounts
        (
            account_type,
            full_name,
            birthdate,
            contact_number,
            email,
            password_hash
        )
        VALUES
        (
            :account_type,
            :full_name,
            :birthdate,
            :contact_number,
            :email,
            :password_hash
        )"
    );

    $insertAccount->execute([
        ":account_type" => $accountType,
        ":full_name" => $fullName,
        ":birthdate" => $birthdate,
        ":contact_number" => $contactNumber,
        ":email" => $email,
        ":password_hash" => $passwordHash
    ]);


    // Retrieve newly generated account ID
    $accountID = $pdo->lastInsertId();


    // -------------------------------------------------
    // Insert landlord property information
    // -------------------------------------------------

    if ($accountType === "landlord") {

        $insertProperty = $pdo->prepare(
            "INSERT INTO properties
            (
                landlord_id,
                property_name,
                property_location,
                property_description,
                mayor_permit,
                business_permit
            )
            VALUES
            (
                :landlord_id,
                :property_name,
                :property_location,
                :property_description,
                :mayor_permit,
                :business_permit
            )"
        );

        $insertProperty->execute([
            ":landlord_id" => $accountID,
            ":property_name" => $boardingHouseName,
            ":property_location" => $propertyLocation,
            ":property_description" => $propertyDescription,
            ":mayor_permit" => $mayorPermit,
            ":business_permit" => $businessPermit
        ]);

    }


    // -------------------------------------------------
    // Commit transaction
    // -------------------------------------------------

    $pdo->commit();

    $_SESSION["signup_success"] =
        "Your account has been successfully registered!";

    header("Location: index.php?registered=1");
    exit;


} catch (PDOException $e) {

    // Roll back any incomplete database operations.
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Registration error: " . $e->getMessage());

    if ($e->getCode() === "23000") {
        signupError(
            "Some information is already registered. " .
            "Please check your email and permit numbers."
        );
    }

    signupError(
        "Registration failed due to a database error. Please try again."
    );

}

?>
