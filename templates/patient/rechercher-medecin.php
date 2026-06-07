<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Patient');

$search = trim($_GET['search'] ?? '');

// Filtre par spécialité uniquement si sélectionnée
$specialites_stmt = $pdo->query("SELECT id, nom FROM specialite ORDER BY nom");
$specialites = $specialites_stmt->fetchAll();

$where = "WHERE doctor.id_doctor IS NOT NULL";
$params = [];

if ($search !== '') {
    $where .= " AND (user.nom LIKE ? OR specialite.nom LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$stmt = $pdo->prepare("
    SELECT
        doctor.id_doctor,
        user.nom,
        specialite.nom AS specialite,
        specialite.description
    FROM doctor
    JOIN user      ON doctor.user_id       = user.id
    JOIN specialite ON doctor.specialite_id = specialite.id
    $where
    ORDER BY user.nom
");
$stmt->execute($params);
$doctors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rechercher un Médecin – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif;} h1{font-family:'DM Serif Display',serif;}</style>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="max-w-6xl mx-auto p-8">

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-4xl text-blue-700">Rechercher un Médecin</h1>
        <a href="dashboard_patient.php" class="text-sm text-gray-500 hover:text-gray-700">← Dashboard</a>
    </div>

    <!-- Barre de recherche -->
    <form method="GET" class="mb-8">
        <div class="flex gap-3">
            <input type="text" name="search"
                   value="<?= htmlspecialchars($search) ?>"
                   placeholder="Nom du médecin ou spécialité…"
                   class="flex-1 p-3 border border-gray-200 rounded-xl shadow-sm outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl shadow transition font-semibold">
                Rechercher
            </button>
            <?php if ($search): ?>
                <a href="rechercher-medecin.php"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-3 rounded-xl transition text-sm flex items-center">
                    Effacer
                </a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Filtres rapides par spécialité -->
    <div class="flex flex-wrap gap-2 mb-8">
        <a href="rechercher-medecin.php"
           class="px-4 py-1.5 rounded-full text-sm font-medium border transition
                  <?= $search === '' ? 'bg-blue-500 text-white border-blue-500' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300' ?>">
            Tous
        </a>
        <?php foreach ($specialites as $sp): ?>
            <a href="?search=<?= urlencode($sp['nom']) ?>"
               class="px-4 py-1.5 rounded-full text-sm font-medium border transition
                      <?= $search === $sp['nom'] ? 'bg-blue-500 text-white border-blue-500' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300' ?>">
                <?= htmlspecialchars($sp['nom']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Résultats -->
    <?php if (empty($doctors)): ?>
        <div class="text-center py-16 text-gray-400">
            <div class="text-5xl mb-4">🔍</div>
            <p class="text-lg">Aucun médecin trouvé pour "<strong><?= htmlspecialchars($search) ?></strong>"</p>
        </div>
    <?php else: ?>
        <p class="text-sm text-gray-500 mb-4"><?= count($doctors) ?> médecin(s) trouvé(s)</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($doctors as $doctor): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-3xl mx-auto mb-3">
                            👨‍⚕️
                        </div>
                        <h2 class="text-lg font-bold text-gray-800">
                            <?= htmlspecialchars($doctor['nom']) ?>
                        </h2>
                        <span class="inline-block mt-1 px-3 py-1 bg-blue-50 text-blue-600 text-xs font-medium rounded-full">
                            <?= htmlspecialchars($doctor['specialite']) ?>
                        </span>
                        <?php if ($doctor['description']): ?>
                            <p class="text-gray-400 text-xs mt-2"><?= htmlspecialchars($doctor['description']) ?></p>
                        <?php endif; ?>
                        <a href="reservation.php?id=<?= $doctor['id_doctor'] ?>"
                           class="inline-block mt-4 bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-xl font-semibold transition shadow-sm">
                            Voir les créneaux
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
