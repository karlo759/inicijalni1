<?php
$sat = (int) date("G");

$klijent1 = "Marija, računovodstveni ured";
$misljenje1 = "Nakon edukacije nitko u uredu više ne otvara sumnjive privitke.";
$ocjena1 = 5;

$klijent2 = "Ivan, web trgovina";
$misljenje2 = "Analiza je pronašla dvije ranjivosti koje smo odmah popravili.";
$ocjena2 = 4;

$klijent3 = "Petra, mala tvrtka";
$misljenje3 = "Korisni savjeti, ali na izvještaj smo čekali malo dulje.";
$ocjena3 = 3;
?>
<!DOCTYPE html>
<!-- TSD-4RT  22.09.2026. -->
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SigurnoIT — Informacijska sigurnost za tvrtke i institucije</title>
<meta name="description" content="SigurnoIT nudi analizu sigurnosti weba, penetracijsko testiranje, edukaciju zaposlenika i savjetovanje o informacijskoj sigurnosti.">
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 40 40%22><path d=%22M20 3 L34 8.5 V19 C34 27.5 28 33.5 20 37 C12 33.5 6 27.5 6 19 V8.5 L20 3Z%22 fill=%22%2316233C%22 stroke=%22%23C1863C%22 stroke-width=%222.4%22/></svg>">
<link rel="stylesheet" href="css/style.css">
</head>
<body data-page="index">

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

  <section class="hero">
    <div class="container hero-inner">
      <div>
        <p class="pozdrav"><?php
      if ($sat < 12) {
          echo "Dobro jutro";
      } elseif ($sat < 18) {
          echo "Dobar dan";
      } else {
          echo "Dobra večer";
      }
      ?></p>
      <span class="hero-eyebrow">Informacijska sigurnost, objašnjena jasno</span>
        <h1>Vaša tvrtka zaslužuje sigurnost bez žargona.</h1>
        <p class="lede">Analiziramo, educiramo i savjetujemo — tako da vi i vaš tim znate točno gdje ste ranjivi i što učiniti po tom pitanju, bez tehničkog žargona koji zbunjuje.</p>
        <div class="hero-actions">
          <a href="usluge.html" class="btn btn-primary">Pogledajte usluge</a>
          <a href="kontakt.html" class="btn btn-outline">Zatražite ponudu</a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat"><b>120+</b><span>provedenih sigurnosnih analiza</span></div>
          <div class="hero-stat"><b>40+</b><span>educiranih timova godišnje</span></div>
          <div class="hero-stat"><b>8 god.</b><span>iskustva u struci</span></div>
        </div>
      </div>
      <div class="hero-art">
        <svg viewBox="0 0 320 340" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustracija štita s bravom">
          <path d="M160 12 L292 56 V150 C292 232 232 292 160 328 C88 292 28 232 28 150 V56 L160 12Z" stroke="#C1863C" stroke-width="3" fill="#1D2E4C"/>
          <rect x="120" y="150" width="80" height="62" rx="8" stroke="#E7EBF2" stroke-width="3" fill="none"/>
          <path d="M136 150 V128 a24 24 0 0 1 48 0 V150" stroke="#E7EBF2" stroke-width="3" fill="none"/>
          <circle cx="160" cy="178" r="7" fill="#C1863C"/>
          <line x1="160" y1="184" x2="160" y2="196" stroke="#C1863C" stroke-width="3" stroke-linecap="round"/>
        </svg>
      </div>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Čime se bavimo</span>
        <h2>Tri stupa naše usluge</h2>
        <p>Bez obzira imate li već sigurnosni tim ili tek počinjete razmišljati o zaštiti podataka, prilagođavamo se vašoj razini.</p>
      </div>
      <div class="grid grid-3">
        <div class="card">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10.5" cy="10.5" r="6.5"/><line x1="15.3" y1="15.3" x2="20.5" y2="20.5" stroke-linecap="round"/></svg>
          <h3>Sigurnosna analiza weba</h3>
          <p>Provjeravamo vašu web stranicu i aplikacije te tražimo ranjivosti prije nego što ih pronađe netko drugi.</p>
        </div>
        <div class="card">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3 L21 7.5 V13 C21 18 17 21.5 12 23 C7 21.5 3 18 3 13 V7.5 L12 3Z"/><path d="M8.5 12.5 L11 15 L16 9.5"/></svg>
          <h3>Penetracijsko testiranje</h3>
          <p>Simuliramo stvarni napad na vaš sustav kako bismo utvrdili koliko je otporan i gdje su najveće slabosti.</p>
        </div>
        <div class="card">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 6.5 L12 3 L20 6.5 L12 10 L4 6.5Z"/><path d="M7 8.5 V14 C7 16 9 18 12 18 C15 18 17 16 17 14 V8.5"/><line x1="20" y1="6.5" x2="20" y2="13"/></svg>
          <h3>Edukacija zaposlenika</h3>
          <p>Najveći sigurnosni rizik su ljudi, ne tehnologija. Učimo vaš tim prepoznati prijetnje prije nego što postanu problem.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Mišljenja klijenata</span>
        <h2>Što kažu naši klijenti</h2>
      </div>
      <div class="grid grid-3">
        <div class="card">
          <p class="zvjezdice"><?php
          for ($i = 1; $i <= 5; $i++) {
              if ($i <= $ocjena1) {
                  echo "★";
              } else {
                  echo "☆";
              }
          }
          ?></p>
          <p><?php echo $misljenje1; ?></p>
          <h3><?php echo $klijent1; ?></h3>
        </div>
        <div class="card">
          <p class="zvjezdice"><?php
          for ($i = 1; $i <= 5; $i++) {
              if ($i <= $ocjena2) {
                  echo "★";
              } else {
                  echo "☆";
              }
          }
          ?></p>
          <p><?php echo $misljenje2; ?></p>
          <h3><?php echo $klijent2; ?></h3>
        </div>
        <div class="card">
          <p class="zvjezdice"><?php
          for ($i = 1; $i <= 5; $i++) {
              if ($i <= $ocjena3) {
                  echo "★";
              } else {
                  echo "☆";
              }
          }
          ?></p>
          <p><?php echo $misljenje3; ?></p>
          <h3><?php echo $klijent3; ?></h3>
        </div>
      </div>
    </div>
  </section>

  <section class="section-dark">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Zašto SigurnoIT</span>
        <h2>Sigurnost objašnjena jeziku kojim govorite</h2>
      </div>
      <div class="value-list grid grid-2">
        <div class="value-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.5 L11 15 L16 9.5"/></svg>
          <div>
            <h3>Jasni izvještaji, bez žargona</h3>
            <p>Svaki nalaz objašnjavamo razumljivim jezikom, s konkretnim preporukama koje možete odmah primijeniti.</p>
          </div>
        </div>
        <div class="value-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3 L21 7.5 V13 C21 18 17 21.5 12 23 C7 21.5 3 18 3 13 V7.5 L12 3Z"/></svg>
          <div>
            <h3>Diskrecija i povjerljivost</h3>
            <p>S vašim podacima i nalazima postupamo strogo povjerljivo, u skladu s ugovorom o povjerljivosti i GDPR-om.</p>
          </div>
        </div>
        <div class="value-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 12 h4 l2 -7 l4 14 l2 -7 h4"/></svg>
          <div>
            <h3>Praćenje nakon analize</h3>
            <p>Ne stajemo na izvještaju — provjeravamo jesu li preporuke provedene i pratimo napredak s vremenom.</p>
          </div>
        </div>
        <div class="value-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M9 9h6v6H9z"/></svg>
          <div>
            <h3>Za male i velike timove</h3>
            <p>Radimo jednako rado s malim obrtima kao i sa srednjim tvrtkama i javnim institucijama.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Novosti</span>
        <h2>Najnovije s bloga</h2>
        <p>Redovito pišemo o aktualnim prijetnjama i praktičnim savjetima za zaštitu vaše tvrtke.</p>
      </div>
      <div class="grid grid-3">

        <article class="article-card">
          <div class="article-thumb">
            <svg viewBox="0 0 400 225" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="225" fill="#16233C"/><path d="M60 170 L150 90 L210 140 L340 40" stroke="#C1863C" stroke-width="4" fill="none"/><circle cx="150" cy="90" r="6" fill="#E7EBF2"/><circle cx="210" cy="140" r="6" fill="#E7EBF2"/></svg>
          </div>
          <div class="article-body">
            <span class="article-date">12. rujna 2026.</span>
            <h3>Rast broja phishing napada u 2026. godini</h3>
            <p>Analiziramo zašto su phishing napadi sve uvjerljiviji i kako prepoznati sumnjivu poruku prije klika.</p>
            <a href="clanak-1.html" class="read-more">Pročitaj više</a>
          </div>
        </article>

        <article class="article-card">
          <div class="article-thumb">
            <svg viewBox="0 0 400 225" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="225" fill="#16233C"/><rect x="150" y="80" width="100" height="80" rx="8" stroke="#E7EBF2" stroke-width="4" fill="none"/><path d="M170 80 V60 a30 30 0 0 1 60 0 V80" stroke="#C1863C" stroke-width="4" fill="none"/></svg>
          </div>
          <div class="article-body">
            <span class="article-date">28. kolovoza 2026.</span>
            <h3>Kako prepoznati ransomware prije nego što je prekasno</h3>
            <p>Rani znakovi zaraze i tri koraka koja svaka tvrtka može poduzeti odmah, bez velikog budžeta.</p>
            <a href="clanak-2.html" class="read-more">Pročitaj više</a>
          </div>
        </article>

        <article class="article-card">
          <div class="article-thumb">
            <svg viewBox="0 0 400 225" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="225" fill="#16233C"/><rect x="90" y="70" width="220" height="100" rx="6" stroke="#E7EBF2" stroke-width="4" fill="none"/><line x1="90" y1="100" x2="310" y2="100" stroke="#C1863C" stroke-width="4"/></svg>
          </div>
          <div class="article-body">
            <span class="article-date">14. kolovoza 2026.</span>
            <h3>Nova regulativa NIS2 — što znači za hrvatske tvrtke</h3>
            <p>Kratak vodič kroz obveze koje NIS2 direktiva donosi i tko je sve mora primjenjivati.</p>
            <a href="clanak-3.html" class="read-more">Pročitaj više</a>
          </div>
        </article>

      </div>
      <p style="margin-top:36px;"><a href="novosti.html" class="btn btn-outline-dark">Svi članci</a></p>
    </div>
  </section>

  <section class="cta-band">
    <div class="container">
      <h2>Provjerimo koliko je vaš sustav siguran</h2>
      <p style="max-width:60ch; margin:0 auto 24px; color:#3A2A16;">Prvi razgovor je besplatan — recite nam s čime se nosite i predložit ćemo sljedeći korak.</p>
      <a href="kontakt.html" class="btn btn-primary">Kontaktirajte nas</a>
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
