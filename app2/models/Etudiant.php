<?php
class Etudiant {
    private $connexion;

    // Constructeur : on passe la connexion PDO
    public function __construct($connexion) {
        $this->connexion = $connexion;
    }

    // Ajouter un étudiant
    public function addEtudiant($nom, $prenom, $email, $filiere) {
        $sql = "INSERT INTO etudiant (nom, prenom, email, filiere) VALUES (:nom, :prenom, :email, :filiere)";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':filiere' => $filiere
            
        ]);
    }

    // Supprimer une assurance
    public function deleteEtudiant($id) {
        $sql = "DELETE FROM etudiant WHERE id = :id";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    // Mettre à jour une assurance
    public function updateEtudiant($id, $nom, $prenom, $email, $filiere) {
        $sql = "UPDATE etudiant 
                SET nom = :nom, prenom = :prenom, email = :email, filiere = :filiere
                WHERE id = :id";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':filiere' => $filiere,
            ':id'      => $id
        ]);
    }

    // Récupérer toutes les assurances
    public function getAllEtudiant() {
        $sql = "SELECT * FROM etudiant";
        $stmt = $this->connexion->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer une assurance par son id
    public function getEtudiantById($id) {
        $sql = "SELECT * FROM etudiant WHERE id = :id";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
