<?php

declare(strict_types=1);

require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$categories = ['Développement Web', 'Design', 'Marketing Digital', 'Data', 'Management'];
$niveaux    = ['Débutant', 'Intermédiaire', 'Avancé'];
$statuts    = ['Disponible', 'Complet', 'Annulé'];

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    header('Location: index.php');
    exit;
}

$values = [
    'titre'        => trim((string) ($_POST['titre'] ?? '')),
    'description'  => trim((string) ($_POST['description'] ?? '')),
    'categorie'    => (string) ($_POST['categorie'] ?? ''),
    'formateur'    => trim((string) ($_POST['formateur'] ?? '')),
    'niveau'       => (string) ($_POST['niveau'] ?? ''),
    'duree_heures' => trim((string) ($_POST['duree_heures'] ?? '1')),
    'prix_dh'      => trim((string) ($_POST['prix_dh'] ?? '0.00')),
    'date_debut'   => trim((string) ($_POST['date_debut'] ?? '')),
    'places'       => trim((string) ($_POST['places'] ?? '1')),
    'image_url'    => trim((string) ($_POST['image_url'] ?? '')),
    'statut'       => (string) ($_POST['statut'] ?? ''),
];

$errors = [];

if ($values['titre'] === '' || mb_strlen($values['titre']) > 150) {
    $errors[] = 'Titre invalide.';
}
if ($values['description'] === '') {
    $errors[] = 'Description obligatoire.';
}
if (!in_array($values['categorie'], $categories, true)) {
    $errors[] = 'Catégorie invalide.';
}
if ($values['formateur'] === '' || mb_strlen($values['formateur']) > 120) {
    $errors[] = 'Formateur invalide.';
}
if (!in_array($values['niveau'], $niveaux, true)) {
    $errors[] = 'Niveau invalide.';
}

$duree = filter_var($values['duree_heures'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($duree === false) {
    $errors[] = 'Durée invalide.';
}

$prix = is_numeric($values['prix_dh']) ? (float) $values['prix_dh'] : -1.0;
if ($prix < 0) {
    $errors[] = 'Prix invalide.';
}

$dateObj   = DateTimeImmutable::createFromFormat('Y-m-d', $values['date_debut']);
$dateValid = $dateObj !== false && $dateObj->format('Y-m-d') === $values['date_debut'];
if (!$dateValid) {
    $errors[] = 'Date invalide.';
}

$places = filter_var($values['places'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($places === false) {
    $errors[] = 'Places invalides.';
}

$scheme = parse_url($values['image_url'], PHP_URL_SCHEME);
if ($values['image_url'] === '' || mb_strlen($values['image_url']) > 500 || !in_array($scheme, ['http', 'https'], true)) {
    $errors[] = 'URL image invalide.';
}

if (!in_array($values['statut'], $statuts, true)) {
    $errors[] = 'Statut invalide.';
}

if (!empty($errors)) {
    header('Location: edit.php?id=' . $id . '&error=1');
    exit;
}

$sql = 'UPDATE formations SET
            titre = :titre,
            description = :description,
            categorie = :categorie,
            formateur = :formateur,
            niveau = :niveau,
            duree_heures = :duree_heures,
            prix_dh = :prix_dh,
            date_debut = :date_debut,
            places = :places,
            image_url = :image_url,
            statut = :statut
        WHERE id = :id';

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':titre'        => $values['titre'],
    ':description'  => $values['description'],
    ':categorie'    => $values['categorie'],
    ':formateur'    => $values['formateur'],
    ':niveau'       => $values['niveau'],
    ':duree_heures' => $duree,
    ':prix_dh'      => number_format($prix, 2, '.', ''),
    ':date_debut'   => $values['date_debut'],
    ':places'       => $places,
    ':image_url'    => $values['image_url'],
    ':statut'       => $values['statut'],
    ':id'           => $id,
]);

header('Location: index.php?updated=1');
exit;