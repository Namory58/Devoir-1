<?php
require_once(__DIR__ . "/../config/db.php");

function verificationEtudiant($nom, $prenom, $email)
{
    $pdo = getPDOConnection();
    $sql = "SELECT * FROM etudiants WHERE nomE = :nom AND prenomE = :prenom AND emailE = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email
    ]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}

function checkUser($email)
{
    $pdo = getPDOConnection();
    $stmt = $pdo->prepare("
    SELECT id_formateur AS id, nom, prenom, email, mot_de_passe, 'formateurs' AS type_user, NULL AS first_login
    FROM formateurs
    WHERE email = ?
    UNION
    SELECT idE AS id, nomE AS nom, prenomE AS prenom, emailE AS email, mot_de_passe AS mot_de_passe, 'etudiant' AS type_user, first_login
    FROM etudiants
    WHERE emailE = ?
");
    $stmt->execute([$email, $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    return $user;
}
function updateEtudiant($id, $hashedPassword)
{
    $pdo = getPDOConnection();
    $stmt = $pdo->prepare("UPDATE etudiants SET mot_de_passe = ? WHERE idE = ?");
    $stmt->execute([$hashedPassword, $id]);
}
function updateEtudiantfirstlogin($id, $hashedPassword)
{
    $pdo = getPDOConnection();
    $stmt = $pdo->prepare("UPDATE etudiants SET mot_de_passe = ?, first_login = 1 WHERE idE = ?");
    $stmt->execute([$hashedPassword, $id]);
}
function informationUser($id)
{
    $pdo = getPDOConnection();
    $sql = "SELECT * FROM etudiants WHERE  idE = ? ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}


function getModule()
{
    $pdo = getPDOConnection();
    $sql = "SELECT * FROM module";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $allModule = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $allModule;
}

function ajouterFeedback($etudiants_idE, $idmodule, $support, $clarte, $qualite, $rythme, $commentaire)
{
    $pdo = getPDOConnection();
    $sql = "INSERT INTO feedback (etudiants_idE, idmodule, support, clarte, qualite, rythme, commentaire) 
            VALUES (:etudiants_idE, :idmodule, :support, :clarte, :qualite, :rythme, :commentaire)";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':etudiants_idE', $etudiants_idE);
    $stmt->bindParam(':idmodule', $idmodule);
    $stmt->bindParam(':support', $support,);
    $stmt->bindParam(':clarte', $clarte,);
    $stmt->bindParam(':qualite', $qualite,);
    $stmt->bindParam(':rythme', $rythme,);
    $stmt->bindParam(':commentaire', $commentaire);
    $stmt->execute();
}



/**
 * Récupère tous les modules
 */
function getModules()
{
    $pdo = getPDOConnection();
    $stmt = $pdo->query("SELECT * FROM module");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Récupère toutes les classes
 */
function getClasses()
{
    $pdo = getPDOConnection();
    $stmt = $pdo->query("SELECT * FROM classe");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Récupère tous les étudiants
 */
function getEtudiants()
{
    $pdo = getPDOConnection();
    $stmt = $pdo->query("SELECT * FROM etudiants");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


/**
 * Vérifie si un feedback existe pour un étudiant et un module donnés
 */
function verificationFeedback($etudiant_id, $module_id)
{
    $pdo = getPDOConnection();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM feedback WHERE etudiants_idE = :etudiant AND idmodule = :module");
    $stmt->execute([
        ':etudiant' => $etudiant_id,
        ':module' => $module_id
    ]);
    return (int) $stmt->fetchColumn();
}

/**
 * Récupère les feedbacks avec filtres
 */
function getFeedbacks($filters = [], $limit = 50, $offset = 0)
{
    $pdo = getPDOConnection();

    $sql = "SELECT f.*, 
                   e.nomE AS etudiant_nom, 
                   e.prenomE AS etudiant_prenom, 
                   c.nom_classe";

    // Vérifier le nom correct de la colonne module
    $sql .= ", m.nomM"; // Assurez-vous que votre table `module` a bien `nom_module`

    $sql .= " FROM feedback f
              INNER JOIN etudiants e ON f.etudiants_idE= e.idE
              INNER JOIN classe c ON e.id_classe= c.id_classe
              INNER JOIN module m ON f.idmodule = m.idmodule
              WHERE 1=1";

    $params = [];

    if (!empty($filters['module'])) {
        $sql .= " AND f.idmodule = :module";
        $params[':module'] = $filters['module'];
    }
    if (!empty($filters['classe'])) {
        $sql .= " AND e.id_classe= :classe";
        $params[':classe'] = $filters['classe'];
    }
    if (!empty($filters['etudiant'])) {
        $sql .= " AND e.idE = :etudiant";
        $params[':etudiant'] = $filters['etudiant'];
    }

    $sql .= " ORDER BY f.createAt DESC LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);

    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, PDO::PARAM_INT);
    }
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


/**
 * Calcule les statistiques : moyenne, nombre de feedbacks, nombre de commentaires
 */
function getFeedbackStats($filters = [])
{
    $pdo = getPDOConnection();
    $sql = "SELECT 
                COUNT(*) AS nb_feedbacks,
                AVG((support + clarte + qualite + rythme)/4) AS moyenne_note,
                SUM(CASE WHEN commentaire <> '' THEN 1 ELSE 0 END) AS nb_commentaires
            FROM feedback f
            INNER JOIN etudiants e ON f.idfeedback = e.idE
            WHERE 1=1";
    $params = [];

    if (!empty($filters['module'])) {
        $sql .= " AND f.idmodule = :module";
        $params[':module'] = $filters['module'];
    }
    if (!empty($filters['classe'])) {
        $sql .= " AND e.id_classe= :classe";
        $params[':classe'] = $filters['classe'];
    }
    if (!empty($filters['etudiant'])) {
        $sql .= " AND e.idE = :etudiant";
        $params[':etudiant'] = $filters['etudiant'];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}



///genreration password 

function password_generate()
{
    $sets = [
        'abcdefghijklmnopqrstuvwxyz',
        'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
        '0123456789',
        '!@#$%^&*()-_=+[]{};:,.?'
    ];
    $motDePasse = '';
    foreach ($sets as $set) {
        $motDePasse .= $set[random_int(0, strlen($set) - 1)];
    }
    $tous = implode('', $sets);
    for ($i = 4; $i < 12; $i++) {
        $motDePasse .= $tous[random_int(0, strlen($tous) - 1)];
    }
    return str_shuffle($motDePasse);
}
function updateEtudiantinfo($name, $lastname, $studentId)
{
    $pdo = getPDOConnection(); // Assurez-vous que cette fonction existe et renvoie un objet PDO
    $stmt = $pdo->prepare("UPDATE etudiants SET nomE = ?, prenomE = ? WHERE idE = ?");
    $stmt->execute([$name, $lastname, $studentId]);
}
