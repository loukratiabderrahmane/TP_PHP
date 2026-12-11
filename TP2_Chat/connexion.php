<?php

session_start();

require_once "database.php";

$erreurs = [];
$email = "";

if (isset($_SESSION["user_id"])) {
    header("Location: chat.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse email invalide.";
    }

    if (empty($password)) {
        $erreurs[] = "Le mot de passe est obligatoire.";
    }

    if (empty($erreurs)) {

        // Rechercher l'utilisateur
        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        $user = $stmt->fetch();

        // Verifier le mot de passe
        if (
            $user && password_verify(
                $password,
                $user["password"]
            )
        ) {

            // Renouveler l'identifiant de session
            session_regenerate_id(true);

            // Enregistrer les informations en session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];

            // Redirection
            header("Location: chat.php");
            exit;

        } else {

            $erreurs[] = "Email ou mot de passe incorrect.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Connexion - Chat App</title>
</head>

<body class="auth-page">

    <main class="auth-card">

        <h1>Connexion</h1>

        <?php foreach ($erreurs as $erreur): ?>

        <p style="color: red;">
            <?= htmlspecialchars($erreur) ?>
        </p>

        <?php endforeach; ?>

        <form method="POST" action="connexion.php">

            <label>Email :</label>

            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

            <br><br>

            <label>Mot de passe :</label>

            <input type="password" name="password" required>

            <br><br>

            <button type="submit">Se connecter</button>

        </form>

        <p>
            Pas encore de compte ?
            <a href="inscription.php">S'inscrire</a>
        </p>
    </main>
</body>

</html>