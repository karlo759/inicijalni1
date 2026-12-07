<?php
// TSD-4RT | KČ | 7.12.2026.
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vježba 5</title>
</head>
<body>
    <h1>Vježba 5</h1>

    <h2>A1 Tipovi podataka</h2>
    <?php

    var_dump(7 / 2);
    echo "<br>";
    var_dump(8 / 2);
    echo "<br>";
    var_dump("5" + 3);
    echo "<br>";
    var_dump("5" . 3);
    echo "<br>";
    var_dump(17 % 5);

    ?>

    <h2>A2 Operatori</h2>
    <?php

    $trajanje = 135;
    $sati = intdiv($trajanje, 60);
    $minute = $trajanje % 60;

    echo "Edukacija traje " . $sati . " h " . $minute . " min";

    ?>

    <h2>B1 Funkcije za tekst</h2>
    <?php

    $nazivTvrtke = "SigurnoIT štit";

    echo "strlen: " . strlen($nazivTvrtke);
    echo "<br>";
    echo "mb_strlen: " . mb_strlen($nazivTvrtke);
    echo "<br>";
    echo "strtoupper: " . strtoupper($nazivTvrtke);
    echo "<br>";
    echo "mb_strtoupper: " . mb_strtoupper($nazivTvrtke);

    ?>

    <h2>B2 Broj za prikaz i datum</h2>
    <?php

    $iznos = 1234.5;

    echo number_format($iznos, 2);
    echo "<br>";
    echo number_format($iznos, 2, ",", ".");
    echo "<br>";
    echo round(318.75);
    echo "<br>";
    echo date("j. n. Y.");
    echo "<br>";
    echo date("H:i");

    ?>

</body>
</html>
