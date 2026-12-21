<?php
// TSD-4RT | KČ | 21.12.2026.
$izbornik = [
    "index.php" => "Početna",
    "o-nama.php" => "O nama",
    "usluge.php" => "Usluge",
    "novosti.php" => "Novosti",
    "kontakt.php" => "Kontakt",
];
if (strpos($trenutnaStranica, "clanak-") === 0) {
    $trenutnaStranica = "novosti.php";
}
?>
<header class="site-header">
  <div class="container header-inner">
    <a href="index.php" class="logo" aria-label="SigurnoIT — početna stranica">
      <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M20 3 L34 8.5 V19 C34 27.5 28 33.5 20 37 C12 33.5 6 27.5 6 19 V8.5 L20 3Z" stroke="#C1863C" stroke-width="2.4" fill="#16233C"/>
        <path d="M13.5 20 L18 24.5 L27 14.5" stroke="#E7EBF2" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>Sigurno<span style="color:#C1863C">IT</span></span>
    </a>
    <nav class="main-nav" aria-label="Glavna navigacija">
      <button class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="nav-menu">
        <span></span><span></span><span></span>
        <span class="sr-only">Otvori izbornik</span>
      </button>
      <ul id="nav-menu" class="nav-menu">
        <?php foreach ($izbornik as $datoteka => $tekst) {
            $aktivna = $datoteka === $trenutnaStranica;
            $klasa = $datoteka === "kontakt.php" ? "nav-cta" : "";
            if ($aktivna) {
                $klasa = trim("aktivna " . $klasa);
            }
        ?>
          <li><a href="<?= $datoteka ?>" class="<?= $klasa ?>"<?= $aktivna ? ' aria-current="page"' : '' ?>><?= $tekst ?></a></li>
        <?php } ?>
      </ul>
    </nav>
  </div>
</header>
