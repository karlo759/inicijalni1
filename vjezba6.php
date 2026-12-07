<?php
// TSD-4RT | KČ | 7.12.2026.
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vježba 6</title>
</head>
<body>
    <h1>Vježba 6</h1>

    <h2>A1 == i ===</h2>
    <?php

    var_dump(5 == "5");
    echo "<br>";
    var_dump(5 === "5");
    echo "<br>";
    var_dump(0 == "");
    echo "<br>";
    var_dump("abc" == 0);
    echo "<br>";
    var_dump(null == false);

    ?>

    <h2>A2 Logički operatori</h2>
    <?php

    $sat = 10;
    $dan = 2;
    var_dump($sat >= 8 && $sat <= 15 && $dan >= 1 && $dan <= 5);
    echo "<br>";

    $sat = 16;
    $dan = 3;
    var_dump($sat >= 8 && $sat <= 15 && $dan >= 1 && $dan <= 5);
    echo "<br>";

    $sat = 9;
    $dan = 6;
    var_dump($sat >= 8 && $sat <= 15 && $dan >= 1 && $dan <= 5);

    ?>

    <h2>B1 if, elseif, else</h2>
    <?php

    const TECAJ = 7.53450;
    $cijena = 40;
    $godina = 2023;

    $kune = $cijena * TECAJ;

    if ($godina < 2023) {
        echo number_format($kune, 2, ",", ".") . " kn";
    } elseif ($godina === 2023) {
        echo number_format($cijena, 2, ",", ".") . " € (" . number_format($kune, 2, ",", ".") . " kn)";
    } else {
        echo number_format($cijena, 2, ",", ".") . " €";
    }

    ?>

    <h2>B2 match</h2>
    <?php

    $danas = (int) date("N");

    $nazivDana = match ($danas) {
        1 => "ponedjeljak",
        2 => "utorak",
        3 => "srijeda",
        4 => "četvrtak",
        5 => "petak",
        6 => "subota",
        7 => "nedjelja",
    };

    echo "Danas je " . $nazivDana;

    ?>

    <h2>B2 switch</h2>
    <?php

    $ime = "Karlo";
    $prvoSlovo = mb_strtolower(mb_substr($ime, 0, 1));

    switch ($prvoSlovo) {
        case "a":
        case "e":
        case "i":
        case "o":
        case "u":
            echo $ime . ": Ime počinje samoglasnikom";
            break;
        default:
            echo $ime . ": Ime počinje suglasnikom";
    }

    echo "<br>";

    $ime = "zdenko";
    $prvoSlovo = mb_strtolower(mb_substr($ime, 0, 1));

    switch ($prvoSlovo) {
        case "a":
        case "e":
        case "i":
        case "o":
        case "u":
            echo $ime . ": Ime počinje samoglasnikom";
            break;
        default:
            echo $ime . ": Ime počinje suglasnikom";
    }

    echo "<br>";

    $ime = "ana";
    $prvoSlovo = mb_strtolower(mb_substr($ime, 0, 1));

    switch ($prvoSlovo) {
        case "a":
        case "e":
        case "i":
        case "o":
        case "u":
            echo $ime . ": Ime počinje samoglasnikom";
            break;
        default:
            echo $ime . ": Ime počinje suglasnikom";
    }

    ?>

</body>
</html>
