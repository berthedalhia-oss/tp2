<?php
include '../backend/connexion.php';

    // empty != isset
    $id = $_POST['id'];
    $sql = "DELETE FROM personne WHERE id = $id";
    $res= $conn->query($sql); 

    // Redirige vers index.php
    header("Location: ../frontend/index.php");

?>
 