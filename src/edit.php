<?php

declare(strict_types=1);

require_once __DIR__ . '/config/db.php';


 $categories = ['Développement Web', 'Design', 'Marketing Digital', 'Data', 'Management'];
$niveaux = ['Débutant', 'Intermédiaire', 'Avancé'];
$statuts = ['Disponible', 'Complet', 'Annulé'];



 $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT,['option ' => ['minrange => 1']]);



  if($id === false || $id===null){
header('Location: index.php');
    exit;
  }


$stmt = $pdo->prepare('SELECT * FROM formations WHERE id = :id');
$stmt ->execute([':id' => $id]);


$formation = $stmt->fetch(PDO :: FETCH_ASSOC);
















?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une formation — SkillHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#0b1120] text-slate-100 antialiased">
    <div class="mx-auto max-w-2xl px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-extrabold">Modifier la formation</h1>
            <a href="index.php" class="text-sm text-cyan-400 hover:underline">← Retour</a>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-950/50 px-4 py-3 text-sm text-rose-200">
                Vérifiez les champs du formulaire avant d'enregistrer.
            </div>
        <?php endif; ?>

        <form action="update.php" method="POST" class="space-y-4 rounded-2xl border border-white/10 bg-[#131c31] p-6">
            <input type="hidden" name="id" value="<?= (int) $formation['id'] ?>">

            <div>
                <label class="mb-1 block text-sm text-slate-300">Titre</label>
                <input type="text" name="titre" required
                    value="<?= htmlspecialchars((string) $formation['titre'], ENT_QUOTES, 'UTF-8') ?>"
                    class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm text-slate-300">Description</label>
                <textarea name="description" rows="4" required
                    class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm"><?= htmlspecialchars((string) $formation['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm text-slate-300">Catégorie</label>
                    <select name="categorie" class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $formation['categorie'] === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Niveau</label>
                    <select name="niveau" class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
                        <?php foreach ($niveaux as $niv): ?>
                            <option value="<?= htmlspecialchars($niv, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $formation['niveau'] === $niv ? 'selected' : '' ?>>
                                <?= htmlspecialchars($niv, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm text-slate-300">Formateur</label>
                    <input type="text" name="formateur" required
                        value="<?= htmlspecialchars((string) $formation['formateur'], ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Statut</label>
                    <select name="statut" class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
                        <?php foreach ($statuts as $st): ?>
                            <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $formation['statut'] === $st ? 'selected' : '' ?>>
                                <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-sm text-slate-300">Durée (h)</label>
                    <input type="number" name="duree_heures" min="1" required
                        value="<?= (int) $formation['duree_heures'] ?>"
                        class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Prix (DH)</label>
                    <input type="number" name="prix_dh" step="0.01" min="0" required
                        value="<?= htmlspecialchars((string) $formation['prix_dh'], ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">Places</label>
                    <input type="number" name="places" min="1" required
                        value="<?= (int) $formation['places'] ?>"
                        class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm text-slate-300">Date début</label>
                    <input type="date" name="date_debut" required
                        value="<?= htmlspecialchars((string) $formation['date_debut'], ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm text-slate-300">URL Image</label>
                    <input type="url" name="image_url" required
                        value="<?= htmlspecialchars((string) $formation['image_url'], ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full rounded-xl border border-white/10 bg-[#0b1120] px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="index.php" class="rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold">Annuler</a>
                <button type="submit" class="rounded-xl bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-500">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</body>

</html>