<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Doctor');

$id_medcin = currentDoctorId();
$id_rdv    = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT rendezvous.*, user.nom AS patient_nom, user.email,
           disponibilite.date_debut, disponibilite.date_fin
    FROM rendezvous
    JOIN patient       ON patient.id_patient      = rendezvous.patient_id
    JOIN user          ON user.id                  = patient.user_id
    JOIN disponibilite ON disponibilite.id         = rendezvous.disponibilite_id
    WHERE disponibilite.id_medcin = ?
    ORDER BY disponibilite.date_debut ASC
");
$stmt->execute([$id_medcin]);
$rdvs = $stmt->fetchAll();

$detail = null;
foreach ($rdvs as $r) {
    if ($r['id'] == $id_rdv) { $detail = $r; break; }
}

$badges = [
    'en_attente' => 'bg-yellow-100 text-yellow-700',
    'confirme'   => 'bg-green-100  text-green-700',
    'annule'     => 'bg-red-100    text-red-600',
    'termine'    => 'bg-slate-100  text-slate-600',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rendez-vous – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif;} h1,h2{font-family:'DM Serif Display',serif;}</style>
</head>
<body class="bg-slate-100 min-h-screen p-6">
<div class="max-w-5xl mx-auto">

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl text-slate-800">Rendez-vous</h1>
        <a href="dashboard.php" class="text-slate-500 hover:text-slate-700 text-sm">← Dashboard</a>
    </div>

    <div class="grid grid-cols-3 gap-6">

        <!-- Liste -->
        <div class="col-span-2 bg-white rounded-xl shadow-sm p-4 space-y-2">
            <?php foreach ($rdvs as $r): ?>
                <?php $active = ($r['id'] == $id_rdv) ? 'bg-blue-50 border-blue-400' : 'border-slate-100 hover:bg-slate-50'; ?>
                <a href="?id=<?= $r['id'] ?>"
                   class="flex items-center justify-between border rounded-xl px-4 py-3 transition <?= $active ?>">
                    <div>
                        <p class="font-medium text-slate-800"><?= htmlspecialchars($r['patient_nom']) ?></p>
                        <p class="text-xs text-slate-400"><?= htmlspecialchars($r['date_debut']) ?></p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full font-medium <?= $badges[$r['statut']] ?? 'bg-gray-100 text-gray-600' ?>">
                        <?= htmlspecialchars($r['statut']) ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Détail -->
        <div class="bg-white rounded-xl shadow-sm p-5">
            <?php if ($detail): ?>
                <h2 class="text-xl text-slate-800 mb-4">Détail</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-slate-500">Patient</span>
                        <span class="font-semibold"><?= htmlspecialchars($detail['patient_nom']) ?></span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-slate-500">Email</span>
                        <span><?= htmlspecialchars($detail['email']) ?></span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-slate-500">Début</span>
                        <span><?= htmlspecialchars($detail['date_debut']) ?></span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="text-slate-500">Fin</span>
                        <span><?= htmlspecialchars($detail['date_fin']) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Statut</span>
                        <span class="px-2 py-1 rounded-full text-xs font-medium <?= $badges[$detail['statut']] ?? '' ?>">
                            <?= htmlspecialchars($detail['statut']) ?>
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-5 space-y-2">
                    <?php if ($detail['statut'] === 'en_attente'): ?>
                        <a href="valider-rdv.php?id=<?= $detail['id'] ?>&action=confirme"
                           class="block text-center bg-green-500 text-white py-2 rounded-lg text-sm hover:bg-green-600 transition">
                            ✓ Valider
                        </a>
                        <a href="valider-rdv.php?id=<?= $detail['id'] ?>&action=annule"
                           class="block text-center bg-red-500 text-white py-2 rounded-lg text-sm hover:bg-red-600 transition">
                            ✗ Annuler
                        </a>
                    <?php endif; ?>
                    <?php if ($detail['statut'] === 'confirme'): ?>
                        <a href="ordonnance.php?id=<?= $detail['id'] ?>"
                           class="block text-center bg-blue-500 text-white py-2 rounded-lg text-sm hover:bg-blue-600 transition">
                            📄 Ordonnance
                        </a>
                        <a href="valider-rdv.php?id=<?= $detail['id'] ?>&action=termine"
                           class="block text-center bg-slate-500 text-white py-2 rounded-lg text-sm hover:bg-slate-600 transition">
                            ✔ Terminer
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p class="text-slate-400 text-sm text-center mt-10">Sélectionnez un rendez-vous</p>
            <?php endif; ?>
        </div>

    </div>
</div>
</body>
</html>
