<?php
require_once(__DIR__ . "/../config/db.php");

function checkUsername($nameA)
{
    $pdo = getPDOConnection();
    $sql = "SELECT * FROM admin WHERE nom_utilisateur = :nameA";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nameA' => $nameA]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    return $user;
}
function checkCode($code, $nameA)
{
    $pdo = getPDOConnection();
    $sql = "SELECT code FROM admin WHERE code = :code AND nom_utilisateur = :nameA ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':code' => $code,
        ':nameA' => $nameA
    ]);
    $code = $stmt->fetch(PDO::FETCH_ASSOC);
    return $code;
}
function UpdateAdmin($password, $idAdmin, $actif)
{
    $pdo = getPDOConnection();
    $sql = "UPDATE admin SET mot_de_passe = :mot_de_passe,actif = :actif WHERE id_admin = :id_admin";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':mot_de_passe' => $password,   // mot de passe déjà hashé
        ':actif' => $actif,         // 1 ou 0
        ':id_admin' => $idAdmin     // ID de l’admin à mettre à jour
    ]);
}
