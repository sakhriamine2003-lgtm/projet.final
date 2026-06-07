<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Patient'); // ← RBAC

$patient_id = currentPatientId(); // ← session, plus de valeur codée en dur

$stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM rendezvous WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$total = $stmt->fetch()['total'];

$stmt2 = $pdo->prepare("SELECT COUNT(*) AS c FROM rendezvous WHERE patient_id = ? AND statut = 'confirme'");
$stmt2->execute([$patient_id]);
$confirmes = $stmt2->fetch()['c'];

$stmt3 = $pdo->prepare("SELECT COUNT(*) AS c FROM rendezvous WHERE patient_id = ? AND statut = 'en_attente'");
$stmt3->execute([$patient_id]);
$en_attente = $stmt3->fetch()['c'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Patient – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif;} h1,h2{font-family:'DM Serif Display',serif;}</style>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto p-8">

    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="text-4xl text-blue-700">Dashboard Patient</h1>
            <p class="text-gray-500 mt-1">Bonjour, <?= htmlspecialchars($_SESSION['nom']) ?></p>
        </div>
        <a href="../auth/logout.php" class="text-sm text-red-500 hover:text-red-700">Déconnexion</a>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
            <p class="text-gray-500 text-sm">Total rendez-vous</p>
            <p class="text-5xl font-bold text-blue-600 mt-2"><?= $total ?></p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
            <p class="text-gray-500 text-sm">Confirmés</p>
            <p class="text-5xl font-bold text-green-600 mt-2"><?= $confirmes ?></p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-400">
            <p class="text-gray-500 text-sm">En attente</p>
            <p class="text-5xl font-bold text-yellow-500 mt-2"><?= $en_attente ?></p>
        </div>
    </div>

    <!-- Navigation -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="rechercher-medecin.php"
           class="bg-blue-500 hover:bg-blue-600 text-white p-6 rounded-xl shadow text-center transition">
            <div class="text-3xl mb-2">🔍</div>
            <h3 class="font-bold text-lg">Rechercher un médecin</h3>
            <p class="text-sm opacity-80 mt-1">Trouver et réserver</p>
        </a>
        <a href="mes-rdv.php"
           class="bg-green-500 hover:bg-green-600 text-white p-6 rounded-xl shadow text-center transition">
            <div class="text-3xl mb-2">📅</div>
            <h3 class="font-bold text-lg">Mes rendez-vous</h3>
            <p class="text-sm opacity-80 mt-1">Consulter & suivre</p>
        </a>
        <a href="ordonnances_patient.php"
           class="bg-purple-500 hover:bg-purple-600 text-white p-6 rounded-xl shadow text-center transition">
            <div class="text-3xl mb-2">📄</div>
            <h3 class="font-bold text-lg">Mes ordonnances</h3>
            <p class="text-sm opacity-80 mt-1">Télécharger & imprimer</p>
        </a>
    </div>

</div>
</body>
</html>
