
<?php

require_once "auth.php";
require_once "db.php";

// Verify the logged-in account.
requireAuth();

// Identify the account using its session ID.
$accountId = $_SESSION["account_id"];
$accountRole = $_SESSION["account_type"];

$isLandlord = ($accountRole === "landlord");
$pageTitle = $isLandlord ? "Landlord Profile" : "Boarder Profile";

try {

    // Retrieve personal information from the database.
    $sql = "SELECT
                full_name,
                birthdate,
                contact_number,
                email
            FROM accounts
            WHERE account_id = :account_id
            LIMIT 1";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":account_id" => $accountId
    ]);

    $account = $stmt->fetch();

    // Ensure the account actually exists.
    if (!$account) {
        http_response_code(404);
        exit("Account record not found.");
    }

    // Retrieve landlord property information.
    $property = null;

    if ($isLandlord) {

        $propertySql = "SELECT
                            mayor_permit,
                            business_permit,
                            property_location
                        FROM properties
                        WHERE landlord_id = :landlord_id
                        LIMIT 1";

        $propertyStmt = $pdo->prepare($propertySql);

        $propertyStmt->execute([
            ":landlord_id" => $accountId
        ]);

        $property = $propertyStmt->fetch();
    }

} catch (PDOException $e) {

    error_log("Profile retrieval error: " . $e->getMessage());

    http_response_code(500);
    exit("Unable to retrieve profile information. Please try again later.");

}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="stylesheet" href="styleDashboard.css">
    <link rel="stylesheet" href="styleProfile.css">
</head>

<body>

    <!-- Shared Dashboard Header -->
    <div class="header">
        <div class="logo-container">
            <div>
                <img class="logo" src="assets/talisay.png" alt="Talisay Logo">
            </div>

            <div class="talisay-text">
                <h1>TALISAY CITY</h1>
                <p>Boarding House Inquiry System</p>
            </div>
        </div>

        <div class="header-text">
            <p>Account Profile</p>
        </div>

        <div class="logo-container-profile">
            <a href="<?php echo $isLandlord ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>"
               class="header-profile">
                <img class="logo-profile" src="assets/user.png" alt="Account Profile">
            </a>
        </div>
    </div>

    <main class="profile-page">

        <div class="profile-heading">
            <div>
                <h2>Account Profile</h2>
                <p>View and manage your account information.</p>
            </div>

            <a class="back-button"
               href="<?php echo $isLandlord ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>">
                &larr; Back to Dashboard
            </a>
        </div>

        <!-- Personal Information -->
        <section class="profile-section">

            <div class="section-heading">
                <div>
                    <h3>Personal Information</h3>
                    <p>Your registered account information.</p>
                </div>

                <button type="button" class="edit-button" id="editProfileButton">
                    Edit Information
                </button>
            </div>

            <form id="profileForm" action="process_update_profile.php" method="POST">
    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                <div class="profile-grid">

                    <div class="profile-field">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="full_name"
                               value="<?php echo htmlspecialchars($account['full_name'], ENT_QUOTES, 'UTF-8'); ?>"
                               readonly required maxlength="150">
                    </div>

                    <div class="profile-field">
                        <label for="birthdate">Birthdate</label>
                        <input type="date" id="birthdate" name="birthdate"
                               value="<?php echo htmlspecialchars($account['birthdate'], ENT_QUOTES, 'UTF-8'); ?>"
                               readonly required maxlength="150">
                    </div>

                    <div class="profile-field">
                        <label for="contactNumber">Contact Number</label>
                        <input type="tel" id="contactNumber" name="contact_number"
                               value="<?php echo htmlspecialchars($account['contact_number'], ENT_QUOTES, 'UTF-8'); ?>"
                               readonly required maxlength="150">
                    </div>

                    <div class="profile-field">
                        <label for="emailAddress">Email Address</label>
                        <input type="email" id="emailAddress" name="email"
                               value="<?php echo htmlspecialchars($account['email'], ENT_QUOTES, 'UTF-8'); ?>"
                               readonly required maxlength="150">
                    </div>

                </div>

                <div class="form-actions" id="profileActions" hidden>
                    <button type="button" class="cancel-button" id="cancelEditButton">
                        Cancel
                    </button>

                    <button type="submit" class="save-button">
                        Save Changes
                    </button>
                </div>

            </form>
        </section>


        <?php if ($isLandlord): ?>

        <!-- Landlord-Only Information -->
        <section class="profile-section">

            <div class="section-heading">
                <div>
                    <h3>Business and Property Information</h3>
                    <p>Information associated with your registered boarding house.</p>
                </div>
            </div>
            
