<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Patient');

$patient_id = currentPatientId();

$stmt = $pdo->prepare("
    SELECT
        ordonnance.id,
        ordonnance.contenu,
        ordonnance.dateCreation,
        user.nom AS medecin_nom
    FROM ordonnance
    JOIN rendezvous    ON ordonnance.rendezVous_id   = rendezvous.id
    JOIN disponibilite ON rendezvous.disponibilite_id = disponibilite.id
    JOIN doctor        ON disponibilite.id_medcin     = doctor.id_doctor
    JOIN user          ON doctor.user_id              = user.id
    WHERE rendezvous.patient_id = ?
    ORDER BY ordonnance.dateCreation DESC
");
$stmt->execute([$patient_id]);
$ordonnances = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Ordonnances – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body{font-family:'DM Sans',sans-serif;} h1,h2{font-family:'DM Serif Display',serif;}
        @media print { .no-print{display:none;} }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="max-w-5xl mx-auto p-8">

    <div class="flex items-center justify-between mb-8 no-print">
        <h1 class="text-4xl text-purple-600">Mes Ordonnances</h1>
        <a href="dashboard_patient.php" class="text-sm text-gray-500 hover:text-gray-700">← Dashboard</a>
    </div>

    <div class="grid gap-6">
    <?php foreach ($ordonnances as $o): ?>
        <div class="bg-white p-6 rounded-xl shadow">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-xl text-purple-600">Ordonnance</h2>
                    <p class="text-sm text-gray-500">
                        Dr <?= htmlspecialchars($o['medecin_nom']) ?> — <?= htmlspecialchars($o['dateCreation']) ?>
                    </p>
                </div>
                <button onclick="window.print()"
                        class="no-print bg-purple-100 hover:bg-purple-200 text-purple-700 px-3 py-1 rounded text-sm transition">
                    Imprimer
                </button>
            </div>
            <pre class="text-gray-700 text-sm whitespace-pre-wrap bg-gray-50 rounded-lg p-4"><?= htmlspecialchars($o['contenu']) ?></pre>
        </div>
    <?php endforeach; ?>
    <?php if (empty($ordonnances)): ?>
        <div class="text-center text-gray-400 py-10">Aucune ordonnance disponible.</div>
    <?php endif; ?>
    </div>

</div>
</body>
</html>
