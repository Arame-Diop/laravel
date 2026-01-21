<?php

$serveur = "localhost";
$user = "root";      
$pwd = "";          
$dbname = "tp_iage";

try {
    $connexion = new PDO("mysql:host=$serveur;dbname=$dbname;charset=utf8", $user, $pwd);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connexion réussie !";
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>