<div class="profile-grid">

    <div class="profile-field">
        <label for="mayorPermit">Mayor's Permit Number</label>

        <input
            type="text"
            id="mayorPermit"
            value="<?php echo htmlspecialchars($property['mayor_permit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
            readonly
        >

        <small>This information cannot be changed here.</small>
    </div>

    <div class="profile-field">
        <label for="businessPermit">Business Permit Number</label>

        <input
            type="text"
            id="businessPermit"
            value="<?php echo htmlspecialchars($property['business_permit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
            readonly
        >
    </div>

    <div class="profile-field full-width">
        <label for="propertyLocation">Location of Property</label>

        <input
            type="text"
            id="propertyLocation"
            value="<?php echo htmlspecialchars($property['property_location'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
            readonly
        >
    </div>

</div>


        </section>

        <?php endif; ?>


        <!-- Account Security -->
        <section class="profile-section">

            <div class="section-heading">
                <div>
                    <h3>Account Security</h3>
                    <p>Change your password to keep your account secure.</p>
                </div>
            </div>

            <form id="passwordForm"
      action="process_update_password.php"
      method="POST">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                <div class="profile-grid">
                    <div id="passwordFeedback"
     class="form-feedback"
     role="status"
     aria-live="polite"
     hidden>
</div>

                    <div class="profile-field full-width">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword"
                               name="current_password"
                               placeholder="Enter your current password"
                               minlength="8" required>
                    </div>

                    <div class="profile-field">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword"
                               name="new_password"
                               placeholder="Enter your new password"
                               minlength="8" required>
                    </div>

                    <div class="profile-field">
                        <label for="confirmPassword">Confirm New Password</label>
                        <input type="password" id="confirmPassword"
                               name="confirm_password"
                               placeholder="Confirm your new password"
                               minlength="8" required>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="save-button">
                        Update Password
                    </button>
                </div>

            </form>

        </section>


        <!-- Account Management -->
        <section class="profile-section danger-section">

            <div class="section-heading">
                <div>
                    <h3>Account Management</h3>
                    <p>Manage the status of your account.</p>
                </div>
            </div>

            <div class="delete-account-container">

    <div>
        <h4>Account Actions</h4>
        <p>
            You can log out of your account or permanently delete
            your account and its associated information.
        </p>
    </div>

    <div class="account-action-buttons">

        <!-- Logout Form -->
        <form action="logout.php" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
            >

            <button type="submit" class="logout-button">
                Log Out
            </button>

        </form>

        <!-- Delete Account Button -->
        <button type="button"
                class="delete-button"
                id="openDeleteModal">
            Delete Account
        </button>

    </div>

</div>

        </section>

    </main>


    
<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal" hidden>

    <div class="delete-modal">
        <input
    type="hidden"
    id="deleteCsrfToken"
    value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
>

        <button type="button" class="modal-close" id="closeDeleteModal">
            &times;
        </button>

        <h3>Delete Your Account?</h3>

        <p>
            Are you sure you want to proceed? This action is permanent.
            Your account and its associated information will be deleted.
        </p>

        <div class="profile-field">
            <label for="deletePassword">Current Password</label>

            <input
                type="password"
                id="deletePassword"
                placeholder="Enter your current password"
                autocomplete="current-password"
                required
            >
        </div>

        <div id="deleteFeedback"
             class="form-feedback"
             role="alert"
             aria-live="assertive"
             hidden>
        </div>

        <div class="modal-actions">

            <button type="button"
                    class="cancel-button"
                    id="cancelDelete">
                Cancel
            </button>

            <button type="button"
                    class="delete-button"
                    id="confirmDelete">
                Confirm Deletion
            </button>

        </div>

    </div>

</div>


    <script src="profile.js"></script>

</body>
</html>