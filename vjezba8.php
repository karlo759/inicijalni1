<?php
// TSD-4RT | KČ | 21.12.2026.
?>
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

    <h2>B2 – Niz nizova</h2>
    <?php
    $usluge = [
        ["naziv" => "Procjena rizika", "cijena" => 450],
        ["naziv" => "Sigurnosna analiza", "cijena" => 1280],
        ["naziv" => "Edukacija zaposlenika", "cijena" => 300]
    ];

    $zbroj = 0;
    $najskuplja = $usluge[0];
    $brojIspod500 = 0;

    foreach ($usluge as $usluga) {
        echo $usluga["naziv"] . " – " . $usluga["cijena"] . " €<br>";
        $zbroj += $usluga["cijena"];

        if ($usluga["cijena"] > $najskuplja["cijena"]) {
            $najskuplja = $usluga;
        }

        if ($usluga["cijena"] < 500) {
            $brojIspod500++;
        }
    }

    echo "<p>Zbroj svih cijena: $zbroj €</p>";
    echo "<p>Najskuplja usluga: {$najskuplja['naziv']} ({$najskuplja['cijena']} €)</p>";
    echo "<p>Broj usluga jeftinijih od 500 €: $brojIspod500</p>";
    ?>

    <h2>B3 – Funkcije za nizove</h2>
    <?php
    $ocjene = [4, 5, 3, 5, 2];
    $prosjek = array_sum($ocjene) / count($ocjene);
    echo "<p>Prosjek ocjena: " . number_format($prosjek, 2, ",", ".") . "</p>";

    rsort($ocjene);
    echo "<p>Ocjene silazno: " . implode(", ", $ocjene) . "</p>";

    $tekst = "HTML,CSS,PHP,SQL";
    $tehnologije = explode(",", $tekst);
    echo "<ul>";
    foreach ($tehnologije as $tehnologija) {
        echo "<li>$tehnologija</li>";
    }
    echo "</ul>";
    ?>
</body>
</html>
