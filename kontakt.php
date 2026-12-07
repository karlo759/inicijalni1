<?php
const RADNI_OD = 8;
const RADNI_DO = 16;
const SUBOTA_OD = 9;
const SUBOTA_DO = 13;

$dan = (int) date("N");
$sat = (int) date("G");

if ($dan <= 5 && $sat >= RADNI_OD && $sat < RADNI_DO) {
    $poruka = "Otvoreno — radimo do " . RADNI_DO . ":00";
    $klasaPoruke = "status-otvoreno";
} elseif ($dan === 6 && $sat >= SUBOTA_OD && $sat < SUBOTA_DO) {
    $poruka = "Otvoreno — radimo do " . SUBOTA_DO . ":00";
    $klasaPoruke = "status-otvoreno";
} elseif ($dan <= 5 && $sat < RADNI_OD) {
    $poruka = "Zatvoreno — otvaramo danas u " . RADNI_OD . ":00";
    $klasaPoruke = "status-zatvoreno";
} elseif ($dan === 6 && $sat < SUBOTA_OD) {
    $poruka = "Zatvoreno — otvaramo danas u " . SUBOTA_OD . ":00";
    $klasaPoruke = "status-zatvoreno";
} elseif ($dan <= 4 || $dan === 7) {
    $poruka = "Zatvoreno — otvaramo sutra u " . RADNI_OD . ":00";
    $klasaPoruke = "status-zatvoreno";
} elseif ($dan === 5) {
    $poruka = "Zatvoreno — otvaramo sutra u " . SUBOTA_OD . ":00";
    $klasaPoruke = "status-zatvoreno";
} else {
    $poruka = "Zatvoreno — otvaramo u ponedjeljak u " . RADNI_OD . ":00";
    $klasaPoruke = "status-zatvoreno";
}

$mjesec = (int) date("n");
$godina = (int) date("Y");
$prviUMjesecu = mktime(0, 0, 0, $mjesec, 1, $godina);
$brojDana = (int) date("t", $prviUMjesecu);
$prviDan = (int) date("N", $prviUMjesecu);
$nazivMjeseca = match ($mjesec) {
    1 => "siječanj",
    2 => "veljača",
    3 => "ožujak",
    4 => "travanj",
    5 => "svibanj",
    6 => "lipanj",
    7 => "srpanj",
    8 => "kolovoz",
    9 => "rujan",
    10 => "listopad",
    11 => "studeni",
    12 => "prosinac",
};
?>
<!DOCTYPE html>
<!-- TSD-4RT  22.09.2026. -->
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontakt — SigurnoIT</title>
<meta name="description" content="Kontaktirajte SigurnoIT — javite nam se putem forme, telefona ili emaila, ili nas posjetite u Daruvaru.">
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 40 40%22><path d=%22M20 3 L34 8.5 V19 C34 27.5 28 33.5 20 37 C12 33.5 6 27.5 6 19 V8.5 L20 3Z%22 fill=%22%2316233C%22 stroke=%22%23C1863C%22 stroke-width=%222.4%22/></svg>">
<link rel="stylesheet" href="css/style.css">
</head>
<body data-page="kontakt">

<header class="site-header">
  <div class="container header-inner">
    <a href="index.html" class="logo" aria-label="SigurnoIT — početna stranica">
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
        <li><a href="index.html" data-page="index">Početna</a></li>
        <li><a href="o-nama.html" data-page="o-nama">O nama</a></li>
        <li><a href="usluge.html" data-page="usluge">Usluge</a></li>
        <li><a href="novosti.html" data-page="novosti">Novosti</a></li>
        <li><a href="kontakt.html" data-page="kontakt" class="nav-cta">Kontakt</a></li>
      </ul>
    </nav>
  </div>
</header>

