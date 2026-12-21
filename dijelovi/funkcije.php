<?php
// TSD-4RT | KČ | 21.12.2026.

const PDV = 0.25;
const RADNI_OD = 8;
const RADNI_DO = 16;
const SUBOTA_OD = 9;
const SUBOTA_DO = 13;

function cijenaSPdv($cijena) {
    return $cijena * (1 + PDV);
}

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

function zvjezdice($ocjena, $najvise = 5) {
    $tekst = "";
    for ($i = 1; $i <= $najvise; $i++) {
        $tekst .= $i <= $ocjena ? "★" : "☆";
    }
    return $tekst;
}

function jeOtvoreno($dan, $sat) {
    if ($dan >= 1 && $dan <= 5) {
        return $sat >= RADNI_OD && $sat < RADNI_DO;
    }
    return $dan == 6 && $sat >= SUBOTA_OD && $sat < SUBOTA_DO;
}

function pozdravPremaSatu($sat) {
    if ($sat < 12) {
        return "Dobro jutro";
    }
    if ($sat < 18) {
        return "Dobar dan";
    }
    return "Dobra večer";
}
