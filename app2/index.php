<?php

require_once './views/header.php';
require_once './database.php';
require_once './models/Etudiant.php';

// Création de la connexion PDO
$db = new Database();
$connexion = $db->getConnection();

// Instanciation du modèle
$model = new Etudiant($connexion);

$action = $_GET['action'] ?? '';
$id     = isset($_GET['id']) ? intval($_GET['id']) : 0;

switch($action){

    //  Liste des étudiants
    case "listEtudiant":
        $etudiants = $model->getAllEtudiant();
        include './views/etudiants/list.php';
        break;

    //  Formulaire d’ajout
    case "addEtudiant":
        include './views/etudiants/create.php';
        break;

    //  Sauvegarde ajout
    case "saveEtudiant":
        if(isset($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['filiere'])){
            $model->addEtudiant($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['filiere']);
            header("Location: index.php?action=listEtudiant");
            exit;
        }
        break;

    //  Suppression
    case "deleteEtudiant":
        if($id > 0){
            $model->deleteEtudiant($id);
            header("Location: index.php?action=listEtudiant");
            exit;
        }
        break;

    //  Formulaire édition
    case "editEtudiant":
        if($id > 0){
            $etudiant = $model->getEtudiantById($id);
            include './views/etudiants/edit.php';
        }
        break;

    // Mise à jour
    case "updateEtudiant":
        if(isset($_POST['id'], $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['filiere'])){
            $model->updateEtudiant($_POST['id'], $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['filiere']);
            header("Location: index.php?action=listEtudiant");
            exit;
        }
        break;

    // Par défaut affiche la liste
    default:
        $etudiants = $model->getAllEtudiant();
        include './views/etudiants/list.php';
        break;
}
?>
