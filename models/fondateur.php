<?php

require_once(__DIR__ . "/../config/db.php");

function getmoduleFondateur($id)
{
    $pdo = getPDOConnection();
    $sql = "SELECT m.idmodule AS module_id, m.nomM, m.statut
        FROM module m
        WHERE m.id_formateur = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $module = $stmt->fetchAll();
    return $module;
}
function getClassesTerminees($id_formateur)
{
    $pdo = getPDOConnection();

    $sql = "SELECT 
                m.nomM AS module,
                c.nom_classe AS classe,
                c.annee,
                m.idmodule,
                m.id_classe,
                m.statut
            FROM module m
            JOIN classe c 
                ON m.id_classe = c.id_classe
            WHERE m.statut = 'cloture' 
              AND m.id_formateur = :id_formateur
            ORDER BY m.id_classe ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_formateur' => $id_formateur]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function ajouterFeedbackFondateur($id_formateur, $idmodule, $qualite, $niveau, $ponctualite, $engagement)
{
    $pdo = getPDOConnection();
    $sql = "INSERT INTO feedback_fondateur 
            (qualite, niveau, ponctualite, engagement, id_formateur, idmodule)
            VALUES
            (:qualite, :niveau, :ponctualite, :engagement, :id_formateur, :idmodule)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':qualite' => $qualite,
        ':niveau' => $niveau,
        ':ponctualite' => $ponctualite,
        ':engagement' => $engagement,
        ':id_formateur' => $id_formateur,
        ':idmodule' => $idmodule
    ]);
}
function checkfondateurFeedbak($id_formateur, $module_id)
{
    $pdo = getPDOConnection();

    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM feedback_fondateur
        WHERE id_formateur = :id_formateur
          AND idmodule = :idmodule
    ");

    $stmt->execute([
        ':id_formateur' => $id_formateur,
        ':idmodule' => $module_id
    ]);

   return (int) $stmt->fetchColumn();
}
function getFeedbackFondateur($id_formateur)
{
    $pdo = getPDOConnection();

    $stmt = $pdo->prepare("
        SELECT * 
        FROM feedback_fondateur
        WHERE id_formateur = :id_formateur
    ");

    $stmt->execute([
        ':id_formateur' => $id_formateur
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function terminerModule($idmodule)
{
    $pdo = getPDOConnection();

    $stmt = $pdo->prepare("
        UPDATE module 
        SET statut = 'terminer' 
        WHERE idmodule = :idmodule
    ");

    return $stmt->execute([
        ':idmodule' => $idmodule
    ]);
}

