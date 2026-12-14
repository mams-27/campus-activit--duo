<?php
session_start();
if (!isset($_SESSION['id_compte'])) {
    header('Location: ../../public/connexion.php?erreur=connexion_requise', true, 302);
    exit();
}

require_once '../bdd/connexion.php';
$pdo = connecterBase();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_activite = (int)($_POST['id_activite'] ?? 0);
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_activite = $_POST['date_activite'] ?? '';
    $lieu = trim($_POST['lieu'] ?? '');
    $capacite_max = (int)($_POST['capacite_max'] ?? 0);
    $id_categorie = (int)($_POST['id_categorie'] ?? 0);

    if ($id_activite > 0 && $titre !== '' && $description !== '' && $date_activite !== '' && $lieu !== '' && $capacite_max > 0 && $id_categorie > 0) {
        $sql = 'UPDATE activite
                SET titre = :titre, description = :description, date_activite = :date_activite,
                    lieu = :lieu, capacite_max = :capacite_max, id_categorie = :id_categorie
                WHERE id_activite = :id_activite';
        $req = $pdo->prepare($sql);
        $req->execute([
            'titre' => $titre,
            'description' => $description,
            'date_activite' => $date_activite,
            'lieu' => $lieu,
            'capacite_max' => $capacite_max,
            'id_categorie' => $id_categorie,
            'id_activite' => $id_activite
        ]);

        header('Location: ../../public/activite.php?id=' . $id_activite, true, 302);
        exit();
    }
}

header('Location: ../../public/activites.php', true, 302);
exit();