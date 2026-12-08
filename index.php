<?php
session_start();
require_once 'config_ligue.php';

$prochaine_course = [
    "grand_prix" => "Grand Prix de Spa-Francorchamps",
    "circuit" => "Circuit de Spa-Francorchamps, Belgique",
    "date" => "Dimanche 20 Décembre 2026",
    "heure" => "20:30 (CET)",
    "jeu" => JEU_PRINCIPAL
]
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil — <?= NOM_LIGUE ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: <?= COULEUR_SECONDAIRE ?>; color: #f1f1f1; line-height: 1.6; }
        
        header { background: #111118; border-bottom: 2px solid <?= COULEUR_PRIMAIRE ?>; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logo-area { font-size: 20px; font-weight: bold; color: white; text-transform: uppercase; letter-spacing: 1px; }
        .logo-area span { color: <?= COULEUR_PRIMAIRE ?>; }
        nav a { color: #aaa; text-decoration: none; margin-left: 20px; font-weight: 600; transition: color 0.2s; }
        nav a:hover, nav a.active { color: white; }

        .hero { background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.85)), #1a1a28; padding: 60px 20px; text-align: center; border-bottom: 4px solid <?= COULEUR_PRIMAIRE ?>; }
        .next-race-badge { background: <?= COULEUR_PRIMAIRE ?>; color: white; padding: 6px 14px; font-size: 12px; font-weight: bold; text-transform: uppercase; border-radius: 4px; display: inline-block; margin-bottom: 15px; }
        .hero h1 { font-size: 36px; margin-bottom: 10px; text-transform: uppercase; }
        .hero p.race-details { font-size: 18px; color: #ccc; margin-bottom: 25px; }
        
        .countdown-box { display: flex; justify-content: center; gap: 15px; margin-bottom: 30px; }
        .time-block { background: rgba(255, 255, 255, 0.08); padding: 10px 15px; border-radius: 6px; min-width: 75px; border: 1px solid rgba(255,255,255,0.15); }
        .time-block span { display: block; font-size: 22px; font-weight: bold; color: white; }
        .time-block label { font-size: 11px; color: #aaa; text-transform: uppercase; }

        .btn { background: <?= COULEUR_PRIMAIRE ?>; color: white; padding: 12px 25px; text-decoration: none; font-weight: bold; border-radius: 5px; text-transform: uppercase; display: inline-block; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.85; }
        .btn-discord { background: #5865F2; }

        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .card-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px; }
        .card { background: #1f1f2e; padding: 25px; border-radius: 8px; border-left: 4px solid <?= COULEUR_PRIMAIRE ?>; }
        .card h3 { margin-bottom: 10px; color: white; }
        .card p { color: #aaa; font-size: 14px; }

        footer { text-align: center; padding: 30px; color: #777; font-size: 13px; border-top: 1px solid #222; margin-top: 60px; }
        footer a { color: #555; text-decoration: none; }
    </style>
</head>
<body>

    <header>
        <div class="logo-area"><?= NOM_LIGUE ?> <span>HUB</span></div>
        <nav>
            <a href="index.php" class="active">Accueil</a>
            <a href="calendar.php">Calendrier</a>
            <a href="standings.php">Classement</a>
        </nav>
    </header>

    <section class="hero">
        <div class="next-race-badge">Prochaine Manche</div>
        <h1><?= $prochaine_course["grand_prix"] ?></h1>
        <p class="race-details"><?= $prochaine_course["circuit"] ?> &bull; <?= $prochaine_course["date"] ?> à <?= $prochaine_course["heure"] ?></p>
        
        <div class="countdown-box">
            <div class="time-block"><span id="days">--</span><label>Jours</label></div>
            <div class="time-block"><span id="hours">--</span><label>Heures</label></div>
            <div class="time-block"><span id="minutes">--</span><label>Minutes</label></div>
            <div class="time-block"><span id="seconds">--</span><label>Secondes</label></div>
        </div>

        <a href="<?= DISCORD_INVITE ?>" target="_blank" class="btn btn-discord">Rejoindre le Discord / S'inscrire</a>
    </section>

    <div class="container">
        <h2>Bienvenue sur <?= NOM_LIGUE ?></h2>
        <p style="color: #aaa; margin-top: 5px;">La plateforme officielle de gestion de championnats et de commissaires de course.</p>

        <div class="card-grid">
            <div class="card">
                <h3>Règlement & Esprit Fair-Play</h3>
                <p>Ici, la lutte en piste est intense mais propre. Notre système de direction de course (FIA) garantit des sanctions justes et transparentes après chaque manche.</p>
            </div>
            <div class="card">
                <h3>Suivi en direct des classements</h3>
                <p>Retrouvez les temps au tour, les points attribués et l'évolution de chaque pilote mis à jour automatiquement après chaque course.</p>
            </div>
        </div>
    </div>

    <footer>
        &copy; 2026 <?= NOM_LIGUE ?> &bull; Propulsé par StewardDesk &bull; <a href="admin.php">Accès Commissaires</a>
    </footer>

    <script>
        const countDownDate = new Date("December 20, 2026 20:30:00").getTime();

        const x = setInterval(function() {
            const now = new Date().getTime();
            const distance = countDownDate - now;

            if (distance < 0) {
                clearInterval(x);
                document.querySelector(".countdown-box").innerHTML = "<h3 style='color: #2ecc71;'>La course est en cours ou terminée !</h3>";
                return;
            }

            document.getElementById("days").innerText = Math.floor(distance / (1000 * 60 * 60 * 24));
            document.getElementById("hours").innerText = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            document.getElementById("minutes").innerText = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            document.getElementById("seconds").innerText = Math.floor((distance % (1000 * 60)) / 1000);
        }, 1000);
    </script>
</body>
</html>