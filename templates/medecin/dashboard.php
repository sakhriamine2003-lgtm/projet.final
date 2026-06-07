<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Doctor'); // ← sécurité RBAC

$id_medcin = currentDoctorId(); // ← depuis la session, plus de valeur codée en dur

// Totaux
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS total
    FROM rendezvous
    JOIN disponibilite ON rendezvous.disponibilite_id = disponibilite.id
    WHERE disponibilite.id_medcin = ?
");
$stmt->execute([$id_medcin]);
$rdv_total = $stmt->fetch()['total'];

foreach (['en_attente', 'confirme', 'annule'] as $statut) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) AS total
        FROM rendezvous
        JOIN disponibilite ON rendezvous.disponibilite_id = disponibilite.id
        WHERE disponibilite.id_medcin = ? AND rendezvous.statut = ?
    ");
    $stmt->execute([$id_medcin, $statut]);
    $$statut = $stmt->fetch()['total'];
}

// Liste des rendez-vous
$stmt = $pdo->prepare("
    SELECT rendezvous.*, user.nom, user.email,
           disponibilite.date_debut, disponibilite.date_fin
    FROM rendezvous
    JOIN patient       ON rendezvous.patient_id      = patient.id_patient
    JOIN user          ON patient.user_id             = user.id
    JOIN disponibilite ON rendezvous.disponibilite_id = disponibilite.id
    WHERE disponibilite.id_medcin = ?
    ORDER BY disponibilite.date_debut DESC
");
$stmt->execute([$id_medcin]);
$rdvs = $stmt->fetchAll();

$badges = [
    'en_attente' => ['cls' => 'bg-yellow-100 text-yellow-700', 'label' => 'En attente'],
    'confirme'   => ['cls' => 'bg-green-100  text-green-700',  'label' => 'Confirmé'],
    'annule'     => ['cls' => 'bg-red-100    text-red-600',    'label' => 'Annulé'],
    'termine'    => ['cls' => 'bg-slate-100  text-slate-600',  'label' => 'Terminé'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Médecin – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif;} h1,h2{font-family:'DM Serif Display',serif;}</style>
</head>
<body class="bg-slate-100 min-h-screen">
<div class="max-w-7xl mx-auto p-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl text-slate-800">Dashboard Médecin</h1>
            <p class="text-slate-500 text-sm mt-1">Bonjour, <?= htmlspecialchars($_SESSION['nom']) ?></p>
        </div>
        <div class="flex gap-3">
            <a href="planning.php"     class="bg-blue-600  text-white px-4 py-2 rounded-lg hover:bg-blue-700  transition text-sm">Planning</a>
            <a href="rendez-vous.php"  class="bg-slate-600 text-white px-4 py-2 rounded-lg hover:bg-slate-700 transition text-sm">Rendez-vous</a>
            <a href="../auth/logout.php" class="bg-red-100 text-red-600 px-4 py-2 rounded-lg hover:bg-red-200 transition text-sm">Déconnexion</a>
        </div>
    </div>

    <!-- CARTES STATS -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
            <p class="text-sm text-slate-500 mb-1">Total RDV</p>
            <h2 class="text-4xl font-bold text-blue-600"><?= $rdv_total ?></h2>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-400">
            <p class="text-sm text-slate-500 mb-1">En attente</p>
            <h2 class="text-4xl font-bold text-yellow-500"><?= $en_attente ?></h2>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
            <p class="text-sm text-slate-500 mb-1">Confirmés</p>
            <h2 class="text-4xl font-bold text-green-600"><?= $confirme ?></h2>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-400">
            <p class="text-sm text-slate-500 mb-1">Annulés</p>
            <h2 class="text-4xl font-bold text-red-500"><?= $annule ?></h2>
        </div>
    </div>

    <!-- TABLEAU RDV -->
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-xl font-bold mb-5 text-slate-800">Mes rendez-vous</h2>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <th class="text-left p-3">Début</th>
                    <th class="text-left p-3">Fin</th>
                    <th class="text-left p-3">Patient</th>
                    <th class="text-left p-3">Statut</th>
                    <th class="text-left p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rdvs as $r): ?>
                <tr class="border-b hover:bg-slate-50 transition">
                    <td class="p-3"><?= htmlspecialchars($r['date_debut']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($r['date_fin']) ?></td>
                    <td class="p-3 font-medium"><?= htmlspecialchars($r['nom']) ?></td>
                    <td class="p-3">
                        <?php $b = $badges[$r['statut']] ?? ['cls'=>'bg-gray-100 text-gray-600','label'=>$r['statut']]; ?>
                        <span class="px-2 py-1 rounded-full text-xs font-medium <?= $b['cls'] ?>">
                            <?= $b['label'] ?>
                        </span>
                    </td>
                    <td class="p-3 flex gap-2">
                        <?php if ($r['statut'] === 'en_attente'): ?>
                            <a href="valider-rdv.php?id=<?= $r['id'] ?>&action=confirme"
                               class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600">
                                Valider
                            </a>
                            <a href="valider-rdv.php?id=<?= $r['id'] ?>&action=annule"
                               class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600">
                                Annuler
                            </a>
                        <?php endif; ?>
                        <?php if ($r['statut'] === 'confirme'): ?>
                            <a href="valider-rdv.php?id=<?= $r['id'] ?>&action=termine"
                               class="bg-slate-500 text-white px-2 py-1 rounded text-xs hover:bg-slate-600">
                                Terminer
                            </a>
                            <a href="ordonnance.php?id=<?= $r['id'] ?>"
                               class="bg-blue-500 text-white px-2 py-1 rounded text-xs hover:bg-blue-600">
                                Ordonnance
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
