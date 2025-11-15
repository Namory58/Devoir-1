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
$moduleName = $_GET['nomM'] ?? '';
$_SESSION['idmodule'] = $_GET['idmodule'] ?? '';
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

    <form method="POST" action="../controllers/feedback.php">
      <div class="row">
        <div class="form-group col-md-6">
          <label for="name">Nom</label>
          <input type="text" class="form-control" name="name" id="name"
            value="<?php echo htmlspecialchars($_SESSION['student_nom']); ?>"
            readonly>
        </div>
        <div class="form-group col-md-6">
          <label for="lastname">Prénom</label>
          <input type="text" class="form-control" id="lastname" name="lastname"
            value="<?php echo htmlspecialchars($_SESSION['student_prenom']); ?>"
            readonly>
        </div>

        <div class="form-group col-md-6">
          <label for="email">Email</label>
          <input type="email" class="form-control" id="email" name="email"
            value="<?php echo htmlspecialchars($_SESSION['student_email']); ?>"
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
      <!-- Évaluation Clarté -->
      <div class="form-group">
        <div class="question">Clarté du formateur</div>
        <div class="rating" data-question="clarte">
          <input type="radio" id="clarte5" name="clarte" value="5" required><label for="clarte5">★</label>
          <input type="radio" id="clarte4" name="clarte" value="4" required><label for="clarte4">★</label>
          <input type="radio" id="clarte3" name="clarte" value="3" required><label for="clarte3">★</label>
          <input type="radio" id="clarte2" name="clarte" value="2" required><label for="clarte2">★</label>
          <input type="radio" id="clarte1" name="clarte" value="1" required><label for="clarte1">★</label>
        </div>
      </div>

      <!-- Évaluation Rythme -->
      <div class="form-group">
        <div class="question">Rythme</div>
        <div class="rating" data-question="rythme">
          <input type="radio" id="rythme5" name="rythme" value="5" required><label for="rythme5">★</label>
          <input type="radio" id="rythme4" name="rythme" value="4" required><label for="rythme4">★</label>
          <input type="radio" id="rythme3" name="rythme" value="3" required><label for="rythme3">★</label>
          <input type="radio" id="rythme2" name="rythme" value="2" required><label for="rythme2">★</label>
          <input type="radio" id="rythme1" name="rythme" value="1" required><label for="rythme1">★</label>
        </div>
      </div>

      <!-- Évaluation Qualité -->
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

      <!-- Évaluation Support -->
      <div class="form-group">
        <div class="question">Support</div>
        <div class="rating" data-question="support">
          <input type="radio" id="support5" name="support" value="5" required><label for="support5">★</label>
          <input type="radio" id="support4" name="support" value="4" required><label for="support4">★</label>
          <input type="radio" id="support3" name="support" value="3" required><label for="support3">★</label>
          <input type="radio" id="support2" name="support" value="2" required><label for="support2">★</label>
          <input type="radio" id="support1" name="support" value="1" required><label for="support1">★</label>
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