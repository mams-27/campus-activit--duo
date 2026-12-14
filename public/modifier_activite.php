<?php
session_start();
if (!isset($_SESSION['id_compte'])) {
    header('Location: connexion.php?erreur=connexion_requise', true, 302);
    exit();
}

require_once __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

$id_activite = (int)($_GET['id'] ?? 0);
$req = $pdo->prepare('SELECT * FROM activite WHERE id_activite = :id');
$req->execute(['id' => $id_activite]);
$act = $req->fetch(PDO::FETCH_ASSOC);

if (!$act) {
    header('Location: activites.php', true, 302);
    exit();
}

$categories = $pdo->query('SELECT id_categorie, libelle FROM categorie ORDER BY libelle')->fetchAll(PDO::FETCH_ASSOC);
$dateForm = date('Y-m-d\TH:i', strtotime($act['date_activite']));

$titrePage = 'Modifier une activité';
require __DIR__ . '/../src/inclusions/entete.php';
?>

    <main class="container py-5" style="max-width: 600px;">
        <h1 class="mb-4">Modifier l'activité</h1>

        <form action="../src/traitement/traitement_modifier_activite.php" method="post" class="card p-4 shadow-sm">
            <input type="hidden" name="id_activite" value="<?= (int)$act['id_activite'] ?>">

            <div class="mb-3">
                <label for="titre" class="form-label">Titre :</label>
                <input type="text" id="titre" name="titre" class="form-control" value="<?= htmlspecialchars($act['titre']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="id_categorie" class="form-label">Catégorie :</label>
                <select id="id_categorie" name="id_categorie" class="form-select" required>
                    <?php foreach ($categories as $cat) : ?>
                        <option value="<?= (int)$cat['id_categorie'] ?>" <?= $cat['id_categorie'] == $act['id_categorie'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['libelle']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description :</label>
                <textarea id="description" name="description" class="form-control" rows="4" required><?= htmlspecialchars($act['description']) ?></textarea>
            </div>

            <div class="mb-3">
                <label for="date_activite" class="form-label">Date et heure :</label>
                <input type="datetime-local" id="date_activite" name="date_activite" class="form-control" value="<?= $dateForm ?>" required>
            </div>

            <div class="mb-3">
                <label for="lieu" class="form-label">Lieu :</label>
                <input type="text" id="lieu" name="lieu" class="form-control" value="<?= htmlspecialchars($act['lieu']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="capacite_max" class="form-label">Nombre de places maximum :</label>
                <input type="number" id="capacite_max" name="capacite_max" class="form-control" min="1" value="<?= (int)$act['capacite_max'] ?>" required>
            </div>

            <button type="submit" class="btn btn-warning w-100">Enregistrer les modifications</button>
        </form>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>