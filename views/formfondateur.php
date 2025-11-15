<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulaire des matières</title>

  <!-- Latest compiled and minified CSS -->
  <link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
  <link rel="stylesheet" href="../views/form.css">

</head>
<?php
session_start();
$selectedModule = $_GET['idmodule'] ?? '';
$_SESSION['id_module'] = $_GET['idmodule'] ?? '';
$moduleName = $_GET['module'] ?? '';
$classe = $_GET['id_classe'] ?? '';


/*$_SESSION['fondateur_id'] = $student['id'];
            $_SESSION['fondateur_email'] = $student['email'];
            $_SESSION['fondateur_nom'] = $student['nom'];
            $_SESSION['fondateur_prenom'] = $student['prenom'];*/

$errorMessage = $_SESSION['errors'] ?? '';
$succesMessage = $_SESSION['success'] ?? '';

unset($_SESSION['success'],$_SESSION['errors'] );
?>

<body>
  <div class="container">
    <h1>Formulaire des notes</h1>

    <?php if (!empty($errorMessage)): ?>
      <div class="alert alert-danger">
        <?= htmlspecialchars($errorMessage) ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($succesMessage)): ?>
      <div class="alert alert-success">
        <?= htmlspecialchars($succesMessage) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="../controllers/feedbackfondateur.php">
      <div class="row">
        <div class="form-group col-md-6">
          <label for="name">Nom</label>
          <input type="text" class="form-control" name="name" id="name"
            value="<?php echo htmlspecialchars($_SESSION['fondateur_prenom']); ?>"
            readonly>
        </div>
        <div class="form-group col-md-6">
          <label for="lastname">Prénom</label>
          <input type="text" class="form-control" id="lastname" name="lastname"
            value="<?php echo htmlspecialchars( $_SESSION['fondateur_nom']); ?>"
            readonly>
        </div>

        <div class="form-group col-md-6">
          <label for="email">Email</label>
          <input type="email" class="form-control" id="email" name="email"
            value="<?php echo htmlspecialchars($_SESSION['fondateur_email']); ?>"
            readonly>
        </div>
      </div>

      <div class="form-group">
        <label for="listSelected">Module</label>
        <select class="form-control" id="listSelected" name="module">
          <option value="<?= htmlspecialchars($selectedModule) ?>" selected>
            <?= htmlspecialchars($moduleName) ?>
          </option>
        </select>
      </div>

      <div class="form-group">
        <div class="question">Qualité</div>
        <div class="rating" data-question="qualite">
          <input type="radio" id="qualite5" name="qualite" value="5" required><label for="qualite5">★</label>
          <input type="radio" id="qualite4" name="qualite" value="4" required><label for="qualite4">★</label>
          <input type="radio" id="qualite3" name="qualite" value="3" required><label for="qualite3">★</label>
          <input type="radio" id="qualite2" name="qualite" value="2" required><label for="qualite2">★</label>
          <input type="radio" id="qualite1" name="qualite" value="1" required><label for="qualite1">★</label>
        </div>
      </div>
      
      <div class="form-group">
        <div class="question">Niveau de participation</div>
        <div class="rating" data-question="niveau">
          <input type="radio" id="niveau5" name="niveau" value="5" required><label for="niveau5">★</label>
          <input type="radio" id="niveau4" name="niveau" value="4" required><label for="niveau4">★</label>
          <input type="radio" id="niveau3" name="niveau" value="3" required><label for="niveau3">★</label>
          <input type="radio" id="niveau2" name="niveau" value="2" required><label for="niveau2">★</label>
          <input type="radio" id="niveau1" name="niveau" value="1" required><label for="clarte1">★</label>
        </div>
      </div>
      <div class="form-group">
        <div class="question">Ponctualité</div>
        <div class="rating" data-question="ponctualite">
          <input type="radio" id="ponctualite5" name="ponctualite" value="5" required><label for="ponctualite5">★</label>
          <input type="radio" id="ponctualite4" name="ponctualite" value="4" required><label for="ponctualite4">★</label>
          <input type="radio" id="ponctualite3" name="ponctualite" value="3" required><label for="ponctualite3">★</label>
          <input type="radio" id="ponctualite2" name="ponctualite" value="2" required><label for="ponctualite2">★</label>
          <input type="radio" id="ponctualite1" name="ponctualite" value="1" required><label for="ponctualite1">★</label>
        </div>
      </div>      
      <!-- Évaluation Support -->
      <div class="form-group">
        <div class="question">Engagement</div>
        <div class="rating" data-question="engagement">
          <input type="radio" id="engagement5" name="engagement" value="5" required><label for="engagement5">★</label>
          <input type="radio" id="engagement4" name="engagement" value="4" required><label for="engagement4">★</label>
          <input type="radio" id="engagement3" name="engagement" value="3" required><label for="engagement3">★</label>
          <input type="radio" id="engagement2" name="engagement" value="2" required><label for="engagement2">★</label>
          <input type="radio" id="engagement1" name="engagement" value="1" required><label for="engagement1">★</label>
        </div>
      </div>

      <div class="form-group">
        <label for="commentaire">Commentaire</label>
        <textarea class="form-control" id="commentaire" rows="3" placeholder="Votre commentaire..." name="commentaire" required></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
  </div>

</body>

</html>

