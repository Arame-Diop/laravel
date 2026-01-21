<?php

function addEtudiant($nom, $prenom, $email,$filiere){
    global $connexion;

    $sql = "INSERT INTO etudiant (nom, prenom, email, filiere) VALUES (:nom, :prenom, :email, :filiere)";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':filiere' => $filiere,
    ]);
}

function deleteEtudiant($id){
    global $connexion;

    $sql = "DELETE FROM etudiant WHERE id = :id";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([':id' => $id]);
}

function updateEtudiant($id, $nom, $prenom, $email, $filiere){
    global $connexion;

    $sql = "UPDATE etudiant 
            SET nom = :nom, prenom = :prenom, email = :email, filiere = :filiere
            WHERE id = :id";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':filiere' => $filiere,
        ':id'      => $id
    ]);
}

function getAllEtudiant(){
    global $connexion;

    $sql = "SELECT * FROM etudiant";
    $stmt = $connexion->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC); // renvoie un tableau associatif
}

function getEtudiantById($id){
    global $connexion;

    $sql = "SELECT * FROM etudiant WHERE id = :id";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC); // renvoie une seule ligne
}

?>
