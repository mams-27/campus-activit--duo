<?php
require_once __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

$id_activite = (int)($_GET['id'] ?? 0);
$sql = 'SELECT a.*, c.libelle AS categorie
        FROM activite a
        JOIN categorie c ON a.id_categorie = c.id_categorie
        WHERE a.id_activite = :id';
$req = $pdo->prepare($sql);
$req->execute(['id' => $id_activite]);
$act = $req->fetch(PDO::FETCH_ASSOC);

if (!$act) {
    header('Location: activites.php', true, 302);
    exit();
}

$reqInscrits = $pdo->prepare(
    'SELECT co.id_compte, co.nom, co.prenom
     FROM inscription i
     JOIN compte co ON i.id_compte = co.id_compte
     WHERE i.id_activite = :id
     ORDER BY i.date_inscription ASC'
);
$reqInscrits->execute(['id' => $id_activite]);
$inscrits = $reqInscrits->fetchAll(PDO::FETCH_ASSOC);

$titrePage = $act['titre'];
require __DIR__ . '/../src/inclusions/entete.php';

$estConnecte = isset($_SESSION['id_compte']);
$dejaInscrit = false;
if ($estConnecte) {
    foreach ($inscrits as $ins) {
        if ((int)$ins['id_compte'] === (int)$_SESSION['id_compte']) {
            $dejaInscrit = true;
            break;
        }
    }
}
$placesRestantes = (int)$act['capacite_max'] - count($inscrits);
?>

    <main class="container py-5" style="max-width: 750px;">
        <a href="activites.php" class="text-decoration-none">&larr; Retour au catalogue</a>

        <div class="card shadow-sm p-4 mt-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="badge bg-secondary mb-2"><?= htmlspecialchars($act['categorie']) ?></span>
                    <h1 class="h3"><?= htmlspecialchars($act['titre']) ?></h1>
                </div>

                <?php if ($estConnecte) : ?>
                    <div class="d-flex gap-2">
                        <a href="modifier_activite.php?id=<?= (int)$act['id_activite'] ?>" class="btn btn-outline-warning btn-sm">Modifier</a>
                        <form action="../src/traitement/traitement_supprimer_activite.php" method="post" onsubmit="return confirm('Supprimer définitivement cette activité ?');">
                            <input type="hidden" name="id_activite" value="<?= (int)$act['id_activite'] ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <p class="text-muted mt-2">
                <?= htmlspecialchars($act['lieu']) ?> — <?= date('d/m/Y à H:i', strtotime($act['date_activite'])) ?>
            </p>
            <p><?= nl2br(htmlspecialchars($act['description'])) ?></p>
            <p class="fw-semibold">Places disponibles : <?= max(0, $placesRestantes) ?> / <?= (int)$act['capacite_max'] ?></p>

            <?php if (!$estConnecte) : ?>
                <a href="connexion.php" class="btn btn-primary">Connectez-vous pour vous inscrire</a>
            <?php elseif ($dejaInscrit) : ?>
                <div class="alert alert-success mb-0">Vous êtes déjà inscrit à cette activité.</div>
            <?php elseif ($placesRestantes <= 0) : ?>
                <div class="alert alert-warning mb-0">Cette activité est complète.</div>
            <?php else : ?>
                <form action="../src/traitement/traitement_inscription_activite.php" method="post">
                    <input type="hidden" name="id_activite" value="<?= (int)$act['id_activite'] ?>">
                    <button type="submit" class="btn btn-primary">S'inscrire à cette activité</button>
                </form>
            <?php endif; ?>
        </div>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>