<?php
$titrePage = 'Inscription';
require __DIR__ . '/../src/inclusions/entete.php';
?>

    <main class="container py-5" style="max-width: 500px;">
        <h1 class="mb-4">Créer un compte</h1>

        <?php if (isset($_GET['erreur'])) : ?>
            <div class="alert alert-danger">Erreur : vérifie tes champs (email déjà pris ou mots de passe différents).</div>
        <?php endif; ?>

        <form action="../src/traitement/traitement_inscription.php" method="post" class="card p-4 shadow-sm">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom :</label>
                <input id="nom" type="text" name="nom" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom :</label>
                <input id="prenom" type="text" name="prenom" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email :</label>
                <input id="email" type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe :</label>
                <input id="mot_de_passe" type="password" name="mot_de_passe" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="confirmation" class="form-label">Confirmation :</label>
                <input id="confirmation" type="password" name="confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Créer un compte</button>
        </form>

        <p class="mt-3 text-center">
            <a href="connexion.php">Se connecter</a>
        </p>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>