<?php
session_start();
if (!isset($_SESSION['id_compte'])) {
    header('Location: ../../public/connexion.php?erreur=connexion_requise', true, 302);
    exit();
}

require_once '../bdd/connexion.php';
$pdo = connecterBase();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $date_activite = $_POST['date_activite'] ?? '';
    $lieu = trim($_POST['lieu'] ?? '');
    $capacite_max = (int)($_POST['capacite_max'] ?? 0);
    $id_categorie = (int)($_POST['id_categorie'] ?? 0);

    if ($titre !== '' && $description !== '' && $date_activite !== '' && $lieu !== '' && $capacite_max > 0 && $id_categorie > 0) {
        $sql = 'INSERT INTO activite (titre, description, date_activite, lieu, capacite_max, id_categorie)
                VALUES (:titre, :description, :date_activite, :lieu, :capacite_max, :id_categorie)';
        $req = $pdo->prepare($sql);
        $req->execute([
            'titre' => $titre,
            'description' => $description,
            'date_activite' => $date_activite,
            'lieu' => $lieu,
            'capacite_max' => $capacite_max,
            'id_categorie' => $id_categorie
        ]);

        header('Location: ../../public/activites.php?succes=1', true, 302);
        exit();
    }
}

header('Location: ../../public/creer_activite.php?erreur=1', true, 302);
exit();