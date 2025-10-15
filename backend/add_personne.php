<?php
include '../backend/connexion.php';

    $nom = $_POST['nom'];
    $age = $_POST['age'];

    // Prépare et exécute la requête
    $sql= $conn->query("INSERT INTO personne(nom,age) VALUES ('$nom', '$age')");

    // Redirection après insertion
    header("Location: ../frontend/index.php");

?>
