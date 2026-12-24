<?php

declare(strict_types=1);

require_once __DIR__ . '/config/db.php';

$categories = ['Développement Web', 'Design', 'Marketing Digital', 'Data', 'Management'];
$niveaux = ['Débutant', 'Intermédiaire', 'Avancé'];
$statuts = ['Disponible', 'Complet', 'Annulé'];


$errors = [];

$values = [
  'titre' => '',
  'description' => '',
  'categorie' => 'Développement Web',
  'formateur' => '',
  'niveau' => 'Débutant',
  'duree_heures' => '1',
  'prix_dh' => '0.00',
  'date_debut' => '',
  'places' => '1',
  'image_url' => '',
  'statut' => 'Disponible',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $values['titre'] = trim((string) ($_POST['titre'] ?? ''));
  $values['description'] = trim((string) ($_POST['description'] ?? ''));
  $values['categorie'] = (string) ($_POST['categorie'] ?? '');
  $values['formateur'] = trim((string) ($_POST['formateur'] ?? ''));
  $values['niveau'] = (string) ($_POST['niveau'] ?? '');
  $values['duree_heures'] = trim((string) ($_POST['duree_heures'] ?? '1'));
  $values['prix_dh'] = trim((string) ($_POST['prix_dh'] ?? '0.00'));
  $values['date_debut'] = trim((string) ($_POST['date_debut'] ?? ''));
  $values['places'] = trim((string) ($_POST['places'] ?? '1'));
  $values['image_url'] = trim((string) ($_POST['image_url'] ?? ''));
  $values['statut'] = (string) ($_POST['statut'] ?? '');



  if ($values['titre'] === '' || mb_strlen($values['titre']) > 100) {
    $errors[] = 'Le titre est obligatoire (max 100 caractères).';
  }

  if ($values['description'] === '') {
    $errors[] = ' description est obligatoire ';
  }


  if (!in_array($values['categorie'], $categories, true)) {

    $errors[] = 'Catégorie invalide.';
  }

  if ($values['formateur'] === '' || mb_strlen($values['formateur']) > 100) {
    $errors[] = 'Le titre est obligatoire (max 100 caractères).';
  }

  if (!in_array($values['niveau'], $niveaux, true)) {
    $errors[] = 'Niveau invalide.';
  }

  $duree = filter_var($values['duree_heures'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

  if ($duree === false) {
    $errors[] = 'La durée doit être un entier supérieur à 0.';
  }


  $prix = is_numeric($values['prix_dh']) ? (float) $values['prix_dh'] : -1.0;

  if ($prix < 0) {
    $errors[] = 'Le prix doit être supérieur ou égal à 0.';
  }



  $datedb = DateTimeImmutable::createFromFormat('Y-m-d', $values['date_debut']);


  $datedbvalid = $datedb !== false && $datedb->format('Y-m-d') === $values['date_debut'];


  if (!$datedbvalid) {
    $errors[] = 'Date de début invalide.';
  }




  $places = filter_var($values['places'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

  if ($places === false) {
    $errors[] = 'Le nombre de places doit être supérieur à 0.';
  }



  $image = parse_url($values['image_url'], PHP_URL_SCHEME);



  if ($values['image_url'] === '' || mb_strlen($values['image_url']) > 500 || !in_array($image, ['http', 'https'], true)) {
    $errors[] = 'URL image invalide (http ou https uniquement).';
  }

  if (!in_array($values['statut'], $statuts, true)) {
    $errors[] = 'Statut invalide.';
  }


  if (empty($errors)) {


    $sql = 'INSERT INTO formations
            (titre, description, categorie, formateur, niveau, duree_heures, prix_dh, date_debut, places, image_url, statut)
            VALUES
            (:titre, :description, :categorie, :formateur, :niveau, :duree_heures, :prix_dh, :date_debut, :places, :image_url, :statut)';


    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      ':titre' => $values['titre'],
      ':description' => $values['description'],
      ':categorie' => $values['categorie'],
      ':formateur' => $values['formateur'],
      ':niveau' => $values['niveau'],
      ':duree_heures' => $duree,
      ':prix_dh' => number_format($prix, 2, '.', ''),
      ':date_debut' => $values['date_debut'],
      ':places' => $places,
      ':image_url' => $values['image_url'],
      ':statut' => $values['statut'],
    ]);

    header('Location: index.php?created=1');
    exit;
  }
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nouvelle formation — SkillHub</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-slate-100 min-h-screen p-6">
  <div class="max-w-2xl mx-auto bg-slate-900 border border-slate-800 rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">

      <h1 class="text-2xl font-bold">Ajouter une formation</h1>

      <a href="index.php" class="text-sm text-indigo-400 hover:underline">← Retour</a>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="mb-4 rounded-lg border border-rose-500/40 bg-rose-950/50 p-3 text-sm text-rose-200">
        <ul class="list-disc pl-5 space-y-1">
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <form action="create.php" method="POST" class="space-y-4">
      <div>
        <label for="titre" class="block text-sm text-slate-300 mb-1">Titre


        </label>
        <input id="titre" type="text" name="titre" maxlength="150" placeholder="Ex: PHP 8 & PDO Avancé"
          value="<?= htmlspecialchars($values['titre'], ENT_QUOTES, 'UTF-8') ?>"
          class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">

      </div>

      <div>
        <label for="description" class="block text-sm text-slate-300 mb-1">Description <?= htmlspecialchars($values['titre'], ENT_QUOTES, 'UTF-8') ?></label>
        <textarea id="description" name="description" rows="4" placeholder="Décrivez le contenu de la formation..."
          class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">

          <?= htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8') ?>
             </textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="categorie" class="block text-sm text-slate-300 mb-1">Catégorie</label>
          <select id="categorie" name="categorie"
            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">
            <option value="Développement Web" <?= $values['categorie'] === 'Développement Web' ? 'selected' : '' ?>>Développement Web</option>
            <option value="Design" <?= $values['categorie'] === 'Design' ? 'selected' : '' ?>>Design</option>
            <option value="Marketing Digital" <?= $values['categorie'] === 'Marketing Digital' ? 'selected' : '' ?>>Marketing Digital</option>
            <option value="Data" <?= $values['categorie'] === 'Data' ? 'selected' : '' ?>>Data</option>
            <option value="Management" <?= $values['categorie'] === 'Management' ? 'selected' : '' ?>>Management</option>
          </select>

        </div>

        <div>
          <label for="niveau" class="block text-sm text-slate-300 mb-1">Niveau</label>
          <select id="niveau" name="niveau"
            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">
            <option value="Débutant" <?= $values['niveau'] === 'Débutant' ? 'selected' : '' ?>>Débutant</option>
            <option value="Intermédiaire" <?= $values['niveau'] === 'Intermédiaire' ? 'selected' : '' ?>>Intermédiaire</option>
            <option value="Avancé" <?= $values['niveau'] === 'Avancé' ? 'selected' : '' ?>>Avancé</option>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="formateur" class="block text-sm text-slate-300 mb-1">Formateur</label>
          <input id="formateur" type="text" name="formateur" maxlength="120" placeholder="Ex: Yassine El Amrani"
            <?= htmlspecialchars($values['formateur'], ENT_QUOTES, 'UTF-8') ?>
            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">
        </div>

        <div>
          <label for="date_debut" class="block text-sm text-slate-300 mb-1">Date début</label>
          <input id="date_debut" type="date" name="date_debut"
          value="<?= htmlspecialchars($values['date_debut'], ENT_QUOTES, 'UTF-8') ?>"

            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label for="duree_heures" class="block text-sm text-slate-300 mb-1">Durée (heures)</label>
          <input id="duree_heures" type="number" name="duree_heures" min="1"
          value="<?= htmlspecialchars($values['duree_heures'], ENT_QUOTES, 'UTF-8') ?>"
            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">
        </div>

        <div>
          <label for="prix_dh" class="block text-sm text-slate-300 mb-1">Prix (DH)</label>
          <input id="prix_dh" type="number" name="prix_dh" step="0.01" min="0" value="0.00"
          value="<?= htmlspecialchars($values['prix_dh'], ENT_QUOTES, 'UTF-8') ?>"
            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">
        </div>

        <div>
          <label for="places" class="block text-sm text-slate-300 mb-1">Places</label>
          
          <input id="places" type="number" name="places" min="1"
          value="<?= htmlspecialchars($values['places'], ENT_QUOTES, 'UTF-8') ?>"
            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="image_url" class="block text-sm text-slate-300 mb-1">Image URL</label>

          <input id="image_url" type="url" name="image_url" placeholder="https://example.com/image.jpg"
          value="<?= htmlspecialchars($values['image_url'], ENT_QUOTES, 'UTF-8') ?>"
            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">
        </div>

        <div>
          <label for="statut" class="block text-sm text-slate-300 mb-1">Statut</label>
          <select id="statut" name="statut"
            class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2 text-slate-100">
            <option value="Disponible" <?= $values['statut'] === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
            <option value="Complet" <?= $values['statut'] === 'Complet' ? 'selected' : '' ?>>Complet</option>
            <option value="Annulé" <?= $values['statut'] === 'Annulé' ? 'selected' : '' ?>>Annulé</option>
          </select>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <a href="index.php" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-sm">Annuler</a>
        <button type="submit" class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 font-semibold text-sm">
          Enregistrer
        </button>
      </div>
    </form>
  </div>
</body>

</html>