<?php
require_once("../models/etudiants.php");
session_start();
if (isset($_POST['mot_de_passe']) && isset($_SESSION['student_id'])) {
    $password = trim($_POST['mot_de_passe']);
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z]).{12,32}$/u';
    $matchpassword = preg_match('/^(?=.*[a-z])(?=.*[A-Z]).{12,32}$/u', $password);
    if ($matchpassword != 1) {
        $_SESSION['errors'] = "Le mot de passe ne respecter pes les règles .";
        header("Location: ../views/change_password.php");
        exit;
    }
    //ecrire dans le fichier txt a cette adresse mail remplace le mot de passe .
    updatePasswordInFile($_SESSION['student_email'], $password);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $updatefirst_login = updateEtudiantfirstlogin($_SESSION['student_id'],$hash,);
    header("Location: ../views/dashboardetudiant.php");
    exit;
}
function updatePasswordInFile($email, $new_password)
{
    $file_path = __DIR__ . "/../comptes_etudiants.txt";

    // Lire toutes les lignes du fichier
    $lines = file($file_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    // Parcourir les lignes et mettre à jour celle correspondant à l'email
    foreach ($lines as &$line) {
        $parts = explode(',', $line);
        $parts[0] = trim($parts[0]);

        if ($parts[0] === $email) {
            $line = $email . ", " . $new_password; // remplacer le mot de passe
            $found = true;
            break;
        }
    }
    unset($line);
    // Réécrire tout le fichier avec les changements
    file_put_contents($file_path, implode(PHP_EOL, $lines) . PHP_EOL);
}

