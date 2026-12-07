<?php
const PDV = 0.25;
const POPUST_CLANOVI = 0.15;
const CIJENA_ODRZAVANJA = 12;
const POPUST_ODRZAVANJE = 0.10;
const PRAG_POPUSTA = 20;

$usluga1 = "Procjena rizika";
$cijena1 = 450;
$opis1 = "Pregledavamo sustave, podatke i procese i procjenjujemo gdje su najveći rizici za tvrtku.";

$usluga2 = "Sigurnosna analiza";
$cijena2 = 1280;
$opis2 = "Detaljno testiramo web stranicu, mrežu i aplikacije te tražimo ranjivosti prije napadača.";

$usluga3 = "Edukacija zaposlenika";
$cijena3 = 300;
$opis3 = "Radionica na kojoj zaposlenici uče prepoznati phishing i druge oblike socijalnog inženjeringa.";

$pdv1 = $cijena1 * PDV;
$ukupno1 = $cijena1 + $pdv1;
$clanovi1 = round($ukupno1 * (1 - POPUST_CLANOVI));

$pdv2 = $cijena2 * PDV;
$ukupno2 = $cijena2 + $pdv2;
$clanovi2 = round($ukupno2 * (1 - POPUST_CLANOVI));

$pdv3 = $cijena3 * PDV;
$ukupno3 = $cijena3 + $pdv3;
$clanovi3 = round($ukupno3 * (1 - POPUST_CLANOVI));
?>
<!DOCTYPE html>
<!-- TSD-4RT  22.09.2026. -->
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Usluge i cijene — SigurnoIT</title>
<meta name="description" content="Pregled usluga SigurnoIT-a: analiza sigurnosti weba, penetracijsko testiranje, edukacija zaposlenika i savjetovanje, s cjenikom edukacija.">
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 40 40%22><path d=%22M20 3 L34 8.5 V19 C34 27.5 28 33.5 20 37 C12 33.5 6 27.5 6 19 V8.5 L20 3Z%22 fill=%22%2316233C%22 stroke=%22%23C1863C%22 stroke-width=%222.4%22/></svg>">
<link rel="stylesheet" href="css/style.css">
</head>
<body data-page="usluge">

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
      <span class="hero-eyebrow">Usluge</span>
      <h1 style="max-width: 22ch;">Jasne usluge, bez sitnog tiska.</h1>
      <p class="lede" style="max-width: 62ch;">Svaka usluga završava konkretnim izvještajem i preporukama koje vaš tim odmah može primijeniti — bez tehničkog žargona.</p>
    </div>
  </section>

  <section class="section-light">
    <div class="container">

      <div class="service-detail">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10.5" cy="10.5" r="6.5"/><line x1="15.3" y1="15.3" x2="20.5" y2="20.5" stroke-linecap="round"/></svg>
        <div>
          <h3>Analiza sigurnosti weba</h3>
          <p>Detaljno pregledavamo vašu web stranicu ili aplikaciju kako bismo pronašli ranjivosti prije nego što ih iskoristi netko drugi.</p>
          <ul>
            <li>Provjera poznatih ranjivosti i pogrešnih postavki</li>
            <li>Testiranje formi, prijave i obrade podataka korisnika</li>
            <li>Pisani izvještaj s prioritetima i preporukama za popravak</li>
          </ul>
        </div>
      </div>

      <div class="service-detail">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3 L21 7.5 V13 C21 18 17 21.5 12 23 C7 21.5 3 18 3 13 V7.5 L12 3Z"/><path d="M8.5 12.5 L11 15 L16 9.5"/></svg>
        <div>
          <h3>Penetracijsko testiranje</h3>
          <p>Simuliramo stvarni cyber napad na vaš sustav — mrežu, aplikaciju ili infrastrukturu — kako bismo utvrdili koliko je stvarno otporan.</p>
          <ul>
            <li>Testiranje izvana (kao vanjski napadač) i iznutra</li>
            <li>Provjera je li moguć neovlašten pristup podacima</li>
            <li>Izvještaj s dokazom koncepta za svaku pronađenu ranjivost</li>
          </ul>
        </div>
      </div>

      <div class="service-detail">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 6.5 L12 3 L20 6.5 L12 10 L4 6.5Z"/><path d="M7 8.5 V14 C7 16 9 18 12 18 C15 18 17 16 17 14 V8.5"/><line x1="20" y1="6.5" x2="20" y2="13"/></svg>
        <div>
          <h3>Edukacija zaposlenika o informacijskoj sigurnosti</h3>
          <p>Educiramo vaš tim da prepozna phishing poruke, sumnjive pozive i druge oblike socijalnog inženjeringa — najčešći uzrok sigurnosnih incidenata.</p>
          <ul>
            <li>Interaktivne radionice prilagođene razini znanja polaznika</li>
            <li>Simulacije phishing napada s naknadnom analizom</li>
            <li>Materijali za samostalno učenje nakon radionice</li>
          </ul>
        </div>
      </div>

      <div class="service-detail">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M9 9h6v6H9z"/></svg>
        <div>
          <h3>Savjetovanje i usklađenost (GDPR, NIS2)</h3>
          <p>Pomažemo pri izradi sigurnosnih politika i usklađivanju poslovanja s GDPR-om i regulativom NIS2.</p>
          <ul>
            <li>Pregled postojećih internih politika i procedura</li>
            <li>Izrada plana za usklađivanje s rokovima i prioritetima</li>
            <li>Podrška pri komunikaciji s nadzornim tijelima</li>
          </ul>
        </div>
      </div>

      <div class="service-detail">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 12 h4 l2 -7 l4 14 l2 -7 h4"/></svg>
        <div>
          <h3>Odgovor na sigurnosni incident</h3>
          <p>Ako sumnjate da je došlo do napada ili curenja podataka, pomažemo obuzdati štetu i istražiti što se dogodilo.</p>
          <ul>
            <li>Hitna procjena razmjera i uzroka incidenta</li>
            <li>Preporuke za zaustavljanje daljnje štete</li>
            <li>Izvještaj o incidentu za interne i regulatorne potrebe</li>
          </ul>
        </div>
      </div>

    </div>
  </section>

  <section class="section-alt">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Cjenik</span>
        <h2>Cijene usluga s PDV-om</h2>
        <p>Cijene osnovnih usluga s izračunatim PDV-om od <?php echo PDV * 100; ?> %.</p>
      </div>

      <div class="price-table-wrap">
        <table class="price-table">
          <thead>
            <tr>
              <th scope="col">Usluga</th>
              <th scope="col">Bez PDV-a</th>
              <th scope="col">PDV</th>
              <th scope="col">Ukupno</th>
              <th scope="col">Za članove (−15 %)</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <?php echo $usluga1; ?>
                <?php if ($cijena1 < 500) { echo '<span class="oznaka-povoljno">Povoljno</span>'; } ?>
                <br><small><?php echo mb_substr($opis1, 0, 40) . "…"; ?></small>
                <?php if ($ukupno1 > 1000) { echo "<br><small>Moguće plaćanje u 3 rate po " . number_format(round($ukupno1 / 3, 2), 2, ",", ".") . " €</small>"; } ?>
              </td>
              <td class="price"><?php echo number_format($cijena1, 2, ",", "."); ?> €</td>
              <td class="price"><?php echo number_format($pdv1, 2, ",", "."); ?> €</td>
              <td class="price"><?php echo number_format($ukupno1, 2, ",", "."); ?> €</td>
              <td class="price"><?php echo number_format($clanovi1, 2, ",", "."); ?> €</td>
            </tr>
            <tr>
              <td>
                <?php echo $usluga2; ?>
                <?php if ($cijena2 < 500) { echo '<span class="oznaka-povoljno">Povoljno</span>'; } ?>
                <br><small><?php echo mb_substr($opis2, 0, 40) . "…"; ?></small>
                <?php if ($ukupno2 > 1000) { echo "<br><small>Moguće plaćanje u 3 rate po " . number_format(round($ukupno2 / 3, 2), 2, ",", ".") . " €</small>"; } ?>
              </td>
              <td class="price"><?php echo number_format($cijena2, 2, ",", "."); ?> €</td>
              <td class="price"><?php echo number_format($pdv2, 2, ",", "."); ?> €</td>
              <td class="price"><?php echo number_format($ukupno2, 2, ",", "."); ?> €</td>
              <td class="price"><?php echo number_format($clanovi2, 2, ",", "."); ?> €</td>
            </tr>
            <tr>
              <td>
                <?php echo $usluga3; ?>
                <?php if ($cijena3 < 500) { echo '<span class="oznaka-povoljno">Povoljno</span>'; } ?>
                <br><small><?php echo mb_substr($opis3, 0, 40) . "…"; ?></small>
                <?php if ($ukupno3 > 1000) { echo "<br><small>Moguće plaćanje u 3 rate po " . number_format(round($ukupno3 / 3, 2), 2, ",", ".") . " €</small>"; } ?>
              </td>
              <td class="price"><?php echo number_format($cijena3, 2, ",", "."); ?> €</td>
              <td class="price"><?php echo number_format($pdv3, 2, ",", "."); ?> €</td>
              <td class="price"><?php echo number_format($ukupno3, 2, ",", "."); ?> €</td>
              <td class="price"><?php echo number_format($clanovi3, 2, ",", "."); ?> €</td>
            </tr>
          </tbody>
        </table>
      </div>
      <p class="price-note">Cijene ažurirane: <?php echo date("j. n. Y."); ?></p>
      <p class="price-note">Zbroj triju rata za uslugu <?php echo $usluga2; ?>: <?php echo number_format(round($ukupno2 / 3, 2) * 3, 2, ",", "."); ?> €</p>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Održavanje</span>
        <h2>Mjesečno održavanje računala</h2>
        <p><?php echo CIJENA_ODRZAVANJA; ?> € po računalu mjesečno. Za <?php echo PRAG_POPUSTA; ?> i više računala cijeli iznos umanjuje se za <?php echo POPUST_ODRZAVANJE * 100; ?> %.</p>
      </div>

      <div class="price-table-wrap">
        <table class="price-table">
          <thead>
            <tr>
              <th scope="col">Broj računala</th>
              <th scope="col">Mjesečno</th>
            </tr>
          </thead>
          <tbody>
            <?php
            for ($i = 5; $i <= 50; $i += 5) {
                $iznos = $i * CIJENA_ODRZAVANJA;
                $klasa = "";
                if ($i >= PRAG_POPUSTA) {
                    $iznos = $iznos * (1 - POPUST_ODRZAVANJE);
                    $klasa = "red-popust";
                }
                echo "<tr class=\"$klasa\"><td>$i</td><td class=\"price\">" . number_format($iznos, 2, ",", ".") . " €</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <section class="section-alt">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Cjenik</span>
        <h2>Cijene edukacija</h2>
        <p>Cijena edukacije ovisi o razini sadržaja i veličini grupe. Za analize weba i penetracijsko testiranje šaljemo prilagođenu ponudu nakon kratkog razgovora o opsegu.</p>
      </div>

      <div class="price-table-wrap">
        <table class="price-table">
          <caption>Cijene su izražene po satu edukacije, po grupi do 15 polaznika.</caption>
          <thead>
            <tr>
              <th scope="col">Kategorija edukacije</th>
              <th scope="col">Za koga je namijenjena</th>
              <th scope="col">Cijena po satu</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Osnovna edukacija</td>
              <td>Svi zaposlenici — prepoznavanje phishinga i osnovna higijena lozinki</td>
              <td class="price">60 €</td>
            </tr>
            <tr>
              <td>Napredna edukacija</td>
              <td>IT i tehnički timovi — sigurna konfiguracija sustava i odgovor na incidente</td>
              <td class="price">90 €</td>
            </tr>
            <tr>
              <td>Edukacija za rukovodstvo</td>
              <td>Uprava i voditelji — rizici, odgovornost i donošenje odluka u krizi</td>
              <td class="price">120 €</td>
            </tr>
            <tr>
              <td>Prilagođeni program</td>
              <td>Kombinacija tema po mjeri vaše tvrtke i industrije</td>
              <td class="price">Na upit</td>
            </tr>
          </tbody>
        </table>
      </div>
      <p class="price-note">Cijene ne uključuju PDV. Za grupe veće od 15 polaznika ili višednevne programe kontaktirajte nas radi izračuna ponude.</p>
    </div>
  </section>

  <section class="cta-band">
    <div class="container">
      <h2>Niste sigurni koja vam usluga odgovara?</h2>
      <p style="max-width:60ch; margin:0 auto 24px; color:#3A2A16;">Opišite nam svoju situaciju — predložit ćemo pravi prvi korak, bez obveze.</p>
      <a href="kontakt.html" class="btn btn-primary">Zatražite besplatni razgovor</a>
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
