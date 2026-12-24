

CREATE DATABASE IF NOT EXISTS skillhub
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE skillhub;

CREATE TABLE formations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    categorie ENUM(
        'Développement Web',
        'Design',
        'Marketing Digital',
        'Data',
        'Management'
    ) NOT NULL,
    formateur VARCHAR(120) NOT NULL,
    niveau ENUM('Débutant', 'Intermédiaire', 'Avancé') NOT NULL,
    duree_heures INT UNSIGNED NOT NULL,
    prix_dh DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    date_debut DATE NOT NULL,
    places INT UNSIGNED NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    statut ENUM('Disponible', 'Complet', 'Annulé') NOT NULL DEFAULT 'Disponible',
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_duree_positive CHECK (duree_heures > 0),
    CONSTRAINT chk_prix_non_neg CHECK (prix_dh >= 0),
    CONSTRAINT chk_places_positive CHECK (places > 0)
)

 ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




          