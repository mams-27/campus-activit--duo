<?php
require_once("../bdd/connexion.php");
$pdo = connecterBase();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["nom"]) &&
        isset($_POST["prenom"]) &&
        isset($_POST["email"]) &&
        isset($_POST["mot_de_passe"]) &&
        isset($_POST["confirmation"])) {
        $nom = trim($_POST["nom"]);
        $prenom = trim($_POST["prenom"]);
        $email = trim($_POST["email"]);
        $mot_de_passe = $_POST["mot_de_passe"];
        $confirmation = $_POST["confirmation"];
        if ($nom != "" && $prenom != "" && $email != "" && $mot_de_passe != "" && $mot_de_passe === $confirmation) {
            $verif = $pdo->prepare("SELECT id_compte FROM compte WHERE email = :email");
            $verif->execute(["email" => $email]);
            if (!$verif->fetch()) {
                $sql = "INSERT INTO compte (nom, prenom, email, mot_de_passe) VALUES (:nom, :prenom, :email, :mot_de_passe)";
                $req = $pdo->prepare($sql);
                $req->execute([
                    "nom" => $nom,
                    "prenom" => $prenom,
                    "email" => $email,
                    "mot_de_passe" => password_hash($mot_de_passe, PASSWORD_DEFAULT)
                ]);
                header("Location: ../../public/connexion.php", true, 302);
                exit();
            }
        }
    }
}
header("Location: ../../public/inscription.php?erreur=1", true, 302);
exit();