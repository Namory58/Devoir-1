<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
    <link rel="stylesheet" href="../views/form.css">
</head>
<?php
session_start(); // Toujours commencer la session avant de manipuler $_SESSION
$errorMessage = $_SESSION['errors'] ?? '';

unset($_SESSION['errors']);
?>

<body>
    <div class="container" style="max-width: 400px; margin-top: 80px;">
        <h1 class="text-center" style="margin-bottom: 30px;">Connexion</h1>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-info">
            <p>Le mot de passe doit respecter les règles suivantes :</p>
            <ul>
                <li>Au moins 12 caractères</li>
                <li>Au moins une lettre majuscule</li>
                <li>Au moins une lettre minuscule</li>
                <li>Au moins un chiffre</li>
                <li>Au moins un caractère spécial (ex : !@#$%^&*)</li>
            </ul>
        </div>

        <!-- Formulaire de connexion -->
        <form method="post" action="../controllers/authlogin.php" autocomplete="off">
            <div class="form-group">
                <input
                    type="email"
                    class="form-control"
                    name="email"
                    placeholder="Entrez votre email"
                    required>
            </div>

            <div class="form-group">
                <input
                    type="password"
                    class="form-control"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    placeholder="Entrez votre mot de passe"
                    required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </form>
    </div>
</body>

</html>