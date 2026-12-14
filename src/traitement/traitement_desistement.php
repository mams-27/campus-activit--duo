<?php
session_start();
if (!isset($_SESSION["id_compte"])) {
    header("Location: ../../public/connexion.php?erreur=connexion_requise", true, 302);
    exit();
}

require_once __DIR__ . '/../bdd/connexion.php';
$pdo = connecterBase();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_activite"])) {
    $sql = "DELETE FROM inscription WHERE id_compte = :id_compte AND id_activite = :id_activite";
    $req = $pdo->prepare($sql);
    $req->execute([
        "id_compte" => $_SESSION["id_compte"],
        "id_activite" => (int) $_POST["id_activite"]
    ]);
}

header("Location: ../../public/mes_inscriptions.php", true, 302);
exit();