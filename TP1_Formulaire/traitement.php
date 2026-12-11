<?php

require_once "connexion.php";

$erreurs = [];

$nom = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$age = $_POST["age"] ?? "";
$mail = trim($_POST["mail"] ?? "");
$filiere = $_POST["filiere"] ?? "";

$filieres = ["GI", "IDIA", "GTR"];

// Validation du nom
if (empty($nom)) {
    $erreurs[] = "Le nom est obligatoire.";
}

if (empty($prenom)) {
    $erreurs[] = "Le prénom est obligatoire.";
}


if (filter_var($age, FILTER_VALIDATE_INT) === false
    || $age < 17 || $age > 60) {

    $erreurs[] = "L'âge doit être compris entre 17 et 60 ans.";
}


if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "Adresse email invalide.";
}


if (!in_array($filiere, $filieres, true)) {
    $erreurs[] = "Filière invalide.";
}


if (empty($erreurs)) {

    try {

        $sql = "INSERT INTO etudiants
                (nom, prenom, age, mail, filiere)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $nom,
            $prenom,
            $age,
            $mail,
            $filiere
        ]);

    } catch (PDOException $e) {

        $erreurs[] = "Une erreur est survenue lors de l'inscription.";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Résultat de l'inscription</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <nav>
        <div class="logo">Student Manager</div>

        <div>
            <a href="index.php">Inscription</a>
            <a href="recherche.php">Recherche</a>
        </div>
    </nav>

    <main class="container">

        <h1>Résultat de l'inscription</h1>

        <?php if (empty($erreurs)): ?>

        <div class="success">
            <h2>Inscription réussie !</h2>

            <p>L'étudiant a été enregistré avec succès.</p>
        </div>

        <div class="result">

            <h2>Informations de l'étudiant</h2>

            <hr>

            <p>
                <strong>Nom :</strong>
                <?= htmlspecialchars($nom) ?>
            </p>

            <p>
                <strong>Prenom :</strong>
                <?= htmlspecialchars($prenom) ?>
            </p>

            <p>
                <strong>Âge :</strong>
                <?= htmlspecialchars($age) ?> ans
            </p>

            <p>
                <strong>Email :</strong>
                <?= htmlspecialchars($mail) ?>
            </p>

            <p>
                <strong>Filière :</strong>
                <?= htmlspecialchars($filiere) ?>
            </p>

        </div>

        <a href="index.php" class="btn">
            Nouvelle inscription
        </a>

        <a href="recherche.php" class="btn">
            Rechercher un étudiant
        </a>

        <?php else: ?>

        <div class="error">

            <h2>Inscription échouée</h2>

            <?php foreach ($erreurs as $erreur): ?>

            <p>• <?= htmlspecialchars($erreur) ?></p>

            <?php endforeach; ?>

        </div>

        <a href="index.php" class="btn">
            Retour au formulaire
        </a>

        <?php endif; ?>

    </main>

</body>

</html>