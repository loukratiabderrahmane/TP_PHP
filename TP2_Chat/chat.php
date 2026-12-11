<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit;
}

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ChatSpace</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="chat-page">

    <div class="chat-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">💬 ChatSpace</div>

            <div class="profile">

                <div class="avatar">👤</div>

                <div>
                    <strong>
                        <?= htmlspecialchars($_SESSION["username"]) ?>
                    </strong>

                    <p class="online">● Connecté</p>
                </div>

            </div>

            <p class="section-title">CONVERSATIONS</p>

            <div class="conversation active">
                <span class="group-icon">👥</span>

                <div>
                    <strong>Discussion générale</strong>
                    <p>Conversation de groupe</p>
                </div>
            </div>

            <form method="POST" action="deconnexion.php" class="logout-form">

                <button type="submit" class="logout-btn">
                    Se déconnecter
                </button>

            </form>

        </aside>

        <!-- CHAT PRINCIPAL -->
        <main class="chat-main">

            <header class="chat-header">

                <div class="group-icon">👥</div>

                <div>
                    <h2>Discussion générale</h2>
                    <p>Espace de communication</p>
                </div>

            </header>

            <!-- MESSAGES -->
            <div id="messages" data-user-id="<?= (int) $_SESSION["user_id"] ?>">
            </div>

            <p id="status" aria-live="polite"></p>

            <!-- FORMULAIRE -->
            <form id="message-form" method="POST" action="envoyer_message.php">

                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                <textarea id="message-input" name="message" placeholder="Écrire votre message..." maxlength="1000"
                    required></textarea>

                <button type="submit">
                    Envoyer ➤
                </button>

            </form>

        </main>

    </div>

    <script src="script.js"></script>

</body>

</html>