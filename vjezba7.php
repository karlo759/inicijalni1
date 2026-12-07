<?php
// TSD-4RT | KČ | 7.12.2026.
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vježba 7</title>
</head>
<body>
    <h1>Vježba 7</h1>

    <h2>A1 Petlja for</h2>
    <?php

    for ($i = 1; $i <= 10; $i++) {
        echo $i . " ";
    }

    echo "<br>";

    for ($i = 2; $i <= 20; $i += 2) {
        echo $i . " ";
    }

    echo "<br>";

    for ($i = 10; $i >= 1; $i--) {
        echo $i . " ";
    }
    echo "Start!";

    echo "<br>";

    $zbroj = 0;
    for ($i = 1; $i <= 100; $i++) {
        $zbroj += $i;
    }
    echo "Zbroj od 1 do 100: " . $zbroj;

    ?>

    <h2>A2 Praćenje izvođenja</h2>
    <?php

    $z = 0;
    for ($i = 1; $i <= 4; $i++) {
        $z += $i * 2;
        echo "Prolaz " . $i . ": z = " . $z . "<br>";
    }
    echo "i nakon petlje: " . $i;

    ?>

    <h2>B1 while</h2>
    <?php

    $brzina = 1000;
    $godinaSekundi = 365 * 24 * 60 * 60;
    $n = 1;

    while (10 ** $n / $brzina <= $godinaSekundi) {
        $n++;
    }

    echo "Najmanji broj znamenki: " . $n;

    ?>

    <h2>B2 break i continue</h2>
    <?php

    for ($i = 1; $i <= 10; $i++) {
        if ($i % 3 === 0) {
            continue;
        }
        if ($i > 7) {
            break;
        }
        echo $i . " ";
    }

    ?>

    <h2>Razina 3 Niz usluga</h2>
    <?php

    $usluge = ["Procjena rizika", "Sigurnosna analiza", "Edukacija zaposlenika"];

    for ($i = 0; $i < count($usluge); $i++) {
        echo $usluge[$i] . "<br>";
    }

    ?>

</body>
</html>
