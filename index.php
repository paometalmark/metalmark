<?php
/**
 * Clichy Conduite — page d'attente (site en construction)
 * PHP 8.0
 *
 * Le compte à rebours pointe vers une date de lancement FIXE
 * (aujourd'hui + 3 mois au moment de la création de cette page).
 * Pour changer la date de lancement, modifie uniquement la ligne LAUNCH_DATE.
 */

declare(strict_types=1);

const LAUNCH_DATE = '2026-11-28 00:00:00'; // aujourd'hui (28/08/2026) + 3 mois

$timezone   = new DateTimeZone('Europe/Paris');
$now        = new DateTime('now', $timezone);
$launch     = new DateTime(LAUNCH_DATE, $timezone);
$diff       = $now < $launch ? $now->diff($launch) : null;
$joursRestants = $diff !== null ? (int) $diff->days : 0;
$siteEstEnLigne = $diff === null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Clichy Conduite — À vous de conduire</title>
<style>
  :root{
    --red: #a5123a;
    --red-dark: #7c0e2c;
    --black: #14151a;
    --black-soft: #1c1d24;
    --offwhite: #f6f5f3;
    --muted: #6b6f76;
  }
  *{box-sizing:border-box;}
  html,body{margin:0;padding:0;}
  body{
    font-family: "Segoe UI", Arial, Helvetica, sans-serif;
    background: var(--offwhite);
    color: var(--black);
  }
  a{color:inherit;text-decoration:none;}

  /* ---------- Header ---------- */
  header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:16px 40px;
    background:#fff;
    border-bottom:1px solid #eee;
    flex-wrap:wrap;
    gap:16px;
  }
  .brand{display:flex;align-items:center;gap:14px;}
  .brand-mark{
    width:56px;height:56px;border-radius:50%;
    background: var(--black);
    display:flex;align-items:center;justify-content:center;
    color:#fff;font-weight:800;font-size:1.3rem;letter-spacing:1px;
    border:3px solid var(--red);
    flex-shrink:0;
  }
  .brand-text .name{
    font-size:1.5rem;font-weight:800;letter-spacing:0.5px;
  }
  .brand-text .name .conduite{color:var(--black);}
  .brand-text .name .clichy{color:var(--red);}
  .brand-text .tagline{
    font-size:0.72rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;
  }
  .brand-text .tagline b{color:var(--red);}

  /* Onglets volontairement non-cliquables : le site n'est pas encore en ligne */
  nav.onglets{display:flex;gap:28px;flex-wrap:wrap;}
  nav.onglets span{
    font-size:0.82rem;font-weight:700;letter-spacing:0.5px;
    color:#b9bcc2;
    cursor:not-allowed;
    user-select:none;
    position:relative;
    pointer-events:none; /* onglets désactivés : le site est en construction */
  }
  nav.onglets span.actif{color:var(--red);}
  nav.onglets span.actif::after{
    content:"";position:absolute;left:0;right:0;bottom:-6px;height:2px;background:var(--red);
  }

  /* ---------- Hero ---------- */
  .hero{
    position:relative;
    min-height:560px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:60px 24px;
    background: linear-gradient(180deg, rgba(20,21,26,.78) 0%, rgba(20,21,26,.45) 55%, rgba(20,21,26,.85) 100%), url('hero-crop.jpg');
    background-size:cover;
    background-position:center bottom;
    background-repeat:no-repeat;
  }
  .hero-inner{max-width:720px;color:#fff;}
  .hero h1{
    font-size:3rem;
    line-height:1.1;
    margin:0 0 6px;
    font-weight:800;
    text-transform:uppercase;
  }
  .hero h1 .accent{color:var(--red);}
  .hero .divider{
    display:flex;align-items:center;justify-content:center;gap:10px;
    margin:14px 0;color:var(--red);
  }
  .hero .divider .line{width:70px;height:2px;background:var(--red);}
  .hero p.sub{
    font-size:1.05rem;color:#e7e7ea;line-height:1.6;margin:0;
  }

  /* ---------- Panels overlapping hero ---------- */
  .panels{
    max-width:1300px;margin:-90px auto 0;padding:0 24px 40px;
    display:grid;
    grid-template-columns: 300px 1fr 300px;
    gap:24px;
    position:relative;
    z-index:2;
  }
  @media (max-width: 980px){
    .panels{grid-template-columns:1fr;margin-top:20px;}
  }

  .card-dark{
    background:var(--black-soft);
    border-radius:14px;
    overflow:hidden;
    color:#fff;
    box-shadow:0 20px 40px rgba(0,0,0,.25);
  }
  .card-dark .card-head{
    background:var(--red);
    padding:18px 20px;
    display:flex;align-items:center;gap:12px;
    font-weight:800;text-transform:uppercase;font-size:0.95rem;line-height:1.25;
  }
  .card-dark .card-head .icon{font-size:1.4rem;}
  .feature-list{list-style:none;margin:0;padding:6px 0;}
  .feature-list li{
    display:flex;gap:14px;align-items:flex-start;
    padding:14px 20px;border-bottom:1px solid rgba(255,255,255,.06);
  }
  .feature-list li:last-child{border-bottom:none;}
  .feature-list .dot{
    width:34px;height:34px;border-radius:50%;background:var(--red);
    display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1rem;
  }
  .feature-list .txt b{display:block;font-size:0.85rem;}
  .feature-list .txt span{display:block;font-size:0.72rem;color:#b9bcc2;}

  .promo{padding:22px 20px 26px;text-align:center;}
  .promo .pct{font-size:2.6rem;font-weight:800;color:#fff;}
  .promo .desc{font-size:0.8rem;color:#d8d8db;margin-top:4px;}
  .promo .cond{font-size:0.65rem;color:#8a8d94;margin-top:10px;}

  /* ---------- Countdown ---------- */
  .countdown-card{
    background:var(--black-soft);
    border-radius:14px;
    color:#fff;
    padding:22px;
    box-shadow:0 20px 40px rgba(0,0,0,.25);
    text-align:center;
  }
  .countdown-card .cone{font-size:1.8rem;}
  .countdown-card h3{
    margin:8px 0 2px;font-size:1rem;text-transform:uppercase;letter-spacing:.5px;
  }
  .countdown-card h3 .en-cours{color:var(--red);display:block;}
  .countdown-card .lead{font-size:0.8rem;color:#c7c9cf;margin:10px 0 16px;}
  .jday{
    font-size:2.6rem;font-weight:800;color:var(--red);line-height:1;
  }
  .jday small{display:block;font-size:0.7rem;color:#c7c9cf;font-weight:600;letter-spacing:1px;margin-top:4px;}

  .timer{
    display:flex;gap:8px;justify-content:center;margin-top:16px;
  }
  .timer .unit{
    background:rgba(255,255,255,.06);
    border-radius:8px;
    padding:8px 6px;
    min-width:56px;
  }
  .timer .unit b{display:block;font-size:1.2rem;}
  .timer .unit span{display:block;font-size:0.6rem;color:#b9bcc2;text-transform:uppercase;margin-top:2px;}

  .progress{
    margin-top:18px;height:6px;border-radius:4px;background:rgba(255,255,255,.1);overflow:hidden;
  }
  .progress > div{height:100%;background:var(--red);}

  /* ---------- Bottom features ---------- */
  .features-bar{
    max-width:1300px;margin:8px auto 0;padding:0 24px;
    display:grid;grid-template-columns:repeat(4,1fr);gap:0;
    background:#fff;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.06);
  }
  @media (max-width:820px){.features-bar{grid-template-columns:1fr 1fr;}}
  .features-bar .f{
    padding:22px;display:flex;gap:12px;align-items:flex-start;
    border-right:1px solid #eee;
  }
  .features-bar .f:last-child{border-right:none;}
  .features-bar .f .ic{color:var(--red);font-size:1.3rem;}
  .features-bar .f b{display:block;font-size:0.82rem;}
  .features-bar .f span{display:block;font-size:0.72rem;color:var(--muted);}

  /* ---------- Footer ---------- */
  footer{
    margin-top:32px;background:var(--black);color:#fff;
    padding:22px 40px;display:flex;flex-wrap:wrap;gap:20px;
    justify-content:center;align-items:center;font-size:0.85rem;
  }
  footer .item{display:flex;align-items:center;gap:10px;}
  footer .ic{
    width:34px;height:34px;border-radius:50%;background:var(--red);
    display:flex;align-items:center;justify-content:center;
  }
  footer .sep{width:1px;height:22px;background:rgba(255,255,255,.15);}
  @media (max-width:700px){footer .sep{display:none;}}
</style>
</head>
<body>

<header>
  <div class="brand">
    <div class="brand-mark">CC</div>
    <div class="brand-text">
      <div class="name"><span class="clichy">Clichy</span> <span class="conduite">Conduite</span></div>
      <div class="tagline"><b>À vous</b> de conduire.</div>
    </div>
  </div>
  <!-- Onglets désactivés intentionnellement : le site est en construction -->
  <nav class="onglets" aria-disabled="true">
    <span class="actif">Accueil</span>
    <span>Formations</span>
    <span>Tarifs</span>
    <span>À propos</span>
    <span>Contact</span>
  </nav>
</header>

<section class="hero">
  <div class="hero-inner">
    <h1><span class="accent">À vous</span><br>de conduire.</h1>
    <div class="divider"><span class="line"></span>🛞<span class="line"></span></div>
    <p class="sub">Bien plus qu'une auto-école, un vrai accompagnement vers la réussite.</p>
  </div>
</section>

<div class="panels">

  <div class="card-dark">
    <div class="card-head"><span class="icon">🏆</span> Un taux élevé<br>de réussite</div>
    <ul class="feature-list">
      <li><div class="dot">🎓</div><div class="txt"><b>Formations tous permis</b><span>Auto · Moto · Scooter</span></div></li>
      <li><div class="dot">📅</div><div class="txt"><b>Horaires flexibles</b><span>Adaptés à vous</span></div></li>
      <li><div class="dot">🧑‍🏫</div><div class="txt"><b>Accompagnement personnalisé</b><span>À chaque étape</span></div></li>
      <li><div class="dot">🎧</div><div class="txt"><b>Équipe à l'écoute</b><span>Et expérimentée</span></div></li>
    </ul>
  </div>

  <div></div>

  <div style="display:flex;flex-direction:column;gap:24px;">
    <div class="card-dark promo">
      <div class="card-head" style="justify-content:center;">Offre promotionnelle</div>
      <div class="pct">-10%</div>
      <div class="desc">sur votre forfait*</div>
      <div class="cond">* Voir conditions en agence.</div>
    </div>

    <div class="countdown-card">
      <div class="cone">🚧</div>
      <h3>Site web<span class="en-cours">en cours de construction</span></h3>

      <?php if ($siteEstEnLigne): ?>
        <p class="lead">Le site est désormais en ligne. Merci de votre patience !</p>
      <?php else: ?>
        <div class="jday">J-<?= $joursRestants ?><small>avant la mise en ligne</small></div>
        <p class="lead">Le site sera créé le <?= $launch->format('d/m/Y') ?></p>

        <div class="timer" id="timer">
          <div class="unit"><b id="t-jours">--</b><span>jours</span></div>
          <div class="unit"><b id="t-heures">--</b><span>heures</span></div>
          <div class="unit"><b id="t-min">--</b><span>min</span></div>
          <div class="unit"><b id="t-sec">--</b><span>sec</span></div>
        </div>

        <div class="progress"><div style="width:<?= max(0, min(100, 100 - ($joursRestants / 90 * 100))) ?>%"></div></div>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="features-bar">
  <div class="f"><span class="ic">🛡️</span><div><b>Pédagogie de qualité</b><span>Apprenez en confiance</span></div></div>
  <div class="f"><span class="ic">🎖️</span><div><b>Taux de réussite élevé</b><span>Notre priorité, votre réussite</span></div></div>
  <div class="f"><span class="ic">🛞</span><div><b>Conduite responsable</b><span>Pour une route plus sûre</span></div></div>
  <div class="f"><span class="ic">🏷️</span><div><b>Tarifs compétitifs</b><span>Des formules adaptées à tous</span></div></div>
</div>

<footer>
  <div class="item"><span class="ic">📞</span> 09 70 99 35 80</div>
  <div class="sep"></div>
  <div class="item"><span class="ic">✉️</span> autoecoleclichy93@hotmail.com</div>
  <div class="sep"></div>
  <div class="item"><span class="ic">🌐</span> www.clichy-conduite.fr</div>
</footer>

<?php if (!$siteEstEnLigne): ?>
<script>
  // La date cible vient du PHP pour rester cohérente avec le J- affiché côté serveur.
  const cible = new Date("<?= $launch->format(DateTime::ATOM) ?>").getTime();

  function tick(){
    const maintenant = new Date().getTime();
    const restant = cible - maintenant;
    if (restant <= 0){
      document.getElementById('timer').innerHTML = '<div class="unit"><b>🎉</b><span>en ligne</span></div>';
      return;
    }
    const j = Math.floor(restant / (1000*60*60*24));
    const h = Math.floor((restant % (1000*60*60*24)) / (1000*60*60));
    const m = Math.floor((restant % (1000*60*60)) / (1000*60));
    const s = Math.floor((restant % (1000*60)) / 1000);
    document.getElementById('t-jours').textContent  = String(j).padStart(2,'0');
    document.getElementById('t-heures').textContent = String(h).padStart(2,'0');
    document.getElementById('t-min').textContent    = String(m).padStart(2,'0');
    document.getElementById('t-sec').textContent    = String(s).padStart(2,'0');
  }
  tick();
  setInterval(tick, 1000);
</script>
<?php endif; ?>

</body>
</html>
