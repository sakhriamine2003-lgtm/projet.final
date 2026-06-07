<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Doctor');

$id_medcin = currentDoctorId();

$stmt = $pdo->prepare("
    SELECT rendezvous.*, user.nom AS patient_nom,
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

$couleurs = [
    'en_attente' => 'bg-yellow-100 border-l-4 border-yellow-400 text-yellow-800',
    'confirme'   => 'bg-green-100  border-l-4 border-green-500  text-green-800',
    'annule'     => 'bg-red-100    border-l-4 border-red-400    text-red-800',
    'termine'    => 'bg-slate-100  border-l-4 border-slate-400  text-slate-700',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Planning – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif;} h1,h2{font-family:'DM Serif Display',serif;}</style>
</head>
<body class="bg-slate-100 min-h-screen p-6">

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl text-slate-800">Planning</h1>
        <a href="dashboard.php" class="text-slate-500 hover:text-slate-700 text-sm">← Dashboard</a>
    </div>

    <!-- Légende -->
    <div class="flex gap-3 mb-6 flex-wrap">
        <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700 font-medium">En attente</span>
        <span class="px-3 py-1 rounded-full text-xs bg-green-100  text-green-700  font-medium">Confirmé</span>
        <span class="px-3 py-1 rounded-full text-xs bg-red-100    text-red-700    font-medium">Annulé</span>
        <span class="px-3 py-1 rounded-full text-xs bg-slate-100  text-slate-600  font-medium">Terminé</span>
    </div>

    <div class="space-y-3">
        <?php foreach ($rdvs as $r): ?>
            <?php $cls = $couleurs[$r['statut']] ?? 'bg-gray-100 border-l-4 border-gray-300 text-gray-700'; ?>
            <div class="<?= $cls ?> p-4 rounded-xl flex justify-between items-center">
                <div>
                    <p class="font-semibold"><?= htmlspecialchars($r['patient_nom']) ?></p>
                    <p class="text-sm opacity-80">
                        <?= htmlspecialchars($r['date_debut']) ?> → <?= htmlspecialchars($r['date_fin']) ?>
                    </p>
                </div>
                <span class="text-xs font-medium capitalize opacity-70"><?= htmlspecialchars($r['statut']) ?></span>
            </div>
        <?php endforeach; ?>
        <?php if (empty($rdvs)): ?>
            <p class="text-center text-slate-400 py-10">Aucun rendez-vous.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
