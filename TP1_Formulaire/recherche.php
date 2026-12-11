<?php

require_once "connexion.php";

$erreurs = [];
$etudiants = [];

$nom = trim($_GET["nom"] ?? "");
$prenom = trim($_GET["prenom"] ?? "");
$filiere = $_GET["filiere"] ?? "";

$rechercheEffectuee = isset($_GET["nom"]);

$filieres = ["GI", "IDIA", "GTR"];

if ($rechercheEffectuee) {

    if (empty($nom)) {
        $erreurs[] = "Le nom est obligatoire.";
    }

    if (empty($prenom)) {
        $erreurs[] = "Le prénom est obligatoire.";
    }

    if (!in_array($filiere, $filieres, true)) {
        $erreurs[] = "Filière invalide.";
    }

    if (empty($erreurs)) {

        try {

            $sql = "SELECT * FROM etudiants
                    WHERE nom = ?
                    AND prenom = ?
                    AND filiere = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $nom,
                $prenom,
                $filiere
            ]);

            $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            $erreurs[] = "Une erreur est survenue lors de la recherche.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Recherche étudiant</title>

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

        <h1>Rechercher un étudiant</h1>

        <p class="subtitle">
            Retrouvez les étudiants enregistrés dans la plateforme.
        </p>

        <form method="GET" action="recherche.php">

            <label for="nom">Nom</label>

            <input type="text" name="nom" id="nom" placeholder="Saisir le nom" value="<?= htmlspecialchars($nom) ?>"
                required>

            <label for="prenom">Prénom</label>

            <input type="text" name="prenom" id="prenom" placeholder="Saisir le prénom"
                value="<?= htmlspecialchars($prenom) ?>" required>

            <label for="filiere">Filière</label>

            <select name="filiere" id="filiere" required>

                <option value="">Choisir une filière</option>

                <?php foreach ($filieres as $item): ?>

                <option value="<?= $item ?>" <?= $filiere === $item ? "selected" : "" ?>>
                    <?= $item ?>
                </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">
                Rechercher
            </button>

            <a href="recherche.php" class="btn btn-secondary">
                Réinitialiser
            </a>

        </form>

        <?php if ($rechercheEffectuee): ?>

        <hr>

        <?php if (!empty($erreurs)): ?>

        <div class="error">

            <h2>Recherche échouée</h2>

            <?php foreach ($erreurs as $erreur): ?>

            <p>• <?= htmlspecialchars($erreur) ?></p>

            <?php endforeach; ?>

        </div>

        <?php elseif (empty($etudiants)): ?>

        <div class="error">

            <h2>Aucun étudiant trouvé</h2>

            <p>Veuillez vérifier les informations saisies.</p>

        </div>

        <?php else: ?>

        <div class="success">

            <strong>
                <?= count($etudiants) ?> étudiant(s) trouvé(s).
            </strong>

        </div>

        <?php foreach ($etudiants as $etudiant): ?>

        <div class="result">

            <h2>
                <?= htmlspecialchars($etudiant["prenom"]) ?>
                <?= htmlspecialchars($etudiant["nom"]) ?>
            </h2>

            <hr>

            <p>
                <strong>Identifiant :</strong>
                <?= htmlspecialchars($etudiant["id"]) ?>
            </p>

            <p>
                <strong>Âge :</strong>
                <?= htmlspecialchars($etudiant["age"]) ?> ans
            </p>

            <p>
                <strong>Email :</strong>
                <?= htmlspecialchars($etudiant["mail"]) ?>
            </p>

            <p>
                <strong>Filière :</strong>
                <span class="badge">
                    <?= htmlspecialchars($etudiant["filiere"]) ?>
                </span>
            </p>

        </div>

        <?php endforeach; ?>

        <?php endif; ?>

        <?php endif; ?>

    </main>

</body>

</html>