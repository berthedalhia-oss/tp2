<?php
include 'connexion.php';

    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $age = $_POST['age'];

    // $stmt = $conn->prepare("UPDATE personne SET nom=?, age=? WHERE id=?");
    // $stmt->bind_param("sii", $nom, $age, $id);
    // $stmt->execute();

    // Requête UPDATE avec query()
    $sql = "UPDATE personne SET nom='$nom', age='$age' WHERE id=$id";
    $conn->query($sql);

    // Redirection après mise à jour
    header("Location: ../frontend/index.php");

?>
