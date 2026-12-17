-- PostgreSQL Schema for NextGen Gaming Platform

-- Create tables
CREATE TABLE IF NOT EXISTS categorie (
  id_categorie SERIAL PRIMARY KEY,
  nom_categorie VARCHAR(100) NOT NULL,
  description TEXT
);

CREATE TABLE IF NOT EXISTS users (
  id SERIAL PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  telephone VARCHAR(20) NOT NULL,
  mdp VARCHAR(255) NOT NULL,
  role VARCHAR(10) DEFAULT 'user' CHECK (role IN ('user', 'admin')),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  photo_profil VARCHAR(255),
  credits DECIMAL(10,2) DEFAULT 0.00,
  last_login TIMESTAMP,
  email_verified BOOLEAN DEFAULT FALSE,
  verification_code CHAR(6),
  verification_expires TIMESTAMP,
  statut VARCHAR(10) DEFAULT 'actif' CHECK (statut IN ('actif', 'suspendu', 'banni')),
  date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS historique (
  id_historique SERIAL PRIMARY KEY,
  id_user INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  type_action VARCHAR(100) NOT NULL,
  description TEXT,
  date_action TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS jeu (
  id_jeu SERIAL PRIMARY KEY,
  titre VARCHAR(255) NOT NULL,
  prix DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  src_img VARCHAR(500),
  video_src VARCHAR(500),
  description TEXT,
  id_categorie INTEGER REFERENCES categorie(id_categorie) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS jeux_owned (
  owned_id SERIAL PRIMARY KEY,
  id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  id_jeu INTEGER NOT NULL REFERENCES jeu(id_jeu) ON DELETE CASCADE,
  score INTEGER DEFAULT 0,
  date_achat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE(id, id_jeu)
);

CREATE TABLE IF NOT EXISTS livraisons (
  id_livraison SERIAL PRIMARY KEY,
  id_user INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  id_jeu INTEGER NOT NULL REFERENCES jeu(id_jeu) ON DELETE CASCADE,
  date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  adresse_complete TEXT NOT NULL,
  position_lat DECIMAL(10,8) NOT NULL,
  position_lng DECIMAL(11,8) NOT NULL,
  mode_paiement VARCHAR(20) DEFAULT 'credit_site' CHECK (mode_paiement IN ('credit_site', 'espece_livraison')),
  prix_livraison DECIMAL(8,3) DEFAULT 8.000,
  statut VARCHAR(20) DEFAULT 'commandee' CHECK (statut IN ('commandee', 'emballee', 'en_transit', 'livree'))
);

CREATE TABLE IF NOT EXISTS password_resets (
  id SERIAL PRIMARY KEY,
  id_user INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  code CHAR(6) NOT NULL,
  token VARCHAR(64) UNIQUE NOT NULL,
  expiration TIMESTAMP NOT NULL,
  used BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS trajets (
  id_trajet SERIAL PRIMARY KEY,
  id_livraison INTEGER NOT NULL REFERENCES livraisons(id_livraison) ON DELETE CASCADE,
  position_lat DECIMAL(10,8) NOT NULL,
  position_lng DECIMAL(11,8) NOT NULL,
  date_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO categorie (id_categorie, nom_categorie, description) VALUES
(1, 'Jeu-Action', 'description'),
(2, 'Jeu-Aventure', 'Jeux narratifs axés sur l''exploration, la découverte et l''immersion.'),
(3, 'Jeu-RPG', 'Jeux où l''on incarne un personnage, progresse en compétences et vit une aventure guidée par des choix.'),
(4, 'Jeu-Sport', 'Jeux simulant des activités sportives réalistes ou arcade, axés sur la compétition et la performance.'),
(5, 'Jeu-IQ', 'Jeux de réflexion conçus pour tester la logique, la mémoire et les capacités de résolution de problèmes.'),
(6, 'Jeu-Puzzle', 'Jeux basés sur la logique et la stratégie, où l''objectif est de résoudre des énigmes ou agencer des éléments.')
ON CONFLICT (id_categorie) DO NOTHING;

INSERT INTO jeu (id_jeu, titre, prix, src_img, video_src, description, id_categorie) VALUES
(1, 'Snake', 10.00, 'jeu_1764261568_69287ec0941c0.png', 'video_1764263057_6928849150bfd.mp4', 'Snake est un jeu où le serpent grandit en mangeant des fruits.
À chaque niveau, la difficulté augmente.
Il améliore votre concentration et vos réflexes.', 2),
(6, 'Chess-master', 20.00, 'jeu_1764389747_692a7373a835f.png', 'video_1764389455_692a724fa7c3c.mp4', 'game', 6),
(7, 'Copy-me', 20.00, 'jeu_1764389440_692a72402e472.png', 'video_1764389440_692a72402e737.mp4', 'game', 5),
(8, 'Asteroid-destroyer', 20.00, 'jeu_1764389698_692a7342e7d53.png', 'video_1764389312_692a71c07b1a8.mp4', 'game', 1),
(9, 'Code-master', 20.00, 'jeu_1764389288_692a71a8dab57.png', 'video_1764389288_692a71a8dae14.mp4', 'game', 6),
(10, 'IQ_test', 20.00, 'jeu_1764389553_692a72b1f0f74.png', 'video_1764389258_692a718ad84c6.mp4', 'game', 5),
(11, 'Memo-number', 20.00, 'jeu_1764389622_692a72f67ec65.png', 'video_1764389222_692a716667b6e.mp4', 'game', 5),
(12, 'Pongi', 204.00, 'jeu_1764389796_692a73a4e58bb.png', 'video_1764389197_692a714d8dd7c.mp4', 'game', 4),
(16, 'number memoryy', 20.00, 'jeu_1765257390_6937b0ae18082.png', NULL, 'a memory enhancing game', 5)
ON CONFLICT (id_jeu) DO NOTHING;

-- Create indexes
CREATE INDEX IF NOT EXISTS idx_historique_user ON historique(id_user);
CREATE INDEX IF NOT EXISTS idx_jeu_categorie ON jeu(id_categorie);
CREATE INDEX IF NOT EXISTS idx_jeux_owned_jeu ON jeux_owned(id_jeu);
CREATE INDEX IF NOT EXISTS idx_livraisons_user ON livraisons(id_user);
CREATE INDEX IF NOT EXISTS idx_livraisons_jeu ON livraisons(id_jeu);
CREATE INDEX IF NOT EXISTS idx_password_resets_user ON password_resets(id_user);
CREATE INDEX IF NOT EXISTS idx_trajets_livraison ON trajets(id_livraison);
