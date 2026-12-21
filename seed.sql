        
        
        
        
    USE skillhub;

INSERT INTO formations (
    titre, description, categorie, formateur, niveau,
    duree_heures, prix_dh, date_debut, places, image_url, statut
) VALUES
(
    'PHP Natif & PDO',
    'Apprendre le développement back-end en PHP natif avec MySQL et PDO.',
    'Développement Web',
    'Youssef Benali',
    'Débutant',
    40,
    1200.00,
    '2027-01-10',
    20,
    'https://images.unsplash.com/photo-1555066931-4365d14bab8c',
    'Disponible'
),
(
    'UI/UX Design avec Figma',
    'Concevoir des interfaces responsives et accessibles.',
    'Design',
    'Salma El Amrani',
    'Intermédiaire',
    30,
    950.00,
    '2027-01-18',
    15,
    'https://images.unsplash.com/photo-1561070791-2526d30994b5',
    'Disponible'
),
(
    'SQL & Modélisation Données',
    'Maîtriser les schémas relationnels, index et requêtes analytiques.',
    'Data',
    'Omar Idrissi',
    'Avancé',
    36,
    0.00,
    '2027-02-01',
    12,
    'https://images.unsplash.com/photo-1551288049-bebda4e38f71',
    'Complet'
);