<?php
$titrePage = 'Connexion';
require __DIR__ . '/../src/inclusions/entete.php';
?>

    <main class="container py-5" style="max-width: 500px;">
        <h1 class="mb-4">Connexion</h1>

        <?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'connexion_requise') : ?>
            <div class="alert alert-warning">Vous devez être connecté pour accéder à cette page.</div>
        <?php elseif (isset($_GET['erreur'])) : ?>
            <div class="alert alert-danger">Email ou mot de passe incorrect.</div>
        <?php endif; ?>

        <form action="../src/traitement/traitement_connexion.php" method="post" class="card p-4 shadow-sm">
            <div class="mb-3">
                <label for="email" class="form-label">Email :</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe :</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
        </form>

        <p class="mt-3 text-center">
            <a href="inscription.php">Créer un compte</a>
        </p>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>