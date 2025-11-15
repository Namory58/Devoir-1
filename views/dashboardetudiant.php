<?php
session_start();

// Vérification que l'étudiant est connecté
if (!isset($_SESSION['student_id']) || !isset($_SESSION['student_email'])) {
    header("Location: loginpage.php");
    exit;
}

require_once("../models/feedbacks.php");
require_once("../models/etudiants.php");

// Récupérer tous les feedbacks pour l'étudiant connecté
$feedbacks = getAllfeedbacks($_SESSION['student_id']);
$feedbacksEnCours = getFeedbacksEnCours($_SESSION['student_id']);
$infoUser = informationUser($_SESSION['student_id']);
$nom = $infoUser['nomE'] ?? '';
$prenom = $infoUser['prenomE'] ?? '';
$email = $infoUser['email'] ?? '';

// Messages de succès ou erreur
$successMsg = $_SESSION['success'] ?? null;
$errorMsg = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Étudiant</title>
    <link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f0f4f8;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .card h2, .card h4 {
            color: #333;
        }

        .card p {
            color: #555;
        }

        .card a {
            text-decoration: none;
        }

        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .align-items-center {
            align-items: center;
        }

        .table {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .table th {
            background-color: #007bff;
            color: #fff;
        }

        .table-striped>tbody>tr:nth-of-type(odd) {
            background-color: #f7f9fc;
        }

        .table-hover>tbody>tr:hover {
            background-color: #e2f0ff;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            border-radius: 6px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-radius: 6px;
            padding: 10px 15px;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-radius: 6px;
            padding: 10px 15px;
        }

        .profile-icon i {
            color: #007bff;
        }

        .profile-icon i:hover {
            color: #0056b3;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="container">

        <!-- En-tête tableau de bord -->
        <div class="card p-3 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-0">Tableau de bord - Étudiant</h2>
                <p class="mb-0">Bienvenue, <strong><?= htmlspecialchars($_SESSION['student_email']) ?></strong></p>
            </div>

            <!-- Icône de profil cliquable -->
            <div class="profile-icon">
                <a href="profil.php" title="Voir mon profil">
                    <i class="fa-solid fa-user fa-2x"></i>
                </a>
            </div>
        </div>

        <!-- Messages -->
        <?php if ($successMsg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
        <?php endif; ?>
        <?php if ($errorMsg): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
        <?php endif; ?>

        <!-- Feedbacks en cours -->
        <div class="card">
            <h4>Feedbacks en cours</h4>
            <table class="table table-striped table-hover table-condensed">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Module</th>
                        <th>Date de fin</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($feedbacksEnCours)): ?>
                        <tr>
                            <td colspan="5" class="text-center">Aucun module en cours de feedback.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($feedbacksEnCours as $f): ?>
                            <tr>
                                <td><?= htmlspecialchars($f['idmodule']) ?></td>
                                <td><?= htmlspecialchars($f['nomM']) ?></td>
                                <td><?= htmlspecialchars($f['date_fin']) ?></td>
                                <td><?= htmlspecialchars($f['statut_feedback'] ?? 'en attante ') ?></td>
                                <td>
                                    <a href="../views/form.php?idmodule=<?= urlencode($f['idmodule']) ?>&nomM=<?= urlencode($f['nomM']) ?>"
                                        class="btn btn-primary btn-sm">Donner feedback</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Liste complète des feedbacks -->
        <div class="card">
            <h4>Tous les feedbacks</h4>
            <table class="table table-striped table-hover table-condensed">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Module</th>
                        <th>Support</th>
                        <th>Clarté</th>
                        <th>Qualité</th>
                        <th>Rythme</th>
                        <th>Commentaire</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($feedbacks)): ?>
                        <tr>
                            <td colspan="8" class="text-center">Aucun feedback trouvé.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($feedbacks as $f): ?>
                            <tr>
                                <td><?= htmlspecialchars($f['idfeedback']) ?></td>
                                <td><?= htmlspecialchars($f['nomM']) ?></td>
                                <td><?= htmlspecialchars($f['support'] ?? '') ?></td>
                                <td><?= htmlspecialchars($f['clarte'] ?? '') ?></td>
                                <td><?= htmlspecialchars($f['qualite'] ?? '') ?></td>
                                <td><?= htmlspecialchars($f['rythme'] ?? '') ?></td>
                                <td><?= nl2br(htmlspecialchars(mb_strimwidth($f['commentaire'] ?? '', 0, 50, '...'))) ?></td>
                                <td><?= htmlspecialchars($f['createdAt'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>
