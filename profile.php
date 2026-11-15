<?php

require_once "auth.php";

requireAuth();

$accountRole = $_SESSION["account_type"];

$isLandlord = ($accountRole === "landlord");

$pageTitle = $isLandlord ? "Landlord Profile" : "Boarder Profile";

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

            <form id="profileForm">

                <div class="profile-grid">

                    <div class="profile-field">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="full_name"
                               value="Sample Account Name" readonly>
                    </div>

                    <div class="profile-field">
                        <label for="birthdate">Birthdate</label>
                        <input type="date" id="birthdate" name="birthdate"
                               value="2000-01-01" readonly>
                    </div>

                    <div class="profile-field">
                        <label for="contactNumber">Contact Number</label>
                        <input type="tel" id="contactNumber" name="contact_number"
                               value="09XXXXXXXXX" readonly>
                    </div>

                    <div class="profile-field">
                        <label for="emailAddress">Email Address</label>
                        <input type="email" id="emailAddress" name="email"
                               value="sample@email.com" readonly>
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
                    <input type="text" id="mayorPermit"
                           value="MAYOR-PERMIT-0001" readonly>
                    <small>This information cannot be changed here.</small>
                </div>

                <div class="profile-field">
                    <label for="businessPermit">Business Permit Number</label>
                    <input type="text" id="businessPermit"
                           value="BUSINESS-PERMIT-0001" readonly>
                </div>

                <div class="profile-field full-width">
                    <label for="propertyLocation">Location of Property</label>
                    <input type="text" id="propertyLocation"
                           value="Sample Property Address" readonly>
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

            <form id="passwordForm">

                <div class="profile-grid">

                    <div class="profile-field full-width">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword"
                               name="current_password"
                               placeholder="Enter your current password">
                    </div>

                    <div class="profile-field">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword"
                               name="new_password"
                               placeholder="Enter your new password">
                    </div>

                    <div class="profile-field">
                        <label for="confirmPassword">Confirm New Password</label>
                        <input type="password" id="confirmPassword"
                               name="confirm_password"
                               placeholder="Confirm your new password">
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

            <button type="button" class="modal-close" id="closeDeleteModal">
                &times;
            </button>

            <h3>Delete Your Account?</h3>

            <p>
                Are you sure you want to proceed? Account deletion may affect
                information associated with your boarding house, messages,
                and other records.
            </p>

            <div class="modal-actions">
                <button type="button" class="cancel-button" id="cancelDelete">
                    Cancel
                </button>

                <button type="button" class="delete-button" id="confirmDelete">
                    Confirm Deletion
                </button>
            </div>

        </div>

    </div>

    <script src="profile.js"></script>

</body>
</html>