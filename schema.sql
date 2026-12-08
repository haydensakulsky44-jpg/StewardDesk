CREATE TABLE IF NOT EXISTS resultats_courses (
    id SERIAL PRIMARY KEY,
    circuit VARCHAR(100) NOT NULL,
    nom_pilote VARCHAR(100) NOT NULL,
    guid_steam VARCHAR(50) DEFAULT 'IA_SOLO',
    voiture VARCHAR(100) NOT NULL,
    meilleur_tour_ms INTEGER NOT NULL,
    penalite_ms INTEGER DEFAULT 0,
    motif_penalite TEXT DEFAULT '',
    position INTEGER NOT NULL,
    date_import TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);