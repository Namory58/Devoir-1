<?php
session_start();
require_once("../models/etudiants.php");
if (isset($_POST['email']) && isset($_POST['mot_de_passe'])) {
    $email = $_POST['email'];
    $password = $_POST['mot_de_passe'];
    $student = checkUser($email);


    if (!$student || !password_verify($password, $student['mot_de_passe'])) {
        $_SESSION['errors'] = "Email ou mot de passe incorrecte";
        header("Location: ../views/loginpage.php");
        exit;
    }

    if ($student) {
        if ($student['type_user'] === "etudiant") {
            if ($student['first_login'] === 0) {
                $_SESSION['student_id'] = $student['id'];
                $_SESSION['student_email'] = $student['email'];
                $_SESSION['student_nom'] = $student['nom'];
                $_SESSION['student_prenom'] = $student['prenom'];
                header('Location: ../views/change_password.php?student_id=' . $_SESSION['student_id']);
                exit;
            }
            if ($student['first_login'] === 1) {
                $_SESSION['student_id'] = $student['id'];
                $_SESSION['student_email'] = $student['email'];
                $_SESSION['student_nom'] = $student['nom'];
                $_SESSION['student_prenom'] = $student['prenom'];
                header("Location: ../views/dashboardetudiant.php");
                exit;
            }
        } else {
            $_SESSION['fondateur_id'] = $student['id'];
            $_SESSION['fondateur_email'] = $student['email'];
            $_SESSION['fondateur_nom'] = $student['nom'];
            $_SESSION['fondateur_prenom'] = $student['prenom'];
            header('Location: ../views/dashboardfondateur.php?fondateur_id=' . $_SESSION['fondateur_id']);
            exit;
        }
    } else {
        $_SESSION['errors'] = "Email ou mot de passe incorrecte";
        header("Location: ../views/loginpage.php");
        exit;
    }
}
