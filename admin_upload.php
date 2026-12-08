<?php
session_start();
require_once 'config_ligue.php';

$classement = [];$erreur_db = "";

try {
    \$pdo = getDBConnection();

    \$sql = "
        SELECT 
            nom_pilote, 
            voiture,
            COUNT(id) as courses_disputees,
            MIN(position) as meilleure_position,
            SUM(penalite_ms) / 1000 as total_penalites_sec,
            SUM(
                CASE 
                    WHEN position = 1 THEN 25
                    WHEN position = 2 THEN 18
                    WHEN position = 3 THEN 15
                    WHEN position = 4 THEN 12
                    WHEN position = 5 THEN 10
                    WHEN position = 6 THEN 8
                    WHEN position = 7 THEN 6
                    WHEN position = 8 THEN 4
                    WHEN position = 9 THEN 2
                    WHEN position = 10 THEN 1
                    ELSE 0
                END
            ) as points_totaux
        FROM resultats_courses
        GROUP BY nom_pilote, voiture
        ORDER BY points_totaux DESC, meilleure_position ASC;
    ";

    \$classement = $pdo->query($sql)->fetchAll();

} catch (PDOException $e) {$erreur_db = "Impossible de se connecter à la base de données Neon (vérifie config_ligue.php ou active pdo_pgsql dans Wamp64).";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classement Pilotes — <?= NOM_LIGUE ?></title>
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

        .table-container { background: #1f1f2e; border-radius: 8px; overflow: hidden; border: 1px solid #2a2a3f; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #15151e; color: #aaa; font-size: 12px; text-transform: uppercase; padding: 15px 20px; letter-spacing: 0.5px; }
        td { padding: 15px 20px; border-top: 1px solid #2a2a3f; font-size: 15px; }
        tr:hover td { background: rgba(255, 255, 255, 0.02); }

        .pos-1 { font-weight: bold; color: #f1c40f; }
        .pos-2 { font-weight: bold; color: #bdc3c7; }
        .pos-3 { font-weight: bold; color: #e67e22; }

        .badge-points { background: <?= COULEUR_PRIMAIRE ?>; color: white; padding: 5px 10px; border-radius: 4px; font-weight: bold; font-size: 14px; }
        .badge-pen { background: rgba(230, 126, 34, 0.2); color: #e67e22; border: 1px solid #e67e22; padding: 2px 6px; border-radius: 4px; font-size: 11px; margin-left: 8px; }
        .alert-box { background: rgba(231, 76, 60, 0.1); border: 1px solid #e74c3c; color: #e74c3c; padding: 15px; border-radius: 6px; margin-bottom: 20px; }

        footer { text-align: center; padding: 30px; color: #777; font-size: 13px; border-top: 1px solid #222; margin-top: 60px; }
        footer a { color: #555; text-decoration: none; }
    </style>
</head>
<body>

    <header>
        <div class="logo-area"><?= NOM_LIGUE ?> <span>HUB</span></div>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="calendar.php">Calendrier</a>
            <a href="standings.php" class="active">Classement</a>
        </nav>
    </header>

    <div class="container">
        <h1>Classement Pilotes</h1>
        <p class="subtitle">Championnat officiel <?= JEU_PRINCIPAL ?> &bull; Barème F1 (25-18-15...)</p>

        <?php if (!empty(\$erreur_db)): ?>
            <div class="alert-box">
                <?= \$erreur_db ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">Pos</th>
                        <th>Pilote</th>
                        <th>Voiture</th>
                        <th style="text-align: center;">Courses</th>
                        <th style="text-align: right;">Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty(\$classement)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #777; padding: 30px;">Aucun résultat enregistré pour le moment. Utilise <a href="admin.php" style="color: <?= COULEUR_PRIMAIRE ?>;">admin.php</a> pour importer un fichier JSON.</td>
                        </tr>
                    <?php else: ?>
                        <?php \$position = 1; foreach ($classement as$pilote): ?>
                            <tr>
                                <td class="<?= \$position <= 3 ? 'pos-' . $position : '' ?>">#<?= $position ?></td>
                                <td>
                                    <strong><?= htmlspecialchars(\$pilote['nom_pilote']) ?></strong>
                                    <?php if (\$pilote['total_penalites_sec'] > 0): ?>
                                        <span class="badge-pen">+<?= (int)\$pilote['total_penalites_sec'] ?>s FIA</span>
                                    <?php endif; ?>
                                </td>
                                <td style="color: #aaa; font-size: 13px;"><?= htmlspecialchars(\$pilote['voiture']) ?></td>
                                <td style="text-align: center; color: #aaa;"><?= \$pilote['courses_disputees'] ?></td>
                                <td style="text-align: right;"><span class="badge-points"><?= \$pilote['points_totaux'] ?> pts</span></td>
                            </tr>
                        <?php \$position++; endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        &copy; 2026 <?= NOM_LIGUE ?> &bull; Propulsé par StewardDesk &bull; <a href="admin.php">Accès Commissaires</a>
    </footer>

</body>
</html>