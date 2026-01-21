<?php

class EtudiantModel{

    private $database;

    function __construct($database){
        $this->database = $database;
    }

    function addEtudiant($nom, $prenom, $email, $filiere){
        global  $entityManager;
        $etudiant = new Etudiant($nom, $prenom, $email, $filiere);
        $entityManager->persist($etudiant);  //insert
        $entityManager->flush(); //persister*/

    }

    function getEtudiantById($id){
        global  $entityManager;
       return  $entityManager->find("Etudiant",$id);
    
    }

    function deleteEtudiant($id){
        global  $entityManager;
       $etudiant = $this->getEtudiantById($id);
        $entityManager->remove($etudiant);
        $entityManager->flush(); //persister
    }

    function updateEtudiant($id,$nom, $prenom, $email, $filiere){
          global  $entityManager;
          $etudiant = $this->getEtudiantById($id);
          $etudiant->setNom($nom);
          $etudiant->setPrenom($prenom);
          $etudiant->setEmail($email);
          $etudiant->setFiliere($filiere);
          $entityManager->flush();
    }

    function getAllEtudiants(){
        global  $entityManager;
        return $entityManager->getRepository(Etudiant::class)->findAll();
    }



}