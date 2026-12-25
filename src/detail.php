<?php

declare(strict_types=1);

require_once __DIR__ . '/config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM formations WHERE id = :id');
$stmt->execute([':id' => $id]);
$formation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$formation) {
    header('Location: index.php?notfound=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars((string) $formation['titre'], ENT_QUOTES, 'UTF-8') ?> — SkillHub</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-slate-100 min-h-screen p-6">
  <div class="max-w-3xl mx-auto bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
    <?php if (!empty($formation['image_url'])): ?>
      <img src="<?= htmlspecialchars((string) $formation['image_url'], ENT_QUOTES, 'UTF-8') ?>"
           alt="<?= htmlspecialchars((string) $formation['titre'], ENT_QUOTES, 'UTF-8') ?>"
           class="w-full h-64 object-cover">
    <?php endif; ?>

    <div class="p-6 space-y-5">
      <div class="flex items-start justify-between gap-4">
        <div>
          <span class="text-xs uppercase tracking-wider text-indigo-400 font-semibold">
            <?= htmlspecialchars((string) $formation['categorie'], ENT_QUOTES, 'UTF-8') ?>
          </span>
          <h1 class="text-2xl font-bold mt-1">
            <?= htmlspecialchars((string) $formation['titre'], ENT_QUOTES, 'UTF-8') ?>
          </h1>
        </div>
        <a href="index.php" class="text-sm text-indigo-400 hover:underline shrink-0">← Retour</a>
      </div>

      <p class="text-slate-300 leading-relaxed whitespace-pre-line">
        <?= htmlspecialchars((string) $formation['description'], ENT_QUOTES, 'UTF-8') ?>
      </p>

      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
        <div class="bg-slate-800/80 rounded-xl p-3">
          <div class="text-slate-400 text-xs">Formateur</div>
          <div class="font-semibold mt-0.5"><?= htmlspecialchars((string) $formation['formateur'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="bg-slate-800/80 rounded-xl p-3">
          <div class="text-slate-400 text-xs">Niveau</div>
          <div class="font-semibold mt-0.5"><?= htmlspecialchars((string) $formation['niveau'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="bg-slate-800/80 rounded-xl p-3">
          <div class="text-slate-400 text-xs">Durée</div>
          <div class="font-semibold mt-0.5"><?= (int) $formation['duree_heures'] ?> h</div>
        </div>
        <div class="bg-slate-800/80 rounded-xl p-3">
          <div class="text-slate-400 text-xs">Places</div>
          <div class="font-semibold mt-0.5"><?= (int) $formation['places'] ?></div>
        </div>
      </div>

      <div class="flex flex-wrap items-center justify-between gap-4 pt-3 border-t border-slate-800">
        <div class="flex items-center gap-3">
          <span class="text-2xl font-extrabold text-emerald-400">
            <?= number_format((float) $formation['prix_dh'], 2, '.', ' ') ?> DH
          </span>
          <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs">
            <?= htmlspecialchars((string) $formation['statut'], ENT_QUOTES, 'UTF-8') ?>
          </span>
        </div>

        <div class="flex items-center gap-2">
          <a href="edit.php?id=<?= (int) $formation['id'] ?>"
             class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-500 text-sm font-medium">
            Modifier
          </a>

          <form action="delete.php" method="POST" onsubmit="return confirm('Supprimer cette formation ?');">
            <input type="hidden" name="id" value="<?= (int) $formation['id'] ?>">
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-sm font-medium">
              Supprimer
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>

</html>