<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 6 - PHP</title>
</head>
<body>
    <?php
        $produit = "Clavier";
        $quantite = 3;
        $prix = 120.50;
        $disponible = true;
        echo "Produit :" . $produit . "<br>";
        echo "Quantité : " . $quantite . "<br>";
        echo "Prix : " . $prix . "<br>";
        echo "Disponible : " . $disponible . "<br>";
        var_dump($produit);
        var_dump($quantite);
        var_dump($prix);
        var_dump($disponible);
        echo "<br>";
        # Lorsque je fais echo $disponible; je remarque que PHP n'affiche pas true ou false, mais 1 ou rien du tout.

    ?>
</body>
</html>

