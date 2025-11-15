<?php
session_start();

require_once("../models/etudiants.php");

// Récupération des listes pour les filtres
$modules = getModules();
$classes = getClasses();
$etudiants = getEtudiants();

// Récupération des filtres depuis GET
$filters = [];
if (!empty($_GET['module'])) $filters['module'] = (int)$_GET['module'];
if (!empty($_GET['classe'])) $filters['classe'] = (int)$_GET['classe'];
if (!empty($_GET['etudiant'])) $filters['etudiant'] = (int)$_GET['etudiant'];

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 50;
$offset = ($page - 1) * $limit;

// Récupération des feedbacks filtrés
$feedbacks = getFeedbacks($filters, $limit, $offset);
$stats = getFeedbackStats($filters);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
    <style>
        body { background: #f5f7fa; padding-top: 20px; }
        .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 1px 6px rgba(0,0,0,0.06); margin-bottom:20px;}
        .stats .stat { display:inline-block; width:30%; background:#fafafa; padding:10px; margin-right:1%; border-radius:6px; text-align:center;}
        .comments { max-height:250px; overflow:auto; }
    </style>
</head>
<body>
<div class="container">

    <div class="card">
        <h2>Tableau de bord - Admin</h2>
        <p>Bienvenue, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>

        <!-- Filtres -->
        <form method="get" class="form-inline">
            <div class="form-group">
                <label>Module</label>
                <select name="module" class="form-control">
                    <option value="">-- Tous --</option>
                    <?php foreach($modules as $m): ?>
                        <option value="<?= $m['idmodule'] ?>" <?= (isset($filters['module']) && $filters['module']==$m['idmodule'])?'selected':'' ?>>
                            <?= htmlspecialchars($m['nomM']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-left:10px;">
                <label>Classe</label>
                <select name="classe" class="form-control">
                    <option value="">-- Toutes --</option>
                    <?php foreach($classes as $c): ?>
                        <option value="<?= $c['id_classe'] ?>" <?= (isset($filters['classe']) && $filters['classe']==$c['id_classe'])?'selected':'' ?>>
                            <?= htmlspecialchars($c['nom_classe']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="margin-left:10px;">
                <label>Étudiant</label>
                <select name="etudiant" class="form-control">
                    <option value="">-- Tous --</option>
                    <?php foreach($etudiants as $e): ?>
                        <option value="<?= $e['idE'] ?>" <?= (isset($filters['etudiant']) && $filters['etudiant']==$e['idE'])?'selected':'' ?>>
                            <?= htmlspecialchars($e['nomE'] . ' ' . $e['prenomE']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary" type="submit" style="margin-left:10px;">Filtrer</button>
            <a href="dashboard.php" class="btn btn-default" style="margin-left:5px;">Réinitialiser</a>
        </form>
    </div>

    <!-- Statistiques -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <h4>Statistiques synthétiques</h4>
                <div class="stats">
                    <div class="stat">
                        <h3><?= $stats['nb_feedbacks'] ?? 0 ?></h3>
                        <div>Feedbacks</div>
                    </div>
                    <div class="stat">
                        <h3><?= is_null($stats['moyenne_note'])?'—':number_format($stats['moyenne_note'],2) ?></h3>
                        <div>Moyenne des notes</div>
                    </div>
                    <div class="stat">
                        <h3><?= $stats['nb_commentaires'] ?? 0 ?></h3>
                        <div>Commentaires</div>
                    </div>
                </div>
                <canvas id="chartNotes" height="120"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <h4>Commentaires récents</h4>
                <div class="comments">
                    <?php foreach($feedbacks as $f): ?>
                        <?php if(!empty(trim($f['commentaire']))): ?>
                            <div style="margin-bottom:10px;">
                                <strong><?= htmlspecialchars($f['etudiant_nom']) ?> <?= htmlspecialchars($f['etudiant_prenom']) ?></strong>
                                <small class="text-muted"> - <?= htmlspecialchars($f['nomM']) ?> - <?= htmlspecialchars($f['createAt']) ?></small>
                                <div><?= nl2br(htmlspecialchars($f['commentaire'])) ?></div>
                            </div>
                            <hr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if(empty($feedbacks)) echo "<p>Aucun feedback.</p>"; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste complète des feedbacks -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <h4>Tous les feedbacks</h4>
                <table class="table table-striped table-condensed">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Étudiant</th>
                            <th>Classe</th>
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
                        <?php if(empty($feedbacks)): ?>
                            <tr><td colspan="10">Aucun feedback trouvé.</td></tr>
                        <?php else: ?>
                            <?php foreach($feedbacks as $f): ?>
                                <tr>
                                    <td><?= htmlspecialchars($f['idfeedback']) ?></td>
                                    <td><?= htmlspecialchars($f['etudiant_nom']) ?> <?= htmlspecialchars($f['etudiant_prenom']) ?></td>
                                    <td><?= htmlspecialchars($f['nom_classe']) ?></td>
                                    <td><?= htmlspecialchars($f['nomM']) ?></td>
                                    <td><?= htmlspecialchars($f['support']) ?></td>
                                    <td><?= htmlspecialchars($f['clarte']) ?></td>
                                    <td><?= htmlspecialchars($f['qualite']) ?></td>
                                    <td><?= htmlspecialchars($f['rythme']) ?></td>
                                    <td><?= nl2br(htmlspecialchars(mb_strimwidth($f['commentaire'] ?? '', 0, 50, '...'))) ?></td>
                                    <td><?= htmlspecialchars($f['createAt']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <!-- Pagination simple -->
                <div class="text-center">
                    <?php if($page>1): ?>
                        <a href="?<?= http_build_query(array_merge($filters,['page'=>$page-1])) ?>" class="btn btn-default">Précédent</a>
                    <?php endif; ?>
                    <?php if(count($feedbacks)==$limit): ?>
                        <a href="?<?= http_build_query(array_merge($filters,['page'=>$page+1])) ?>" class="btn btn-default">Suivant</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
