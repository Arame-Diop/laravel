<?php

      require_once './src/views/header.php';
      require_once './src/models/Etudiant.php';
      require_once './src/controllers/EtudiantController.php';
      require_once './src/models/EtudiantModel.php';
      require_once 'bootstrap.php';
   
       $model = new EtudiantModel($entityManager);
      $controller = new EtudiantController($model);

      if(isset($_GET['action']) && !empty($_GET['action'])){

        if($_GET['action']=="addEtudiant"){
            $controller->addEtudiant(); //controller
        }
        if($_GET['action']=="saveEtudiant"){ 

        //   $id = $_POST['id'];
          $nom = $_POST['nom'];
          $prenom = $_POST['prenom'];
          $email = $_POST['email'];
          $filiere = $_POST['filiere'];
          $controller->saveFormEtudiant($nom,$prenom,$email,$filiere);//controller
        }

       if($_GET['action']=="updateEtudiant"){ 
         extract($_POST);
         $controller->updateEtudiant($id,$nom,$prenom,$email,$filiere);//controller
       }

         if(isset($_GET['id']) && !empty($_GET['id'])){
            if($_GET['action']=="deleteEtudiant"){
                $id= $_GET['id'];
                $controller->deleteEtudiant($id); // controller
            }

             if($_GET['action']=="editEtudiant"){
                $id= $_GET['id'];
                $controller->editEtudiant($id); //controller
             }
         }
        
      }else{
       $controller->listEtudiants(); //controller
      }

     

  


?>