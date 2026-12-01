<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 7 - PHP</title>
</head>
<body>
    <?php
        $prix_unitaire = 15;
        $quantite = 4;
        $total = $prix_unitaire * $quantite;
        echo $quantite . " cahiers à " . $prix_unitaire . " DH : Total = " . $total . " DH ";
    ?>
</body>
</html>