<?php
session_start();
if (!isset($_SESSION["id_compte"])) {
    header("Location: ../../public/connexion.php?erreur=connexion_requise", true, 302);
    exit();
}

require_once __DIR__ . '/../bdd/connexion.php';
$pdo = connecterBase();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_activite"])) {
    $id_activite = (int) $_POST["id_activite"];
    $id_compte = (int) $_SESSION["id_compte"];

    $sql = "SELECT a.etat, a.capacite,
                   (SELECT COUNT(*) FROM inscription i WHERE i.id_activite = a.id) AS nb_inscrits,
                   (SELECT COUNT(*) FROM inscription i WHERE i.id_activite = a.id AND i.id_compte = :id_compte) AS deja_inscrit
            FROM activite a
            WHERE a.id = :id_activite";
    $req = $pdo->prepare($sql);
    $req->execute([
        "id_activite" => $id_activite,
        "id_compte" => $id_compte
    ]);
    $infos = $req->fetch(PDO::FETCH_ASSOC);

    if ($infos && $infos["etat"] === "ouverte" && (int) $infos["deja_inscrit"] === 0 && (int) $infos["nb_inscrits"] < (int) $infos["capacite"]) {
        $insert = $pdo->prepare("INSERT INTO inscription (id_compte, id_activite) VALUES (:id_compte, :id_activite)");
        $insert->execute([
            "id_compte" => $id_compte,
            "id_activite" => $id_activite
        ]);

        header("Location: ../../public/activite.php?id=" . $id_activite . "&inscrit=1", true, 302);
        exit();
    }

    header("Location: ../../public/activite.php?id=" . $id_activite . "&erreur=1", true, 302);
    exit();
}

header("Location: ../../public/activites.php", true, 302);
exit();