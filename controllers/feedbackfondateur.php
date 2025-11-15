<?php
session_start();
require_once("../models/fondateur.php");

// Vérification si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des données
    $name = trim($_POST["name"] ?? '');
    $lastname = trim($_POST["lastname"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $niveau = $_POST['niveau'] ?? '';
    $qualite = $_POST['qualite'] ?? '';
    $engagement = $_POST['engagement'] ?? '';
    $ponctualite = $_POST['ponctualite'] ?? '';
    $module = trim($_SESSION['idmodule']) ?? '';
    $commentaire = $_POST['commentaire'] ?? '';
    $idfondateur = $_SESSION['fondateur_id'] ?? '';


    // verifier si le fondateur a deja faire un feedbak pour ce module 

    $verifiacation = checkfondateurFeedbak($idfondateur, $module);
    var_dump($verifiacation);

    if ($verifiacation === 1) {
        $_SESSION['errors'] = "Vous avez déjà voté pour ce module.";
    } else {
        // Ajout feedback (variables maintenant correctes)
        $createfeedback = ajouterFeedbackFondateur(
            $idfondateur,
            $module,
            $engagement,
            $ponctualite,
            $qualite,
            $niveau,
            $commentaire
        );
        terminerModule($module);
        $_SESSION['success'] = "Données enregistrées avec succès.";
    }

    header("Location: ../views/formfondateur.php");
    exit;
}
