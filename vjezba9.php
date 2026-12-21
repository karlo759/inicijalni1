<?php
// TSD-4RT | KČ | 21.12.2026.

function kvadrat($broj) {
    return $broj * $broj;
}

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

function ukupnoSPdv($cijena, $stopa = 0.25) {
    return $cijena + $cijena * $stopa;
}

function trajanje($minute) {
    $sati = intdiv($minute, 60);
    $ostatak = $minute % 60;

    if ($sati == 0) {
        return "$ostatak min";
    }
    return "$sati h $ostatak min";
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vježba 9</title>
</head>
<body>
    <h1>Vježba 9</h1>
    <h2>A1 – Sintaksa</h2>
    <p>kvadrat(7) = <?= kvadrat(7) ?></p>
    <p>kvadrat(kvadrat(2)) = <?= kvadrat(kvadrat(2)) ?></p>
    <p>formatirajCijenu(1234.5) = <?= formatirajCijenu(1234.5) ?></p>

    <h2>B1 – Više parametara i zadana vrijednost</h2>
    <p>ukupnoSPdv(100) = <?= ukupnoSPdv(100) ?></p>
    <p>ukupnoSPdv(100, 0.13) = <?= ukupnoSPdv(100, 0.13) ?></p>
    <p>trajanje(135) = <?= trajanje(135) ?></p>
    <p>trajanje(45) = <?= trajanje(45) ?></p>
</body>
</html>