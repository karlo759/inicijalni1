<?php
// TSD-4RT | KČ | 21.12.2026.

function kvadrat($broj) {
    return $broj * $broj;
}

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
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
</body>
</html>