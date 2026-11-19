<?php

require_once "auth.php";

requireAuth("boarder");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
    name="csrf-token"
    content="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
>
    <title>User Messages</title>

    <link rel="stylesheet" href="styleUserDashboard.css">
    <link rel="stylesheet" href="styleMessages.css">

    <script src="messages.js" defer></script>
</head>

<body
    data-role="user"
    data-account-id="<?php echo htmlspecialchars((string) $_SESSION['account_id'], ENT_QUOTES, 'UTF-8'); ?>"
>

    <!-- ======================================== STRICTLY DO NOT TOUCH THE CODE BELOW THIS LINE ======================================== -->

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
            <p>User Dashboard</p>
        </div>

        <div class="logo-container-profile">
            <a href="profile.php" class="header-profile">
        <img class="logo-profile"
             src="assets/user.png"
             alt="Account Profile">
    </a>
        </div>
    </div>

    <!-- ======================================== STRICTLY DO NOT TOUCH THE CODE ABOVE THIS LINE ======================================== -->

    <div class="first-container">
        <div class="random-rectangle"></div>

        <div class="first-container-text">
            <h1>Messages</h1>
            <br>
            <p>Communicate with the boarding houses you're interested in.</p>
        </div>
    </div>

    <div class="button-container">

        <a href="user_dashboard.php" class="custom-button">
            Dashboard
        </a>

        <a href="favorites.php" class="custom-button">
            Favorites
        </a>

        <a href="user_messages.php" class="custom-button active-button">
            Messages
        </a>

    </div>

    <!-- MESSAGING INTERFACE -->

    <main class="messages-page">

        <div class="messages-heading">
            <div>
                <h2>Your Conversations</h2>
                <p>Keep track of your boarding house inquiries.</p>
            </div>
        </div>

        <div class="messages-layout">

            <!-- CONVERSATION LIST -->

            <section class="conversation-panel">

                <div class="conversation-header">
                    <h3>Conversations</h3>
                    <span id="conversationCount">0</span>
                </div>

                <div class="conversation-search">
                    <input
                        type="search"
                        id="conversationSearch"
                        placeholder="Search boarding houses..."
                    >
                </div>

                <div id="conversationList" class="conversation-list">
                </div>

            </section>

            <!-- CHAT WINDOW -->

            <section class="chat-panel">

                <div id="chatPlaceholder" class="chat-placeholder">
                    <h3>Select a Conversation</h3>
                    <p>Choose a boarding house to view your messages.</p>
                </div>

                <div id="activeChat" class="active-chat" hidden>

                    <div class="chat-header">
                        <div>
                            <h3 id="chatName">Conversation</h3>
                            <p id="chatProperty">Boarding House</p>
                        </div>
                    </div>

                    <div id="messageContainer" class="message-container">
                    </div>

                    <form id="messageForm" class="message-composer">

                        <textarea
                            id="messageInput"
                            placeholder="Write a message..."
                            rows="1"
                            required
                            maxlength="2000"
                        ></textarea>

                        <button type="submit" id="sendButton">
                            Send
                        </button>

                    </form>

                </div>

            </section>

        </div>

    </main>

</body>
</html>
