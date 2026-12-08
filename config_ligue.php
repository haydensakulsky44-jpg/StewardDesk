<?php
// config_ligue.php — Configuration Marque Blanche & Base de Données

// 1. Identité de la ligue
define('NOM_LIGUE', 'Apex Racing League');
define('JEU_PRINCIPAL', 'Assetto Corsa');
define('COULEUR_PRIMAIRE', '#e10600'); // Rouge F1 par défaut
define('COULEUR_SECONDAIRE', '#15151e'); // Fond sombre
define('DISCORD_INVITE', 'https://discord.gg/tonlien');
define('ADMIN_PASSWORD', 'steward2026'); // Mot de passe pour accéder à admin.php

// 2. Identifiants Neon (PostgreSQL)
// Sur Render, tu pourras définir ces valeurs dans "Environment Variables"
$db_host = getenv('DB_HOST') ?: 'ep-ton-projet.eu-central-1.aws.neon.tech';$db_name = getenv('DB_NAME') ?: 'neondb';
$db_user = getenv('DB_USER') ?: 'ton_user';$db_pass = getenv('DB_PASS') ?: 'ton_mot_de_passe';

function getDBConnection() {
    global $db_host,$db_name, $db_user,$db_pass;
    \$dsn = "pgsql:host=$db_host;port=5432;dbname=$db_name;sslmode=require";
    return new PDO(\$dsn, $db_user,$db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
}

// 3. Fonction utilitaire pour convertir les millisecondes en format course (ex: 1:48.320)
function formatChrono(\$ms) {
    if (\$ms <= 0) return "--:--.---";
    $minutes = floor($ms / 60000);
    $secondes = floor(($ms % 60000) / 1000);
    $millisecondes =$ms % 1000;
    return sprintf("%d:%02d.%03d", \$minutes, $secondes,$millisecondes);
}
?>