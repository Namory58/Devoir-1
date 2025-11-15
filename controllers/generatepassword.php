<?php
require_once("./models/etudiants.php");
$allEtudiants = getEtudiants();
foreach ($allEtudiants as $etudiant) {
    if ($etudiant['mot_de_passe'] == NULL) {
        $password = password_generate();
        $email = $etudiant['emailE'];
        $line = $email . " ," . $password . PHP_EOL;
        file_put_contents("comptes_etudiants.txt", $line, FILE_APPEND);
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        updateEtudiant($etudiant['idE'],$hashed );
    }
}
