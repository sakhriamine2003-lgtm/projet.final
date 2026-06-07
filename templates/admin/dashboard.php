<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Admin'); // ← RBAC

require_once __DIR__ . '/../../src/Repository/admin_repository.php';
$repo = new AdminRepository($pdo); // ← on passe $pdo directement

$specialites       = $repo->getSpecialities();
$doctorsList       = $repo->getAllDoctors();
$doctorStats       = $repo->getDoctorStats();
$totalAppointments = $repo->countAppointments();
$tauxAnnulation    = $repo->getCancelationRate();
$activeDoctors     = $repo->countDoctors();
$totalPatients     = $repo->countPatients();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-300 flex flex-col">
        <div class="flex h-20 items-center justify-center border-b border-slate-800 px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500 text-white">
                    <i class="fa-solid fa-house-medical text-lg"></i>
                </div>
                <span class="text-lg font-bold text-white">Med<span class="text-teal-400">Flow</span></span>
            </div>
        </div>

        <nav class="space-y-1 px-4 py-6 flex-1">
            <a href="#stats" class="flex items-center gap-3 rounded-xl bg-teal-600 px-4 py-3 text-white">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                <span class="font-medium">Vue Globale</span>
            </a>
            <a href="#" id="sidebar-add-doctor" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-800 hover:text-white transition group">
                <i class="fa-solid fa-user-doctor w-5 text-center text-slate-400 group-hover:text-teal-400"></i>
                <span class="font-medium">Gestion Médecins</span>
            </a>
            <a href="#" id="sidebar-add-specialty" class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-slate-800 hover:text-white transition group">
                <i class="fa-solid fa-stethoscope w-5 text-center text-slate-400 group-hover:text-teal-400"></i>
                <span class="font-medium">Spécialités</span>
            </a>
        </nav>

        <!-- Profil admin -->
        <div class="border-t border-slate-800 p-4">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-slate-700 flex items-center justify-center text-white font-bold text-sm">
                    AD
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate"><?= htmlspecialchars($_SESSION['nom']) ?></p>
                    <p class="text-xs text-slate-500">Administrateur</p>
                </div>
                <a href="../auth/logout.php" title="Déconnexion"
                   class="text-slate-400 hover:text-rose-400 transition">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <div class="ml-64 flex flex-1 flex-col">

        <!-- HEADER -->
        <header class="flex h-20 items-center justify-between border-b border-slate-200 bg-white px-8">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Espace Administration</h1>
                <p class="text-xs text-slate-500">Indicateurs de performance et configuration de la clinique</p>
            </div>
            <div class="flex items-center gap-3 bg-slate-100 px-4 py-2 rounded-xl text-sm text-slate-600">
                <i class="fa-regular fa-calendar text-teal-600"></i>
                <?= date('d/m/Y') ?>
            </div>
        </header>

        <main class="flex-1 p-8 space-y-8" id="stats">

            <!-- CARTES KPI -->
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Rendez-vous</p>
                        <h3 class="mt-2 text-3xl font-bold text-slate-900"><?= $totalAppointments ?></h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <i class="fa-regular fa-calendar-check text-xl"></i>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Taux d'Annulation</p>
                        <h3 class="mt-2 text-3xl font-bold text-slate-900"><?= $tauxAnnulation ?>%</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                        <i class="fa-solid fa-ban text-xl"></i>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Médecins Actifs</p>
                        <h3 class="mt-2 text-3xl font-bold text-slate-900"><?= $activeDoctors ?></h3>
                        <span class="text-xs text-slate-400"><i class="fa-solid fa-circle text-[8px] text-emerald-500 mr-1"></i>Tous opérationnels</span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                        <i class="fa-solid fa-user-doctor text-xl"></i>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Spécialités</p>
                        <h3 class="mt-2 text-3xl font-bold text-slate-900"><?= count($specialites) ?></h3>
                        <span class="text-xs text-slate-400">Filtrage actif patient</span>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-tags text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- TABLEAU MÉDECINS + ACTIONS -->
            <div class="grid gap-8 lg:grid-cols-3">

                <!-- Tableau médecins -->
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm lg:col-span-2">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Gestion des Médecins</h3>
                            <p class="text-xs text-slate-500">Activer, désactiver ou supprimer un médecin</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    <th class="pb-3">Nom</th>
                                    <th class="pb-3">Spécialité</th>
                                    <th class="pb-3">RDV</th>
                                    <th class="pb-3">Statut</th>
                                    <th class="pb-3 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                            <?php if (!empty($doctorStats)): ?>
                                <?php foreach ($doctorStats as $doc): ?>
                                    <tr>
                                        <td class="py-3 font-medium"><?= htmlspecialchars($doc['nom']) ?></td>
                                        <td class="py-3 text-slate-500 text-xs"><?= htmlspecialchars($doc['specialite']) ?></td>
                                        <td class="py-3">
                                            <span class="text-xs">✅ <?= $doc['termines'] ?> / ❌ <?= $doc['annules'] ?></span>
                                        </td>
                                        <td class="py-3">
                                            <?php if (($doc['status'] ?? 'actif') === 'actif'): ?>
                                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Actif</span>
                                            <?php else: ?>
                                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">Désactivé</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3">
                                            <?php
                                            // Retrouver doctor_id depuis doctorsList
                                            $dInfo = null;
                                            foreach ($doctorsList as $d) {
                                                if ($d['nom'] === $doc['nom']) { $dInfo = $d; break; }
                                            }
                                            if ($dInfo):
                                            ?>
                                            <div class="flex justify-center gap-2">
                                                <!-- Toggle statut -->
                                                <form action="../../src/Controller/admin_controller.php" method="POST">
                                                    <input type="hidden" name="action"    value="change_status">
                                                    <input type="hidden" name="doctor_id" value="<?= $dInfo['id_doctor'] ?>">
                                                    <input type="hidden" name="status"    value="<?= ($dInfo['status'] ?? 'actif') === 'actif' ? 'desactive' : 'actif' ?>">
                                                    <button type="submit"
                                                            class="bg-yellow-500 text-white px-2 py-1 rounded text-xs hover:bg-yellow-600">
                                                        <?= ($dInfo['status'] ?? 'actif') === 'actif' ? 'Désactiver' : 'Activer' ?>
                                                    </button>
                                                </form>
                                                <!-- Supprimer -->
                                                <form action="../../src/Controller/admin_controller.php" method="POST"
                                                      onsubmit="return confirm('Supprimer ce médecin ?')">
                                                    <input type="hidden" name="action"  value="delete_doctor">
                                                    <input type="hidden" name="user_id" value="<?= $dInfo['user_id'] ?>">
                                                    <button type="submit"
                                                            class="bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-700">
                                                        Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">Aucun médecin trouvé.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Actions rapides + Spécialités -->
                <div class="space-y-6">

                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-900 mb-4">Actions Rapides</h3>
                        <div class="space-y-3">
                            <button id="btn-add-doctor"
                                    class="flex w-full items-center gap-3 rounded-xl bg-slate-900 p-3.5 text-left text-sm font-semibold text-white hover:bg-slate-800 transition">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-800 text-teal-400">
                                    <i class="fa-solid fa-user-plus"></i>
                                </span>
                                <div>
                                    <p>Ajouter un Médecin</p>
                                    <p class="text-xs font-normal text-slate-400">Créer un profil avec spécialité</p>
                                </div>
                                <i class="fa-solid fa-chevron-right ml-auto text-slate-500 text-xs"></i>
                            </button>

                            <button id="btn-add-specialty"
                                    class="flex w-full items-center gap-3 rounded-xl border border-slate-200 bg-white p-3.5 text-left text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-teal-600">
                                    <i class="fa-solid fa-folder-plus"></i>
                                </span>
                                <div>
                                    <p>Nouvelle Spécialité</p>
                                    <p class="text-xs font-normal text-slate-400">Mettre à jour les filtres</p>
                                </div>
                                <i class="fa-solid fa-chevron-right ml-auto text-slate-400 text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Liste spécialités -->
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm font-bold text-slate-900">Spécialités (<?= count($specialites) ?>)</h4>
                        </div>
                        <div class="space-y-2">
                            <?php foreach ($specialites as $sp): ?>
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center rounded-xl bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                                        <?= htmlspecialchars($sp['nom']) ?>
                                    </span>
                                    <form action="../../src/Controller/admin_controller.php" method="POST"
                                          onsubmit="return confirm('Supprimer cette spécialité ?')">
                                        <input type="hidden" name="action"        value="delete_specialite">
                                        <input type="hidden" name="specialite_id" value="<?= $sp['id'] ?>">
                                        <button type="submit" class="text-red-400 hover:text-red-600 text-xs transition">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Patients -->
                    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Total Patients</p>
                            <p class="text-3xl font-bold text-slate-900"><?= $totalPatients ?></p>
                        </div>
                        <div class="h-12 w-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                            <i class="fa-solid fa-users text-xl"></i>
                        </div>
                    </div>

                </div>
            </div>

        </main>
    </div>
