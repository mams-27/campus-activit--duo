<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titrePage ?? 'Accueil') ?> | Campus activités</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<header class="bg-white border-bottom">
    <nav class="navbar container py-3">
        <a class="navbar-brand fw-bold" href="index.php">Campus activités</a>

        <div class="d-flex align-items-center gap-3">
            <a href="activites.php">Catalogue</a>

            <?php if (isset($_SESSION["id_compte"])) : ?>
                <a href="mes_inscriptions.php">Mes inscriptions</a>
                <a href="mes_activites.php">Mes activités</a>
                <span class="text-muted small">Bonjour, <?= htmlspecialchars($_SESSION["prenom"]) ?></span>
                <a href="deconnexion.php" class="btn btn-outline-danger btn-sm">Déconnexion</a>
            <?php else : ?>
                <a href="connexion.php">Connexion</a>
                <a href="inscription.php" class="btn btn-primary btn-sm">Inscription</a>
            <?php endif; ?>
        </div>
    </nav>
</header>