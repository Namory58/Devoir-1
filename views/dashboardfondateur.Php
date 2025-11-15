<?php
session_start();

// Vérification que le fondateur est connecté
if (!isset($_SESSION['fondateur_id']) || !isset($_SESSION['fondateur_email'])) {
    header("Location: loginpage.php");
    exit;
}

require_once("../models/fondateur.php");

// Récupérer tous les modules et feedbacks pour le fondateur
$Modulefondeur = getmoduleFondateur($_SESSION['fondateur_id']);
$feedbacksdondateur = getClassesTerminees($_SESSION['fondateur_id']);

// Messages de succès ou erreur
$successMsg = $_SESSION['success'] ?? null;
$errorMsg = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Fondateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../views/dashboard.css">
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="header-dashboard">
        <div>
            <h2>Tableau de bord - Fondateur</h2>
            <p class="mb-0">Bienvenue, <strong><?= htmlspecialchars($_SESSION['fondateur_email']) ?></strong></p>
        </div>
        <div>
            <a href="../controllers/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </div>
    </div>

    <!-- Messages -->
    <?php if ($successMsg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
    <?php endif; ?>
    <?php if ($errorMsg): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
    <?php endif; ?>

    <!-- Modules -->
    <div class="card">
        <h4 class="mb-3">Modules</h4>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($Modulefondeur)): ?>
                <tr>
                    <td colspan="2" class="text-center">Aucun module trouvé.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($Modulefondeur as $f): ?>
                    <tr>
                        <td><?= htmlspecialchars($f['module_id']) ?></td>
                        <td><?= htmlspecialchars($f['nomM']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Feedbacks -->
    <div class="card">
        <h4 class="mb-3">Feedbacks en cours</h4>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Module</th>
                    <th>Classe</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($feedbacksdondateur)): ?>
                <tr>
                    <td colspan="5" class="text-center">Aucun module en cours de feedback.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($feedbacksdondateur as $f): ?>
                    <tr>
                        <td><?= htmlspecialchars($f['idmodule']) ?></td>
                        <td><?= htmlspecialchars($f['module']) ?></td>
                        <td><?= htmlspecialchars($f['classe']) ?></td>
                        <td>
                            <?php if(($f['statut'] ?? '') === 'terminé'): ?>
                                <span class="badge badge-terminé">Terminé</span>
                            <?php else: ?>
                                <span class="badge badge-en-cours"><?= htmlspecialchars($f['statut'] ?? 'En cours') ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="../views/formfondateur.php?idmodule=<?= urlencode($f['idmodule']) ?>&module=<?= urlencode($f['module']) ?>&id_classe=<?= urlencode($f['id_classe']) ?>"
                               class="btn-feedback btn-sm">
                                Donner feedback
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
