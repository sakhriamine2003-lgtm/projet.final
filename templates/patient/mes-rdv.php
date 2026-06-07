<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Patient');

$patient_id = currentPatientId();

$stmt = $pdo->prepare("
    SELECT
        rendezvous.id,
        rendezvous.statut,
        rendezvous.dateCreation,
        user.nom      AS medecin_nom,
        specialite.nom AS specialite,
        disponibilite.date_debut,
        disponibilite.date_fin
    FROM rendezvous
    JOIN disponibilite ON rendezvous.disponibilite_id = disponibilite.id
    JOIN doctor        ON disponibilite.id_medcin     = doctor.id_doctor
    JOIN user          ON doctor.user_id              = user.id
    JOIN specialite    ON doctor.specialite_id        = specialite.id
    WHERE rendezvous.patient_id = ?
    ORDER BY disponibilite.date_debut DESC
");
$stmt->execute([$patient_id]);
$rdvs = $stmt->fetchAll();

$badges = [
    'en_attente' => 'bg-yellow-100 text-yellow-700',
    'confirme'   => 'bg-green-100  text-green-700',
    'annule'     => 'bg-red-100    text-red-600',
    'termine'    => 'bg-slate-100  text-slate-600',
];
$labels = [
    'en_attente' => 'En attente',
    'confirme'   => 'Confirmé',
    'annule'     => 'Annulé',
    'termine'    => 'Terminé',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Rendez-vous – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif;} h1{font-family:'DM Serif Display',serif;}</style>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="max-w-5xl mx-auto p-8">

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-4xl text-green-600">Mes Rendez-vous</h1>
        <a href="dashboard_patient.php" class="text-sm text-gray-500 hover:text-gray-700">← Dashboard</a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-green-500 text-white">
                <tr>
                    <th class="p-4 text-left">Médecin</th>
                    <th class="p-4 text-left">Spécialité</th>
                    <th class="p-4 text-left">Date RDV</th>
                    <th class="p-4 text-left">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            <?php foreach ($rdvs as $rdv): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 font-medium"><?= htmlspecialchars($rdv['medecin_nom']) ?></td>
                    <td class="p-4 text-gray-500"><?= htmlspecialchars($rdv['specialite']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($rdv['date_debut']) ?></td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium <?= $badges[$rdv['statut']] ?? 'bg-gray-100 text-gray-600' ?>">
                            <?= $labels[$rdv['statut']] ?? $rdv['statut'] ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($rdvs)): ?>
                <tr><td colspan="4" class="text-center p-8 text-gray-400">Aucun rendez-vous trouvé.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