<main>

  <section class="hero" style="padding-bottom: 40px;">
    <div class="container" style="padding: 72px 0 24px;">
      <span class="hero-eyebrow">Kontakt</span>
      <h1 style="max-width: 20ch;">Javite nam se — odgovaramo unutar jednog radnog dana.</h1>
      <p class="lede" style="max-width: 60ch;">Ispunite formu ili nas kontaktirajte izravno. Sva polja u formi su obavezna kako bismo vam mogli odgovoriti.</p>
    </div>
  </section>

  <section class="section-light">
    <div class="container grid grid-2" style="align-items: start; gap: 56px;">

      <div>
        <h2>Pošaljite poruku</h2>
        <form id="contact-form" novalidate>
          <div class="form-grid">
            <div class="field">
              <label for="cf-first-name">Ime <span class="req">*</span></label>
              <input type="text" id="cf-first-name" name="firstName" required>
              <p class="error-msg" id="err-first-name"></p>
            </div>
            <div class="field">
              <label for="cf-last-name">Prezime <span class="req">*</span></label>
              <input type="text" id="cf-last-name" name="lastName" required>
              <p class="error-msg" id="err-last-name"></p>
            </div>
            <div class="field">
              <label for="cf-email">Email <span class="req">*</span></label>
              <input type="email" id="cf-email" name="email" required>
              <p class="error-msg" id="err-email"></p>
            </div>
            <div class="field">
              <label for="cf-phone">Broj telefona <span class="req">*</span></label>
              <input type="tel" id="cf-phone" name="phone" required>
              <p class="error-msg" id="err-phone"></p>
            </div>
            <div class="field">
              <label for="cf-zaposlenici">Broj zaposlenika</label>
              <select id="cf-zaposlenici" name="zaposlenici">
                <?php
                for ($i = 10; $i <= 200; $i += 10) {
                    echo "<option value=\"$i\">$i</option>";
                }
                ?>
              </select>
            </div>
            <div class="field">
              <label for="cf-osnutak">Godina osnutka vaše tvrtke</label>
              <select id="cf-osnutak" name="osnutak">
                <?php
                for ($g = (int) date("Y"); $g >= 1990; $g--) {
                    echo "<option value=\"$g\">$g</option>";
                }
                ?>
              </select>
            </div>
            <div class="field full">
              <label for="cf-message">Poruka <span class="req">*</span></label>
              <textarea id="cf-message" name="message" rows="6" required></textarea>
              <p class="error-msg" id="err-message"></p>
            </div>
          </div>
          <button type="submit" class="btn btn-primary" style="margin-top: 8px;">Pošalji poruku</button>
          <p class="form-status" id="contact-status" role="status" aria-live="polite"></p>
        </form>
      </div>

      <div>
        <h2>Ostali podaci</h2>
        <div class="contact-info-list">
          <div class="contact-info-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5.5 C4 4.7 4.7 4 5.5 4 H8 L10 9 L7.5 10.5 C8.5 13 11 15.5 13.5 16.5 L15 14 L20 16 V18.5 C20 19.3 19.3 20 18.5 20 C10.5 20 4 13.5 4 5.5Z"/></svg>
            <div><h3>Telefon</h3><p><a href="tel:+38543123456">+385 43 123 456</a></p></div>
          </div>
          <div class="contact-info-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3.5" y="5" width="17" height="14" rx="2"/><path d="M4 6.5 L12 13 L20 6.5"/></svg>
            <div><h3>Email</h3><p><a href="mailto:info@sigurnoit.hr">info@sigurnoit.hr</a></p></div>
          </div>
          <div class="contact-info-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M12 7 V12 L15.5 14"/></svg>
            <div>
              <h3>Radno vrijeme</h3>
              <table class="radno-vrijeme">
                <?php
                for ($d = 1; $d <= 7; $d++) {
                    $nazivDana = match ($d) {
                        1 => "Ponedjeljak",
                        2 => "Utorak",
                        3 => "Srijeda",
                        4 => "Četvrtak",
                        5 => "Petak",
                        6 => "Subota",
                        7 => "Nedjelja",
                    };
                    $vrijeme = match ($d) {
                        1, 2, 3, 4, 5 => RADNI_OD . ":00–" . RADNI_DO . ":00",
                        6 => SUBOTA_OD . ":00–" . SUBOTA_DO . ":00",
                        7 => "ne radimo",
                    };
                    $klasa = "";
                    if ($d === $dan) {
                        $klasa = "danas";
                    }
                    echo "<tr class=\"$klasa\"><td>$nazivDana</td><td>$vrijeme</td></tr>";
                }
                ?>
              </table>
              <p class="<?php echo $klasaPoruke; ?>"><?php echo $poruka; ?></p>
            </div>
          </div>
          <div class="contact-info-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 21 C12 21 5 14.5 5 9.5 C5 5.9 8.1 3 12 3 C15.9 3 19 5.9 19 9.5 C19 14.5 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.6"/></svg>
            <div><h3>Adresa</h3><p><a href="https://www.google.com/maps/search/Ivana+Gundulica+14+Daruvar" target="_blank" rel="noopener">Ivana Gundulića 14, Daruvar</a></p></div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <section class="section-alt">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Lokacija</span>
        <h2>Posjetite nas</h2>
        <p>Naš ured nalazi se na adresi Ivana Gundulića 14, Daruvar. Kliknite na kartu za otvaranje u Google kartama.</p>
      </div>
      <a class="map-frame" href="https://www.google.com/maps/search/Ivana+Gundulica+14+Daruvar" target="_blank" rel="noopener" aria-label="Otvori lokaciju SigurnoIT-a u Google kartama (Ivana Gundulića 14, Daruvar)" style="display:block;">
        <iframe
          src="https://www.google.com/maps?q=Ivana+Gundulica+14,+Daruvar&output=embed"
          loading="lazy"
          title="Karta — Ivana Gundulića 14, Daruvar"
          aria-hidden="true"
          tabindex="-1">
        </iframe>
      </a>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Kalendar</span>
        <h2><?php echo ucfirst($nazivMjeseca) . " " . $godina . "."; ?></h2>
      </div>
      <table class="kalendar">
        <tr><th>Po</th><th>Ut</th><th>Sr</th><th>Če</th><th>Pe</th><th>Su</th><th>Ne</th></tr>
        <tr>
        <?php
        for ($i = 1; $i < $prviDan; $i++) {
            echo "<td></td>";
        }
        for ($d = 1; $d <= $brojDana; $d++) {
            $stupac = ($prviDan - 1 + $d - 1) % 7 + 1;
            $klasa = "";
            if ($stupac >= 6) {
                $klasa = "vikend";
            }
            echo "<td class=\"$klasa\">$d</td>";
            if ($stupac === 7 && $d < $brojDana) {
                echo "</tr><tr>";
            }
        }
        ?>
        </tr>
      </table>
    </div>
  </section>

