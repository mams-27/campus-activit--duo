<?php
$titrePage = 'Détail de l\'activité';

require_once __DIR__ . '/../src/bdd/connexion.php';
require __DIR__ . '/../src/inclusions/entete.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$activite = null;
$erreur = null;
$dejaInscrit = false;

if ($id === false || $id === null || $id <= 0) {
    $erreur = "L'identifiant de l'activité est invalide.";
} else {
    $pdo = connecterBase();
    $requete = $pdo->prepare(
            'SELECT a.id, a.titre, a.description, a.date_activite, a.lieu, a.capacite, a.etat,
                c.libelle AS categorie_libelle,
                (SELECT COUNT(*) FROM inscription i WHERE i.id_activite = a.id) AS nb_inscrits
         FROM activite a
         INNER JOIN categorie c ON a.id_categorie = c.id_categorie
         WHERE a.id = :id'
    );
    $requete->execute(['id' => $id]);
    $activite = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$activite) {
        $erreur = "Aucune activité ne correspond à cet identifiant.";
    } else {
        $titrePage = $activite['titre'];
        if (isset($_SESSION['id_compte'])) {
            $verif = $pdo->prepare('SELECT 1 FROM inscription WHERE id_compte = :id_compte AND id_activite = :id_activite');
            $verif->execute([
                    'id_compte' => $_SESSION['id_compte'],
                    'id_activite' => $id
            ]);
            $dejaInscrit = (bool) $verif->fetch();
        }
    }
}
?>

    <main class="container py-5">
        <div class="mb-4">
            <a href="activites.php" class="btn btn-outline-secondary btn-sm">← Retour au catalogue</a>
        </div>

        <?php if (isset($_GET['inscrit'])) : ?>
            <div class="alert alert-success">Votre inscription à cette activité est confirmée !</div>
        <?php elseif (isset($_GET['erreur'])) : ?>
            <div class="alert alert-danger">Impossible de valider l'inscription (activité complète, annulée ou déjà inscrit).</div>
        <?php endif; ?>

        <?php if ($erreur !== null) : ?>
            <div class="alert alert-warning"><?= htmlspecialchars($erreur) ?></div>
        <?php else : ?>
            <?php $placesRestantes = max(0, (int) $activite['capacite'] - (int) $activite['nb_inscrits']); ?>
            <article class="card shadow-sm">
                <div class="card-body p-4">
                    <p class="eyebrow mb-1"><?= htmlspecialchars($activite['categorie_libelle']) ?></p>
                    <h1 class="mb-3"><?= htmlspecialchars($activite['titre']) ?></h1>

                    <ul class="list-unstyled text-muted mb-4">
                        <li><strong>Date et heure :</strong> <?= htmlspecialchars(date('d/m/Y à H:i', strtotime($activite['date_activite']))) ?></li>
                        <li><strong>Lieu :</strong> <?= htmlspecialchars($activite['lieu']) ?></li>
                        <li><strong>Places restantes :</strong> <?= $placesRestantes ?> / <?= (int) $activite['capacite'] ?></li>
                    </ul>

                    <h2 class="h5">Présentation</h2>
                    <p class="mb-4"><?= nl2br(htmlspecialchars($activite['description'])) ?></p>

                    <?php if (!isset($_SESSION['id_compte'])) : ?>
                        <a href="connexion.php?erreur=connexion_requise" class="btn btn-primary">Se connecter pour s'inscrire</a>
                    <?php elseif ($dejaInscrit) : ?>
                        <span class="badge bg-success fs-6">Vous êtes déjà inscrit</span>
                        <a href="mes_inscriptions.php" class="btn btn-outline-primary btn-sm ms-2">Voir mes inscriptions</a>
                    <?php elseif ($activite['etat'] === 'annulee') : ?>
                        <span class="badge bg-danger fs-6">Activité annulée</span>
                    <?php elseif ($placesRestantes === 0) : ?>
                        <span class="badge bg-secondary fs-6">Complet</span>
                    <?php else : ?>
                        <form action="../src/traitement/traitement_inscription_activite.php" method="post">
                            <input type="hidden" name="id_activite" value="<?= (int) $activite['id'] ?>">
                            <button type="submit" class="btn btn-success">S'inscrire à cette activité</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>