<?php

session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Redirect authenticated users away from the login page.
if (isset($_SESSION["account_id"])) {

    if ($_SESSION["account_type"] === "boarder") {
        header("Location: user_dashboard.php");
        exit();
    }

    if ($_SESSION["account_type"] === "landlord") {
        header("Location: admin_dashboard.php");
        exit();
    }

}

// Retrieve login error message.
$loginError = $_SESSION["login_error"] ?? "";

unset($_SESSION["login_error"]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main-container">
        <div class="image-container-bg">
            <div class="left-box">
        <div class="first-inner-lbox">
            <img src="assets/talisay.png" alt="Logo" class="talisay">
        <div class="inner-filbox">
            <h1>TALISAY CITY</h1>
        <p><i>Boarding House Inquiry System</i></p>
        </div>
        </div>
        <div class="second-inner-lbox">
            <h2>Find your</h2>
            <h3>perfect stay.</h3>
            <p><i>Your home away from home starts here.</i></p>
            <p id="lmao"><i>Sponsored by Julian's Canton.</i></p>
        </div>
    </div>
        </div>

<!-- =============================================================================================== -->

    <!-- SA SULOD SANG INI NGA SECTION ANG FORM FOR THE LOG IN
    [ 'processLogIn.php' ] LANG ANG INAME PARA SA LOGIC SANG LOGIN -->

    <div class="right-box">
        <div class="first-inner-rbox">
            <img src="assets/locate.png" alt="Locate" class="locate">
            <p id="lmao2">Welcome!</p>
            <p>Login to find the best boarding house of your choice!</p>
        </div>
        <div class="second-inner-rbox">
            <form action="process_login.php" method="POST" autocomplete="on">
            <input type="email" name="email" placeholder="Enter Email Address" autocomplete="off" required>
            <br><br>

            <input type="password" name="password" placeholder="Enter User Password" autocomplete="new-password" required>
            <br><br>
            <input type="submit" value="Login"></input>
        </form>

<!-- =============================================================================================== -->

        <!-- Echo Goes Here For the Invalid Entry -->
        <?php if ($loginError !== ""): ?>
    <p style="color: red; text-align: center; border: none">
        <?= htmlspecialchars($loginError) ?>
    </p>
<?php endif; ?>
        </div>

<!-- =============================================================================================== -->

        <div><hr></div>
        <div class="third-box">
            Don't have an account?
            <a href="signup.php"> Sign up.</a>
        </div>
    </div>
    </div>

    <script src="auth.js"></script>
</body>
</html>