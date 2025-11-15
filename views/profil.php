<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulaire des matières</title>
  <link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
  <style>
    body {
      background: #f0f4f8;
      padding-top: 30px;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
      max-width: 700px;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #007bff;
    }

    .card {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      margin-bottom: 20px;
    }

    .alert-success {
      background-color: #d4edda;
      border-color: #c3e6cb;
      color: #155724;
      border-radius: 8px;
      padding: 15px 20px;
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }

    .alert-success i {
      font-size: 24px;
      margin-right: 10px;
    }

    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
      border-radius: 6px;
      padding: 10px 20px;
    }

    .btn-primary:hover {
      background-color: #0056b3;
      border-color: #0056b3;
    }
  </style>

  <!-- Font Awesome pour icône -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<?php
session_start();
$errorMessage = $_SESSION['errors'] ?? '';
$successMessage = $_SESSION['success'] ?? '';
unset($_SESSION['success'], $_SESSION['errors']);
?>

<body>
  <div class="container">
    <h1>Formulaire des notes</h1>

    <?php if (!empty($successMessage)): ?>
      <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        <span><?= htmlspecialchars($successMessage) ?></span>
      </div>
    <?php endif; ?>

    <?php if (!empty($errorMessage)): ?>
      <div class="alert alert-danger">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span><?= htmlspecialchars($errorMessage) ?></span>
      </div>
    <?php endif; ?>

    <div class="card">
      <form method="POST" action="../controllers/profile.php">
        <div class="row">
          <div class="form-group col-md-6">
            <label for="name">Nom</label>
            <input type="text" class="form-control" name="name" id="name"
              value="<?= htmlspecialchars($_SESSION['student_nom']); ?>">
          </div>
          <div class="form-group col-md-6">
            <label for="lastname">Prénom</label>
            <input type="text" class="form-control" id="lastname" name="lastname"
              value="<?= htmlspecialchars($_SESSION['student_prenom']); ?>">
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
      </form>
    </div>
  </div>

</body>

</html>
