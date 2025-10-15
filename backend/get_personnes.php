<?php 
include 'connexion.php';

$sql = "SELECT id, nom, age FROM personne";
$results = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

?>