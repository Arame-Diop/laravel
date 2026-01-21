<?php

class EtudiantController{

     private $model;
     
     function __construct($EtudiantModel){
          $this->model = $EtudiantModel;
     }

    function listEtudiants(){
       $etudiants = $this->model->getAllEtudiants();//model
       require_once './src/views/etudiants/list.php'; // view
    }

    function addEtudiant(){
         require_once './src/views/etudiants/create.php'; // view
    }

    function saveFormEtudiant($nom,$prenom,$email,$filiere){
        $this->model->addEtudiant($nom,$prenom,$email,$filiere); // model
         header('location:index.php');
    }

    function deleteEtudiant($id){
        $this->model->deleteEtudiant($id); //model
        header('location:index.php');
    }

    function editEtudiant($id){
        $assurance =   $this->model->getEtudiantById($id); //model
       require_once './src/views/etudiants/edit.php'; // view

    }

    function updateEtudiant($id,$nom,$prenom,$email,$filiere){
          $this->model->updateEtudiant($id,$nom, $prenom, $email, $filiere); //model
         header('location:index.php');
    }

}