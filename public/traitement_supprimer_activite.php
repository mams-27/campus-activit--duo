<?php
session_start();
if (!isset($_SESSION['id_compte'])) {
    header('Location: ../../public/connexion.php?erreur=connexion_requise', true, 302);
    exit();
}

require_once '../bdd/connexion.php';
$pdo = connecterBase();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_activite'])) {
    $id_activite = (int)$_POST['id_activite'];

    // Supprime d'abord les inscriptions liées (si pas de ON DELETE CASCADE) puis l'activité
    $pdo->prepare('DELETE FROM inscription WHERE id_activite = :id')->execute(['id' => $id_activite]);
    $pdo->prepare('DELETE FROM activite WHERE id_activite = :id')->execute(['id' => $id_activite]);
}

header('Location: ../../public/activites.php?succes=1', true, 302);
exit();