</div>

<!-- MODAL AJOUTER MÉDECIN -->
<div id="modal-doctor" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
    <div class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl transform scale-95 transition-transform duration-200 ease-out" id="modal-doctor-inner">

        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                    <i class="fa-solid fa-user-doctor text-lg"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Nouveau Médecin</h3>
                    <p class="text-xs text-slate-500">Créer un compte praticien</p>
                </div>
            </div>
            <button id="close-doctor-modal" class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-2 rounded-lg transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="../../src/Controller/admin_controller.php" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="add_doctor">

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nom Complet</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-regular fa-user"></i></span>
                    <input type="text" name="doctor_name" required placeholder="Dr. Prénom Nom"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm outline-none focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" required placeholder="nom@medflow.com"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm outline-none focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Mot de passe</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm outline-none focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 transition">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Spécialité <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-solid fa-stethoscope"></i></span>
                        <select name="specialite_id" required
                                class="w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-8 text-sm outline-none focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 transition">
                            <option value="">Choisir…</option>
                            <?php foreach ($specialites as $sp): ?>
                                <option value="<?= $sp['id'] ?>"><?= htmlspecialchars($sp['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Statut</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-solid fa-toggle-on"></i></span>
                        <select name="status"
                                class="w-full appearance-none rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-8 text-sm outline-none focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 transition">
                            <option value="actif">Actif</option>
                            <option value="desactive">Désactivé</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5 mt-4">
                <button type="button" id="cancel-doctor-modal"
                        class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Annuler
                </button>
                <button type="submit"
                        class="rounded-xl bg-teal-600 px-6 py-3 text-sm font-semibold text-white hover:bg-teal-700 shadow-lg shadow-teal-500/20 transition">
                    Créer le Compte
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL NOUVELLE SPÉCIALITÉ -->
<div id="modal-specialty" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden">
    <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl transform scale-95 transition-transform duration-200 ease-out" id="modal-specialty-inner">

        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                    <i class="fa-solid fa-stethoscope text-lg"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Nouvelle Spécialité</h3>
                    <p class="text-xs text-slate-500">Ajouter un filtre de recherche</p>
                </div>
            </div>
            <button id="close-specialty-modal" class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-2 rounded-lg transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="../../src/Controller/admin_controller.php" method="POST">
            <input type="hidden" name="action" value="add_specialite">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nom de la Spécialité</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-solid fa-tag"></i></span>
                    <input type="text" name="specialite_name" required placeholder="Ex: Gynécologie, Neurologie"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-10 pr-4 text-sm outline-none focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10 transition">
                </div>
            </div>
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5 mt-5">
                <button type="button" id="cancel-specialty-modal"
                        class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Annuler
                </button>
                <button type="submit"
                        class="rounded-xl bg-teal-600 px-6 py-3 text-sm font-semibold text-white hover:bg-teal-700 shadow-lg shadow-teal-500/20 transition">
                    Ajouter
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(modal, inner) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        setTimeout(() => { inner.classList.replace('scale-95', 'scale-100'); }, 10);
    }
    function closeModal(modal, inner) {
        inner.classList.replace('scale-100', 'scale-95');
        setTimeout(() => { modal.classList.add('hidden'); document.body.style.overflow = ''; }, 200);
    }

    const mDoctor   = document.getElementById('modal-doctor');
    const mDoctorIn = document.getElementById('modal-doctor-inner');
    const mSpec     = document.getElementById('modal-specialty');
    const mSpecIn   = document.getElementById('modal-specialty-inner');

    document.getElementById('btn-add-doctor').addEventListener('click',      () => openModal(mDoctor, mDoctorIn));
    document.getElementById('sidebar-add-doctor').addEventListener('click',  (e) => { e.preventDefault(); openModal(mDoctor, mDoctorIn); });
    document.getElementById('close-doctor-modal').addEventListener('click',  () => closeModal(mDoctor, mDoctorIn));
    document.getElementById('cancel-doctor-modal').addEventListener('click', () => closeModal(mDoctor, mDoctorIn));

    document.getElementById('btn-add-specialty').addEventListener('click',      () => openModal(mSpec, mSpecIn));
    document.getElementById('sidebar-add-specialty').addEventListener('click',  (e) => { e.preventDefault(); openModal(mSpec, mSpecIn); });
    document.getElementById('close-specialty-modal').addEventListener('click',  () => closeModal(mSpec, mSpecIn));
    document.getElementById('cancel-specialty-modal').addEventListener('click', () => closeModal(mSpec, mSpecIn));

    window.addEventListener('click', (e) => {
        if (e.target === mDoctor) closeModal(mDoctor, mDoctorIn);
        if (e.target === mSpec)   closeModal(mSpec,   mSpecIn);
    });
</script>

</body>
</html>
