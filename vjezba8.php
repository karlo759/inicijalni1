<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vježba 8</title>
</head>
<body>
    <h1>Vježba 8</h1>
    <h2>A1 – Dani u tjednu</h2>
    <?php
    $dani = ["ponedjeljak", "utorak", "srijeda", "četvrtak", "petak", "subota", "nedjelja"];
    $zadnjiIndeks = count($dani) - 1;

    echo "<p>Prvi dan je " . $dani[0] . ".</p>";
    echo "<p>Zadnji dan je " . $dani[$zadnjiIndeks] . ".</p>";

    echo "<ol>";
    for ($i = 0; $i < count($dani); $i++) {
        echo "<li>" . $dani[$i] . "</li>";
    }
    echo "</ol>";
    ?>

    <h2>A2 – Petlja foreach</h2>
    <ol>
        <?php
        foreach ($dani as $dan) {
            echo "<li>$dan</li>";
        }
        ?>
    </ol>

    <h2>B1 – Ključevi umjesto brojeva</h2>
    <?php
    $tvrtka = [
        "naziv" => "SigurnoIT",
        "grad" => "Daruvar",
        "godinaOsnutka" => 2019
    ];

    echo "<p>{$tvrtka['naziv']} iz grada {$tvrtka['grad']} radi od {$tvrtka['godinaOsnutka']}.</p>";

    $tvrtka["email"] = "info@sigurnoit.hr";
    foreach ($tvrtka as $kljuc => $vrijednost) {
        echo "$kljuc: $vrijednost<br>";
    }
    ?>
</body>
</html>
