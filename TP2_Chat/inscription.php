<?php

require_once "database.php";

$erreurs = [];
$success = false;

$username = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";


    if (strlen($username) < 3 || strlen($username) > 50) {
        $erreurs[] = "Le nom d'utilisateur doit contenir entre 3 et 50 caractères.";
    }


    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 150
    ) {
        $erreurs[] = "Adresse email invalide.";
    }

    if (strlen($password) < 8 || strlen($password) > 72) {
        $erreurs[] = "Le mot de passe doit contenir entre 8 et 72 octets.";
    }

    if ($password !== $confirmation) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }

    if (empty($erreurs)) {

        $sql = "SELECT id FROM users
                WHERE username = ? OR email = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email]);

        if ($stmt->fetch()) {

            $erreurs[] = "Ce nom d'utilisateur ou cet email existe deja.";

        } else {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            try {
                $sql = "INSERT INTO users
                        (username, email, password)
                        VALUES (?, ?, ?)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $username,
                    $email,
                    $hash
                ]);

                $success = true;

            } catch (PDOException $e) {
                $erreurs[] = "Impossible de creer le compte.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <title>Inscription - Chat App</title>
</head>

<body class="auth-page">

    <main class="auth-card">

        <h1>Creer un compte</h1>

        <?php if ($success): ?>

        <p>Inscription reussie !</p>

        <a href="connexion.php">Se connecter</a>

        <?php else: ?>

        <?php foreach ($erreurs as $erreur): ?>

        <p style="color: red;">
            <?= htmlspecialchars($erreur) ?>
        </p>

        <?php endforeach; ?>

        <form method="POST" action="inscription.php">

            <label>Nom d'utilisateur :</label>

            <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required>

            <br><br>

            <label>Email :</label>

            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

            <br><br>

            <label>Mot de passe :</label>

            <input type="password" name="password" required>

            <br><br>

            <label>Confirmer le mot de passe :</label>

            <input type="password" name="confirmation" required>

            <br><br>

            <button type="submit">S'inscrire</button>

        </form>

        <p>
            Deja un compte ?
            <a href="connexion.php">Se connecter</a>
        </p>

        <?php endif; ?>
    </main>
</body>

</html>