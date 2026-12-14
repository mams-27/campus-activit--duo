<?php
$titrePage = 'Mes inscriptions';
require_once __DIR__ . '/../src/bdd/connexion.php';
require __DIR__ . '/../src/inclusions/entete.php';

if (!isset($_SESSION['id_compte'])) {
    header('Location: connexion.php?erreur=connexion_requise');
    exit();
}

$pdo = connecterBase();
$requete = $pdo->prepare(
    'SELECT a.id, a.titre, a.date_activite, a.lieu, a.etat, c.libelle AS categorie_libelle
     FROM inscription i
     INNER JOIN activite a ON i.id_activite = a.id
     INNER JOIN categorie c ON a.id_categorie = c.id_categorie
     WHERE i.id_compte = :id_compte
     ORDER BY a.date_activite ASC'
);
$requete->execute(['id_compte' => $_SESSION['id_compte']]);
$inscriptions = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

    <main class="container py-5">
        <h1 class="mb-4">Mes inscriptions</h1>

        <?php if (empty($inscriptions)) : ?>
            <div class="alert alert-info">Vous n'êtes inscrit à aucune activité pour le moment.</div>
        <?php else : ?>
            <div class="row g-4">
                <?php foreach ($inscriptions as $activite) : ?>
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <p class="eyebrow mb-1"><?= htmlspecialchars($activite['categorie_libelle']) ?></p>
                                <h2 class="h5"><?= htmlspecialchars($activite['titre']) ?></h2>
                                <p class="text-muted small">
                                    <?= htmlspecialchars($activite['lieu']) ?> — <?= htmlspecialchars(date('d/m/Y à H:i', strtotime($activite['date_activite']))) ?>
                                </p>

                                <?php if ($activite['etat'] === 'annulee') : ?>
                                    <span class="badge bg-danger mb-3">Activité annulée</span>
                                <?php endif; ?>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="activite.php?id=<?= (int) $activite['id'] ?>" class="btn btn-outline-primary btn-sm">Voir la fiche</a>
                                    <form action="../src/traitement/traitement_desistement.php" method="post">
                                        <input type="hidden" name="id_activite" value="<?= (int) $activite['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Se désister</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>