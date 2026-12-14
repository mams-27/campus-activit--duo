<?php
session_start();
if (!isset($_SESSION['id_compte'])) {
    header('Location: connexion.php?erreur=connexion_requise', true, 302);
    exit();
}

require_once __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();
$categories = $pdo->query('SELECT id_categorie, libelle FROM categorie ORDER BY libelle')->fetchAll(PDO::FETCH_ASSOC);

$titrePage = 'Créer une activité';
require __DIR__ . '/../src/inclusions/entete.php';
?>

    <main class="container py-5" style="max-width: 600px;">
        <h1 class="mb-4">Proposer une activité</h1>

        <?php if (isset($_GET['erreur'])) : ?>
            <div class="alert alert-danger">Veuillez remplir tous les champs obligatoires correctement.</div>
        <?php endif; ?>

        <form action="../src/traitement/traitement_creer_activite.php" method="post" class="card p-4 shadow-sm">
            <div class="mb-3">
                <label for="titre" class="form-label">Titre :</label>
                <input id="titre" type="text" name="titre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="id_categorie" class="form-label">Catégorie :</label>
                <select id="id_categorie" name="id_categorie" class="form-select" required>
                    <?php foreach ($categories as $cat) : ?>
                        <option value="<?= (int)$cat['id_categorie'] ?>"><?= htmlspecialchars($cat['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description :</label>
                <textarea id="description" name="description" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label for="date_activite" class="form-label">Date et heure :</label>
                <input type="datetime-local" id="date_activite" name="date_activite" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="lieu" class="form-label">Lieu :</label>
                <input id="lieu" type="text" name="lieu" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="capacite_max" class="form-label">Nombre de places maximum :</label>
                <input id="capacite_max" type="number" name="capacite_max" class="form-control" min="1" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Publier l'activité</button>
        </form>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>