<?php
class Database {
    private $host = "localhost";
    private $dbname = "tp_iage";
    private $user = "root";
    private $password = "";
    public $connexion;

    public function __construct() {
        try {
            $this->connexion = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->password
            );
            // Mode exception pour les erreurs
            $this->connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Affichage d’un message d’erreur propre
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    // Méthode pour récupérer la connexion PDO
    public function getConnection() {
        return $this->connexion;
    }
}

// Exemple d’utilisation
// $db = new Database();
// $connexion = $db->getConnection();
?>
