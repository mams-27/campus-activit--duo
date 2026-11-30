<?php
$titrePage = 'Détail de l\'activité';

require_once __DIR__ . '/../src/bdd/connexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$activite = null;
$erreur = null;

if ($id === false || $id === null || $id <= 0) {
    $erreur = "L'identifiant de l'activité est invalide.";
} else {
    $pdo = connecterBase();
    $requete = $pdo->prepare(
        'SELECT id, titre, description, date_activite, lieu, capacite
         FROM activite
         WHERE id = :id'
    );
    $requete->execute(['id' => $id]);
    $activite = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$activite) {
        $erreur = "Aucune activité ne correspond à cet identifiant.";
    } else {
        $titrePage = $activite['titre'];
    }
}

require __DIR__ . '/../src/inclusions/entete.php';
?>

    <main class="container py-5">
        <div class="mb-4">
            <a href="activites.php" class="btn btn-outline-secondary btn-sm">← Retour au catalogue</a>
        </div>

        <?php if ($erreur !== null) : ?>
            <div class="alert alert-warning"><?= htmlspecialchars($erreur) ?></div>
        <?php else : ?>
            <article class="card shadow-sm">
                <div class="card-body p-4">
                    <p class="eyebrow mb-1">FICHE ACTIVITÉ</p>
                    <h1 class="mb-3"><?= htmlspecialchars($activite['titre']) ?></h1>

                    <ul class="list-unstyled text-muted mb-4">
                        <li><strong>Date et heure :</strong> <?= htmlspecialchars(date('d/m/Y à H:i', strtotime($activite['date_activite']))) ?></li>
                        <li><strong>Lieu :</strong> <?= htmlspecialchars($activite['lieu']) ?></li>
                        <li><strong>Capacité maximale :</strong> <?= (int) $activite['capacite'] ?> places</li>
                    </ul>

                    <h2 class="h5">Présentation</h2>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($activite['description'])) ?></p>
                </div>
            </article>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>