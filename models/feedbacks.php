<?php
require_once(__DIR__ . "/../config/db.php");
function getAllfeedbacks($id)
{
    $pdo = getPDOConnection();
    $stmt = $pdo->prepare("
    SELECT 
    f.idfeedback,
    f.support,
    f.clarte,
    f.qualite,
    f.rythme,
    f.commentaire,
    f.createdAt,
    m.nomM,
    c.id_classe,
    c.nom_classe,
    c.annee
FROM feedback f
JOIN module m ON f.idmodule = m.idmodule
JOIN classe c ON m.id_classe = c.id_classe
WHERE f.etudiants_idE = ?;
");
    $stmt->execute([$id]);
    $feedbacks_envoyes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $feedbacks_envoyes;
}

function getFeedbacksEnCours($id)
{
    $pdo = getPDOConnection();

    $stmt = $pdo->prepare("
        SELECT 
    m.idmodule,
    m.nomM,
    m.date_fin,
    f.statut AS statut_feedback
FROM module m
LEFT JOIN feedback f
    ON f.idmodule = m.idmodule
    AND f.etudiants_idE = ?
WHERE 
    m.date_fin < CURDATE()             -- module terminé
    AND (f.idfeedback IS NULL          -- aucun feedback → doit faire
         OR f.statut = 'en_cours')    -- feedback non terminé → doit finir
ORDER BY m.date_fin DESC;
    ");

    $stmt->execute([$id]);
    $feedbacks_en_cours = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $feedbacks_en_cours;
}
