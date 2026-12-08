<?php
session_start();
require_once 'config_ligue.php';

if (isset(\$_POST['login_pass'])) {
    if ($_POST['login_pass'] === ADMIN_PASSWORD) {$_SESSION['steward_logged'] = true;
    } else {
        \$login_error = "Mot de passe incorrect.";
    }
}
if (isset(\$_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

\$message = "";
\$pdo = null;

try {
    \$pdo = getDBConnection();
} catch (PDOException $e) {$message = "<div class='alert error'>Erreur de connexion Neon : " . htmlspecialchars(\$e->getMessage()) . "</div>";
}

// ACTION 1 : Import d'un fichier JSON Assetto Corsa
if (!empty($_SESSION['steward_logged']) &&$pdo && isset($_POST['action']) &&$_POST['action'] === 'upload_json') {
    $file =$_FILES['json_file'] ?? null;
    if ($file &&$file['error'] === UPLOAD_ERR_OK && pathinfo($file['name'], PATHINFO_EXTENSION) === 'json') {$data = json_decode(file_get_contents($file['tmp_name']), true);$resultats = $data['Result'] ?? $data['result'] ?? null;
        \$circuit = $data['TrackName'] ?? $data['trackName'] ?? 'Circuit Inconnu';

        if (\$resultats) {
            $stmt =$pdo->prepare("
                INSERT INTO resultats_courses (circuit, nom_pilote, guid_steam, voiture, meilleur_tour_ms, position)
                VALUES (:circuit, :nom_pilote, :guid_steam, :voiture, :meilleur_tour_ms, :position)
            ");

            \$pos = 1;
            \$count = 0;
            foreach ($resultats as$pilote) {
                $nom =$pilote['DriverName'] ?? $pilote['name'] ?? '';$guid = $pilote['DriverGuid'] ?? $pilote['guid'] ?? 'IA_SOLO';
                $voiture =$pilote['CarModel'] ?? $pilote['car'] ?? 'Inconnue';$bestLap = (int)($pilote['BestLap'] ?? $pilote['bestLap'] ?? 0);

                if (empty($nom) \vert{}\vert{}$bestLap <= 0) continue;

                \$stmt->execute([
                    ':circuit'          => \$circuit,
                    ':nom_pilote'       => \$nom,
                    ':guid_steam'       => empty($guid) ? 'IA_SOLO' :$guid,
                    ':voiture'          => \$voiture,
                    ':meilleur_tour_ms' => \$bestLap,
                    ':position'         => \$pos
                ]);
                $pos++;$count++;
            }
            \$message = "<div class='alert success'>Succès : \$count pilotes importés pour <strong>" . htmlspecialchars(\$circuit) . "</strong> !</div>";
        } else {
            \$message = "<div class='alert error'>Format JSON non reconnu.</div>";
        }
    }
}

// ACTION 2 : Application d'une pénalité FIA et recalcul des positions
if (!empty($_SESSION['steward_logged']) &&$pdo && isset($_POST['action']) &&$_POST['action'] === 'apply_penalty') {
    $id_resultat = (int)$_POST['id_resultat'];
    $penalite_sec = (int)$_POST['penalite_sec'];
    $motif = trim($_POST['motif_penalite']);
    $penalite_ms =$penalite_sec * 1000;

    $stmt =$pdo->prepare("UPDATE resultats_courses SET penalite_ms = :pen, motif_penalite = :motif WHERE id = :id");
    $stmt->execute([':pen' =>$penalite_ms, ':motif' => $motif, ':id' =>$id_resultat]);

    $stmtCircuit =$pdo->prepare("SELECT circuit FROM resultats_courses WHERE id = :id");
    $stmtCircuit->execute([':id' =>$id_resultat]);
    $circuitCible =$stmtCircuit->fetchColumn();

    if (\$circuitCible) {
        $stmtOrder =$pdo->prepare("
            SELECT id FROM resultats_courses 
            WHERE circuit = :circuit 
            ORDER BY (meilleur_tour_ms + penalite_ms) ASC
        ");
        $stmtOrder->execute([':circuit' =>$circuitCible]);
        $lignes =$stmtOrder->fetchAll();

        \$nouvellePos = 1;
        $updatePos =$pdo->prepare("UPDATE resultats_courses SET position = :pos WHERE id = :id");
        foreach ($lignes as$ligne) {
            $updatePos->execute([':pos' =>$nouvellePos, ':id' => $ligne['id']]);$nouvellePos++;
        }
    }

    \$message = "<div class='alert success'>Décision FIA enregistrée (+{\$penalite_sec}s) et classement recalculé !</div>";
}

\$derniers_resultats = [];
if (!empty($_SESSION['steward_logged']) &&$pdo) {
    $derniers_resultats =$pdo->query("
        SELECT id, circuit, position, nom_pilote, meilleur_tour_ms, penalite_ms, motif_penalite 
        FROM resultats_courses 
        ORDER BY date_import DESC, position ASC 
        LIMIT 30
    ")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>StewardDesk Admin — <?= NOM_LIGUE ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: <?= COULEUR_SECONDAIRE ?>; color: #f1f1f1; line-height: 1.6; }
        header { background: #111118; border-bottom: 2px solid <?= COULEUR_PRIMAIRE ?>; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logo-area { font-size: 20px; font-weight: bold; color: white; text-transform: uppercase; }
        .logo-area span { color: <?= COULEUR_PRIMAIRE ?>; }
        nav a { color: #aaa; text-decoration: none; margin-left: 20px; font-weight: 600; }
        nav a:hover { color: white; }

        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .panel { background: #1f1f2e; padding: 25px; border-radius: 8px; margin-bottom: 30px; border-left: 4px solid <?= COULEUR_PRIMAIRE ?>; }
        h2 { margin-bottom: 15px; font-size: 20px; text-transform: uppercase; }
        
        input, select { padding: 10px; border-radius: 5px; border: 1px solid #333; background: #15151e; color: white; font-size: 14px; }
        button { background: <?= COULEUR_PRIMAIRE ?>; color: white; border: none; padding: 10px 18px; font-weight: bold; border-radius: 5px; cursor: pointer; }
        button:hover { opacity: 0.9; }

        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; }
        .alert.success { background: rgba(46, 204, 113, 0.15); border: 1px solid #2ecc71; color: #2ecc71; }
        .alert.error { background: rgba(231, 76, 60, 0.15); border: 1px solid #e74c3c; color: #e74c3c; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th { background: #15151e; padding: 12px; text-align: left; color: #aaa; text-transform: uppercase; font-size: 12px; }
        td { padding: 12px; border-top: 1px solid #2a2a3f; }
        .pen-tag { background: #e67e22; color: white; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: bold; }
    </style>
</head>
<body>

<header>
    <div class="logo-area">StewardDesk <span>ADMIN</span></div>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="calendar.php">Calendrier</a>
        <a href="standings.php">Classement</a>
        <?php if (!empty($_SESSION['steward_logged'])): ?>
            <a href="?logout=1" style="color: #e74c3c;">Déconnexion</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">
    <?php if (empty($_SESSION['steward_logged'])): ?>
        <div class="panel" style="max-width: 400px; margin: 60px auto; text-align: center;">
            <h2>Accès Commissaires</h2>
            <?php if (!empty($login_error)) echo "<p style='color:#e74c3c; margin-bottom:10px;'>$login_error</p>"; ?>
            <form method="POST">
                <input type="password" name="login_pass" placeholder="Mot de passe admin" required style="width: 100%; margin-bottom: 15px;">
                <button type="submit" style="width: 100%;">Se connecter</button>
            </form>
        </div>
    <?php else: ?>
        <?= $message ?>

        <div class="panel">
            <h2>1. Importer un résultat de course (.json)</h2>
            <p style="color: #aaa; font-size: 14px; margin-bottom: 15px;">Compatible avec les fichiers serveurs dédiés ou <code>race_out.json</code> (mode solo IA Assetto Corsa).</p>
            <form method="POST" enctype="multipart/form-data" style="display: flex; gap: 15px; align-items: center;">
                <input type="hidden" name="action" value="upload_json">
                <input type="file" name="json_file" accept=".json" required>
                <button type="submit">Publier la course</button>
            </form>
        </div>

        <div class="panel">
            <h2>2. Direction de Course (Pénalités FIA)</h2>
            <p style="color: #aaa; font-size: 14px; margin-bottom: 15px;">Applique une pénalité de temps (en secondes) : les positions et les points du championnat seront recalculés automatiquement.</p>
            
            <table>
                <thead>
                    <tr>
                        <th>Pos</th>
                        <th>Circuit</th>
                        <th>Pilote</th>
                        <th>Chrono + Pénalité</th>
                        <th>Action FIA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($derniers_resultats)): ?>
                        <tr><td colspan="5" style="text-align:center; color:#777;">Aucune course importée.</td></tr>
                    <?php else: ?>
                        <?php foreach ($derniers_resultats as $row): ?>
                            <tr>
                                <td><strong>#<?= $row['position'] ?></strong></td>
                                <td style="color:#aaa;"><?= htmlspecialchars($row['circuit']) ?></td>
                                <td><strong><?= htmlspecialchars($row['nom_pilote']) ?></strong></td>
                                <td>
                                    <?= formatChrono($row['meilleur_tour_ms'] + $row['penalite_ms']) ?>
                                    <?php if ($row['penalite_ms'] > 0): ?>
                                        <span class="pen-tag">+<?= $row['penalite_ms']/1000 ?>s (<?= htmlspecialchars($row['motif_penalite']) ?>)</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" style="display: flex; gap: 6px;">
                                        <input type="hidden" name="action" value="apply_penalty">
                                        <input type="hidden" name="id_resultat" value="<?= $row['id'] ?>">
                                        <select name="penalite_sec">
                                            <option value="0" <?= $row['penalite_ms'] == 0 ? 'selected' : '' ?>>0s (Annuler)</option>
                                            <option value="3" <?= $row['penalite_ms'] == 3000 ? 'selected' : '' ?>>+3s</option>
                                            <option value="5" <?= $row['penalite_ms'] == 5000 ? 'selected' : '' ?>>+5s</option>
                                            <option value="10" <?= $row['penalite_ms'] == 10000 ? 'selected' : '' ?>>+10s</option>
                                            <option value="20" <?= $row['penalite_ms'] == 20000 ? 'selected' : '' ?>>+20s</option>
                                        </select>
                                        <input type="text" name="motif_penalite" placeholder="Motif (ex: Track limits)" value="<?= htmlspecialchars($row['motif_penalite']) ?>" style="width: 140px;">
                                        <button type="submit" style="padding: 6px 12px; font-size: