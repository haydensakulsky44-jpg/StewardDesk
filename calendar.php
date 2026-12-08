<?php
session_start();
require_once 'config_ligue.php';

\$calendrier = [
    [
        "manche" => 1,
        "grand_prix" => "Grand Prix de Monza",
        "circuit" => "Autodromo Nazionale Monza, Italie",
        "date" => "Dimanche 6 Décembre 2026",
        "statut" => "Terminé",
        "lien" => "standings.php"
    ],
    [
        "manche" => 2,
        "grand_prix" => "Grand Prix de Spa-Francorchamps",
        "circuit" => "Circuit de Spa-Francorchamps, Belgique",
        "date" => "Dimanche 20 Décembre 2026",
        "statut" => "Prochaine",
        "lien" => "#"
    ],
    [
        "manche" => 3,
        "grand_prix" => "Grand Prix de Silverstone",
        "circuit" => "Silverstone Circuit, Royaume-Uni",
        "date" => "Dimanche 10 Janvier 2027",
        "statut" => "À venir",
        "lien" => "#"
    ],
    [
        "manche" => 4,
        "grand_prix" => "Grand Prix du Nürburgring",
        "circuit" => "Nürburgring GP, Allemagne",
        "date" => "Dimanche 24 Janvier 2027",
        "statut" => "À venir",
        "lien" => "#"
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier — <?= NOM_LIGUE ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: <?= COULEUR_SECONDAIRE ?>; color: #f1f1f1; line-height: 1.6; }
        
        header { background: #111118; border-bottom: 2px solid <?= COULEUR_PRIMAIRE ?>; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logo-area { font-size: 20px; font-weight: bold; color: white; text-transform: uppercase; letter-spacing: 1px; }
        .logo-area span { color: <?= COULEUR_PRIMAIRE ?>; }
        nav a { color: #aaa; text-decoration: none; margin-left: 20px; font-weight: 600; transition: color 0.2s; }
        nav a:hover, nav a.active { color: white; }

        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        h1 { margin-bottom: 10px; text-transform: uppercase; font-size: 28px; }
        .subtitle { color: #aaa; margin-bottom: 30px; }

        .race-list { display: flex; flex-direction: column; gap: 15px; }
        .race-card { background: #1f1f2e; border-radius: 8px; padding: 20px 25px; display: flex; justify-content: space-between; align-items: center; border-left: 5px solid #444; transition: transform 0.2s; }
        .race-card.next { border-left-color: <?= COULEUR_PRIMAIRE ?>; background: #252538; }
        .race-card:hover { transform: translateX(4px); }

        .race-info h3 { font-size: 18px; color: white; margin-bottom: 4px; }
        .race-info p { font-size: 14px; color: #aaa; }
        .race-date { font-weight: bold; color: #ddd; font-size: 14px; margin-top: 6px; display: inline-block; }

        .badge { padding: 6px 12px; font-size: 11px; font-weight: bold; text-transform: uppercase; border-radius: 4px; display: inline-block; }
        .badge.termine { background: #27ae60; color: white; }
        .badge.prochaine { background: <?= COULEUR_PRIMAIRE ?>; color: white; }
        .badge.avenir { background: #444; color: #bbb; }

        .btn-details { background: rgba(255,255,255,0.1); color: white; padding: 8px 14px; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: bold; }
        .btn-details:hover { background: rgba(255,255,255,0.2); }

        footer { text-align: center; padding: 30px; color