</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a href="index.html" class="logo">
        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path d="M20 3 L34 8.5 V19 C34 27.5 28 33.5 20 37 C12 33.5 6 27.5 6 19 V8.5 L20 3Z" stroke="#C1863C" stroke-width="2.4" fill="#16233C"/>
          <path d="M13.5 20 L18 24.5 L27 14.5" stroke="#E7EBF2" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>Sigurno<span style="color:#C1863C">IT</span></span>
      </a>
      <p>Štitimo vaše podatke i sustave — analiza, edukacija i savjetovanje o informacijskoj sigurnosti.</p>
      <div class="social-row">
        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="SigurnoIT na Facebooku">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-7.7h2.6l.4-3h-3v-1.9c0-.87.24-1.46 1.5-1.46h1.6V4.34C15.9 4.24 15 4.16 14 4.16c-2.1 0-3.5 1.28-3.5 3.63v2.02H8v3h2.5V21h3Z"/></svg>
        </a>
        <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="SigurnoIT na Instagramu">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1"/></svg>
        </a>
        <a href="https://linkedin.com" target="_blank" rel="noopener" aria-label="SigurnoIT na LinkedInu">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5A2.5 2.5 0 1 1 5 8.5a2.5 2.5 0 0 1-.02-5ZM3.5 9.75h3V20.5h-3V9.75Zm6.4 0h2.88v1.47h.04c.4-.75 1.38-1.55 2.84-1.55 3.04 0 3.6 2 3.6 4.6v6.23h-3v-5.52c0-1.32-.02-3-1.83-3-1.84 0-2.12 1.43-2.12 2.9v5.62h-3V9.75Z"/></svg>
        </a>
      </div>
    </div>

    <div class="footer-col">
      <h3>Stranice</h3>
      <ul>
        <li><a href="index.html">Početna</a></li>
        <li><a href="o-nama.html">O nama</a></li>
        <li><a href="usluge.html">Usluge</a></li>
        <li><a href="novosti.html">Novosti</a></li>
        <li><a href="kontakt.html">Kontakt</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h3>Kontakt</h3>
      <ul>
        <li><a href="https://www.google.com/maps/search/Ivana+Gundulica+14+Daruvar" target="_blank" rel="noopener">Ivana Gundulića 14, Daruvar</a></li>
        <li><a href="tel:+38543123456">+385 43 123 456</a></li>
        <li><?php
        $email = " Info@SigurnaMreza.HR ";
        $emailPrikaz = strtolower(trim($email));
        echo "<a href=\"mailto:$emailPrikaz\">$emailPrikaz</a>";
        ?></li>
        <li>Radno vrijeme: Pon–Pet, 8:00–16:00</li>
      </ul>
    </div>

    <div class="footer-col newsletter">
      <h3>Prijava na novosti</h3>
      <p style="font-size:0.9rem; max-width: 32ch;">Povremene obavijesti o novim prijetnjama i savjetima. Vaš email ne dijelimo s trećim stranama.</p>
      <form action="https://formspree.io/f/xeaovzya" method="POST">
        <label for="newsletter-email">Prijava na newsletter</label>
        <input id="newsletter-email" type="email" name="email" required
               placeholder="tvoja@adresa.hr">
        <button type="submit">Prijavi me</button>
      </form>
      <p class="form-message" id="newsletter-message" role="status" aria-live="polite"></p>
    </div>
  </div>

  <div class="container footer-bottom">
    <p>© 2026 SigurnoIT d.o.o. Sva prava pridržana.</p>
    <p><?php
    $godinaOsnutka = 2019;
    echo "Na tržištu od " . $godinaOsnutka . ". — već " . (date("Y") - $godinaOsnutka) . " godina";
    ?></p>
    <ul>
      <li><a href="politika-privatnosti.html">Politika privatnosti</a></li>
      <li><a href="uvjeti-koristenja.html">Uvjeti korištenja</a></li>
    </ul>
  </div>
</footer>

<script src="js/main.js"></script>
</body>
</html>
