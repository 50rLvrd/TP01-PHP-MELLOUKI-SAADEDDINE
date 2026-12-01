<?php
$nom = "mell";
$prenom = "saad";
$filiere = "iap";
$annee = 2026;
$age = 19;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 8 - PHP</title>
</head>
<body>
    <h1>Fiche étudiant</h1>
    <ul>
        <li>Nom : <?php echo $nom; ?></li>
        <li>Prénom : <?php echo $prenom; ?></li>
        <li>Filière : <?php echo $filiere; ?></li>
        <li>Année : <?php echo $annee; ?></li>
    </ul>
    <?php
        echo "Je m'appelle $prenom $nom, j'ai $age ans et je suis en $filiere, année $annee.";
    ?>
</body>
</html>