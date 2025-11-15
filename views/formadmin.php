<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
    <link rel="stylesheet" href="../views/formadmin.css">
    <title>Admin page</title>
</head>

<?php
session_start();
$errorMessage = $_SESSION['errors'] ?? '';
$step = $_SESSION['step'] ?? 1;
unset($_SESSION['errors']);
?>

<body>
    <div class="container">
        <h1 class="text-center" style="margin-bottom: 30px;">Connexion Admin</h1>

        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <?php if ($step == 1) : ?>
            <form method="post" action="../controllers/auth.php">
                <div class="form-group">
                    <input type="text" class="form-control" name="username" placeholder="Entrez votre nom" required>
                </div>
                <button type="submit" class="btn btn-primary">Suivant</button>
            </form>

        <?php elseif ($step == 2) : ?>
            <form method="post" action="../controllers/auth.php">
                <div class="form-group">
                    <input type="number" class="form-control" name="code" placeholder="Entrez votre code">
                </div>
                <button type="submit" class="btn btn-primary">Suivant</button>
            </form>

        <?php elseif ($step == 3) : ?>
            <form method="post" action="../controllers/auth.php">
                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Entrez votre mot de passe">
                </div>
                <button type="submit" class="btn btn-success">Valider</button>
            </form>
        
             <?php elseif ($step == 4) : ?>
            <form method="post" action="../controllers/auth.php">
                <div class="form-group">
                    <input type="password" class="form-control" name="passwordC" placeholder="Entrez votre mot de passe" required  >
                </div>
                <button type="submit" class="btn btn-success">Se connecter</button>
            </form>
        <?php endif; ?>
        
    </div>
</body>

</html>