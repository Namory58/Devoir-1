<?php
session_start();
require_once("../models/etudiants.php");

// Vérification si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST["name"] ?? '');
    $lastname = trim($_POST["lastname"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $rythme = $_POST['rythme'] ?? '';
    $support = $_POST['support'] ?? '';
    $clarte = $_POST['clarte'] ?? '';
    $qualite = $_POST['qualite'] ?? '';
    $module = $_SESSION['idmodule'] ?? '';
    $commentaire = $_POST['commentaire'] ?? '';

    // Vérification si l'étudiant existe
    $etudiantsExiste = verificationEtudiant($name, $lastname, $email);
    //var_dump($etudiantsExiste);
    //var_dump($module);

    if ($etudiantsExiste > 0) {
        $feedbackVerification = verificationFeedback($etudiantsExiste["idE"], $module);
        if ($feedbackVerification === 1) {
            $_SESSION['errors'] = "Vous avez déjà voté pour ce module.";
        } else {
            // Ajouter le feedback
            $createfeedback = ajouterFeedback(
                $etudiantsExiste["idE"],
                $module,
                $support,
                $clarte,
                $qualite,
                $rythme,
                $commentaire
            );
            $_SESSION['success'] = "Données enregistrées avec succès.";
        }
    } else {
        $_SESSION['errors'] = "Email ou mot de passe incorrect.";
    }
    // Redirection après traitement pour éviter la ré-soumission du formulaire
    header("Location: ../views/form.php");
    exit;
}
