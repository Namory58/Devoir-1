<?php
session_start();
require_once("../models/etudiants.php");
if (
    isset($_POST['name']) && isset($_POST['lastname'])
    && !empty(trim($_POST['name'])) && !empty(trim($_POST['lastname']))
) {
    $name = trim($_POST['name']);
    $lastname = trim($_POST['lastname']);
    $studentId = $_SESSION['student_id'];
    updateEtudiantinfo($name , $lastname ,$studentId);
     $errorMessage = $_SESSION['success'] = "Mise à jour validée.";
    header("Location: ../views/profil.php");
    exit;

} else {
    $errorMessage = $_SESSION['errors'] = "Veuillez remplir les deux champs.";
    header("Location: ../views/profil.php");
    exit;
}
