<?php
$titrePage = "Inscription";
require("../src/inclusions/entete.php");
?>
    <h1>Créer un compte</h1>
<?php if (isset($_GET["erreur"])) : ?>
    <p style="color: red;">Erreur : vérifie tes champs (email déjà pris ou mots de passe différents).</p>
<?php endif; ?>
    <form action="../src/traitement/traitement_inscription.php" method="post">
        <label for="nom">Nom :</label>
        <input id="nom" type="text" name="nom" required>
        <label for="prenom">Prénom :</label>
        <input id="prenom" type="text" name="prenom" required>
        <label for="email">Email :</label>
        <input id="email" type="email" name="email" required>
        <label for="mot_de_passe">Mot de passe :</label>
        <input id="mot_de_passe" type="password" name="mot_de_passe" required>
        <label for="confirmation">Confirmation :</label>
        <input id="confirmation" type="password" name="confirmation" required>
        <button type="submit">Créer un compte</button>
    </form>
    <a href="connexion.php">Se connecter</a>
<?php require("../src/inclusions/pied.php"); ?>