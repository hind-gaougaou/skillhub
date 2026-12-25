<?php

declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

$stmt = $pdo->prepare('SELECT id, titre, description, categorie, formateur, niveau, duree_heures, prix_dh, date_debut, places, image_url, statut
     FROM formations
     ORDER BY id DESC');
$stmt->execute();
$formations = $stmt->fetchAll()


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillHub — Catalogue des formations</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#0b1120] text-slate-100 antialiased selection:bg-indigo-500/30 selection:text-indigo-200">
    <!-- Background Glow -->
    <div class="fixed inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,_#1e1b4b_0%,_#0b1120_45%)]"></div>

    <!-- Navbar -->


    <header class="sticky top-0 z-50 border-b border-white/10 bg-[#0b1120]/75 backdrop-blur-md">
        <div class="mx-auto flex h-[72px] w-[min(1200px,92%)] items-center justify-between">
            <a href="#" class="flex items-center gap-2 text-xl font-extrabold tracking-tight">
                Skill<span class="bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">Hub</span>
            </a>
            <a href="create.php"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:brightness-110 active:scale-[0.98]">
                + Nouvelle formation
            </a>
        </div>
    </header>

    <main class="mx-auto w-[min(1200px,92%)]">



        <!-- Hero -->
        <section class="flex flex-wrap items-end justify-between gap-6 py-12 pb-10">
            <div class="max-w-xl">
                <span class="mb-3 inline-block rounded-full border border-cyan-400/25 bg-cyan-400/10 px-3 py-1 text-xs font-semibold text-cyan-300">
                    Catalogue 2026
                </span>
                <h1 class="mb-3 text-3xl font-extrabold leading-tight tracking-tight sm:text-5xl">
                    Développez vos compétences<br>avec les meilleures formations
                </h1>
                <p class="text-base text-slate-400">
                    Explorez nos parcours pratiques, encadrés par des formateurs experts, et réservez votre place en quelques clics.
                </p>
            </div>

            <div class="flex gap-4">
                <div class="min-w-[130px] rounded-2xl border border-white/10 bg-[#131c31] px-5 py-4">
                    <div class="text-2xl font-extrabold text-cyan-400">3</div>
                    <div class="text-xs text-slate-400">Formations</div>
                </div>
                <div class="min-w-[130px] rounded-2xl border border-white/10 bg-[#131c31] px-5 py-4">
                    <div class="text-2xl font-extrabold text-cyan-400">42</div>
                    <div class="text-xs text-slate-400">Places dispo</div>
                </div>
            </div>
        </section>

        <!-- Cards Grid -->

        <div class="grid grid-cols-1 gap-6 pb-20 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($formations as $info): ?>
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-white/10 bg-[#131c31] transition duration-200 hover:-translate-y-1.5 hover:border-indigo-400/50">
                    <div class="relative h-44 overflow-hidden bg-gradient-to-br from-slate-800 to-indigo-950">
                        <img src="<?= htmlspecialchars((string) $info['image_url'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars((string) $info['titre'], ENT_QUOTES, 'UTF-8') ?>"
                            class="h-full w-full object-cover">
                        <span class="absolute left-3 top-3 rounded-full border border-white/10 bg-[#0b1120]/80 px-3 py-1 text-xs font-semibold text-cyan-300 backdrop-blur-md">

                            <?= htmlspecialchars((string) $info['categorie'], ENT_QUOTES, 'UTF-8')      ?>
                        </span>
                        <span class="absolute right-3 top-3 rounded-full bg-indigo-500/90 px-3 py-1 text-xs font-semibold text-white">
                            <?= htmlspecialchars((string) $info['niveau'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="font-bold text-lg"><?= htmlspecialchars((string) $info['titre'], ENT_QUOTES, 'UTF-8') ?></h2>


                        <p class="mb-4 line-clamp-2 text-sm text-slate-400">
                            <?= htmlspecialchars((string) $info['description'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <div class="mb-4 grid grid-cols-2 gap-x-3 gap-y-2 border-y border-white/10 py-3 text-xs text-slate-300">
                            <div>👤<?= htmlspecialchars((string) $info['formateur'], ENT_QUOTES, 'UTF-8') ?> </div>
                            <div>⏱ <?= (int) $info['duree_heures'] ?> h </div>
                            <div>📅 <?= htmlspecialchars((string) $info['date_debut'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div>🎟 <?= (int) $info['places'] ?>places</div>
                        </div>
                        <div class="mt-auto space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="shrink-0 whitespace-nowrap text-xl font-extrabold text-emerald-400">
                                    <?= number_format((float) $info['prix_dh'], 2, '.', ' ') ?>
                                    <span class="text-xs font-semibold text-slate-400">DH</span>
                                </div>
                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-slate-300">
                                    <?= htmlspecialchars((string) $info['statut'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <a href="detail.php?id=<?= (int) $info['id'] ?>"
                                    class="rounded-lg bg-slate-800 px-3 py-2 text-center text-xs font-semibold text-slate-100 transition hover:bg-slate-700">
                                    Détails
                                </a>

                                <a href="edit.php?id=<?= (int) $info['id'] ?>"
                                    class="rounded-lg bg-amber-600 px-3 py-2 text-center text-xs font-semibold text-white transition hover:bg-amber-500">
                                    Modifier
                                </a>

                                <form action="delete.php" method="POST" onsubmit="return confirm('Supprimer cette formation ?');">
                                    <input type="hidden" name="id" value="<?= (int) $info['id'] ?>">
                                    <button type="submit"
                                        class="w-full rounded-lg bg-rose-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-rose-500">
                                        Supprimer
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>


                </article>
            <?php endforeach; ?>



        </div>



    </main>
</body>

</html>