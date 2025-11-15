<?php
session_start();
require_once("../models/admin.php");

// --- Étape 1 : Vérification du nom d'utilisateur ---
if (isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $admintrouver = checkUsername($username);

    if ($admintrouver === false) {
        $_SESSION['errors'] = "Nom incorrect.";
        $_SESSION['step'] = 1; // on reste à l’étape 1
    } else if ($admintrouver['actif'] === 1) {
        $_SESSION['step'] = 4;
        $_SESSION['username'] = $username;
        $_SESSION['id'] = $admintrouver['id_admin'];
        $_SESSION['actif'] = $admintrouver['actif'];
    } else {
        $_SESSION['step'] = 2; // on passe à l’étape 2
        $_SESSION['username'] = $username;
        $_SESSION['id'] = $admintrouver['id_admin'];
    }
    header("Location: ../views/formadmin.php");
    exit;
}


// --- Étape 2 : Vérification du code ---
if (isset($_POST['code'])) {
    $code = trim($_POST['code']);
    $codeAdmin = checkCode($code, $_SESSION['username']);

    if ($codeAdmin === false) {
        $_SESSION['errors'] = "Code incorrect.";
        $_SESSION['step'] = 2; // on reste à l’étape 2
    } else {
        $_SESSION['step'] = 3;
        $_SESSION['code'] = $code;
    }
    header("Location: ../views/formadmin.php");
    exit;
}

// --- Étape 3 : Vérification et hash du mot de passe ---
if (isset($_POST['password']) && isset($_SESSION['id'])) {
    $password = trim($_POST['password']);
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z]).{12,32}$/u';
    $match = preg_match('/^(?=.*[a-z])(?=.*[A-Z]).{12,32}$/u', $password);
    if ($match != 1) {
        $_SESSION['errors'] = "Le mot de passe doit contenir au moins 12 caractères, avec une lettre majuscule et une lettre minuscule.";
        $_SESSION['step'] = 3;
        header("Location: ../views/formadmin.php");
        exit;
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $updateA = UpdateAdmin($hash, $_SESSION['id'], 1);
    unset($_SESSION['step'], $_SESSION['id']);
    header("Location: ../views/dashboard.php");
    exit;
}
// --- Étape 4 : Connexion d’un compte déjà actif ---
if (isset($_POST['passwordC']) && isset($_SESSION['actif']) && $_SESSION['actif'] == 1) {
    $passwordC = trim($_POST['passwordC']);
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z]).{12,32}$/u';

    if (!preg_match($pattern, $passwordC)) {
        $_SESSION['errors'] = "Le mot de passe doit contenir au moins 12 caractères, avec une lettre majuscule et une lettre minuscule.";
        $_SESSION['step'] = 4;
        header("Location: ../views/formadmin.php");
        exit;
    }

    $admin = checkUsername($_SESSION['username']);

    if ($admin && password_verify($passwordC, $admin['mot_de_passe'])) {
        unset($_SESSION['errors'], $_SESSION['step']);
        header("Location: ../views/dashboard.php");
        exit;
    } else {
        $_SESSION['errors'] = "Mot de passe incorrect.";
        $_SESSION['step'] = 4;
        header("Location: ../views/formadmin.php");
        exit;
    }
}
