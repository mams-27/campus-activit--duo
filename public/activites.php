<?php
require_once __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

$sql = 'SELECT a.*, c.libelle AS categorie
        FROM activite a
        JOIN categorie c ON a.id_categorie = c.id_categorie
        ORDER BY a.date_activite ASC';
$activites = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$titrePage = 'Catalogue des activités';
require __DIR__ . '/../src/inclusions/entete.php';
?>

    <main class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <small class="text-uppercase text-muted">CATALOGUE</small>
                <h1 class="mb-0">Les activités à venir</h1>
            </div>
            <?php if (isset($_SESSION['id_compte'])) : ?>
                <a href="creer_activite.php" class="btn btn-primary">+ Nouvelle activité</a>
            <?php endif; ?>
        </div>

        <?php if (isset($_GET['succes'])) : ?>
            <div class="alert alert-success">Opération effectuée avec succès.</div>
        <?php endif; ?>

        <div class="row g-4">
            <?php foreach ($activites as $act) : ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm p-3">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary align-self-start mb-2"><?= htmlspecialchars($act['categorie']) ?></span>
                            <h2 class="h4"><?= htmlspecialchars($act['titre']) ?></h2>
                            <p class="text-muted small">
                                <?= htmlspecialchars($act['lieu']) ?> — <?= date('d/m/Y à H:i', strtotime($act['date_activite'])) ?>
                            </p>
                            <p><?= htmlspecialchars($act['description']) ?></p>
                            <p class="text-muted small mt-auto">Capacité : <?= (int)$act['capacite_max'] ?> places</p>
                            <a href="activite.php?id=<?= (int)$act['id_activite'] ?>" class="btn btn-primary w-100">Voir le détail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>