<?php
$titrePage = 'Catalogue des activités';

require_once __DIR__ . '/../src/bdd/connexion.php';

$pdo = connecterBase();
$requete = $pdo->query(
        'SELECT id, titre, description, date_activite, lieu, capacite
     FROM activite
     WHERE date_activite >= NOW()
     ORDER BY date_activite ASC'
);
$activites = $requete->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../src/inclusions/entete.php';
?>

    <main class="container py-5">
        <div class="mb-4">
            <p class="eyebrow mb-1">CATALOGUE</p>
            <h1 class="mb-0">Les activités à venir</h1>
        </div>

        <?php if (empty($activites)) : ?>
            <div class="alert alert-info">Aucune activité à venir n'est disponible pour le moment.</div>
        <?php else : ?>
            <div class="row g-4">
                <?php foreach ($activites as $activite) : ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h2 class="h5 card-title">
                                    <?= htmlspecialchars($activite['titre']) ?>
                                </h2>
                                <p class="card-text text-muted small mb-2">
                                    <?= htmlspecialchars($activite['lieu']) ?>
                                    — <?= htmlspecialchars(date('d/m/Y à H:i', strtotime($activite['date_activite']))) ?>
                                </p>
                                <p class="card-text flex-grow-1">
                                    <?= htmlspecialchars($activite['description']) ?>
                                </p>
                                <p class="text-muted small mb-3">
                                    Capacité : <?= (int) $activite['capacite'] ?> places
                                </p>
                                <a href="activite.php?id=<?= (int) $activite['id'] ?>" class="btn btn-primary mt-auto">
                                    Voir le détail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>