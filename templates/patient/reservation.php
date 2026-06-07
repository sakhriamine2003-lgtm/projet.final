<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Patient');

$patient_id = currentPatientId(); // ← session, plus de valeur codée en dur
$doctor_id  = (int)($_GET['id'] ?? 0);

if (!$doctor_id) {
    header('Location: rechercher-medecin.php');
    exit;
}

// Infos du médecin
$stmt = $pdo->prepare("
    SELECT user.nom, specialite.nom AS specialite
    FROM doctor
    JOIN user       ON doctor.user_id       = user.id
    JOIN specialite ON doctor.specialite_id = specialite.id
    WHERE doctor.id_doctor = ?
");
$stmt->execute([$doctor_id]);
$medecin = $stmt->fetch();

if (!$medecin) {
    die('Médecin introuvable.');
}

// Créneaux disponibles
$stmt = $pdo->prepare("
    SELECT * FROM disponibilite
    WHERE id_medcin = ? AND disponible = 1
    ORDER BY date_debut ASC
");
$stmt->execute([$doctor_id]);
$creneaux = $stmt->fetchAll();

$message = '';
$error   = '';

if (isset($_POST['reserver'])) {
    $disponibilite_id = (int)($_POST['disponibilite'] ?? 0);

    if ($disponibilite_id) {
        // Vérification que le créneau est toujours libre (race condition)
        $check = $pdo->prepare("SELECT id FROM disponibilite WHERE id = ? AND disponible = 1");
        $check->execute([$disponibilite_id]);

        if ($check->fetch()) {
            // Insérer le rendez-vous
            $pdo->prepare("
                INSERT INTO rendezvous (statut, patient_id, disponibilite_id)
                VALUES ('en_attente', ?, ?)
            ")->execute([$patient_id, $disponibilite_id]);

            // Marquer le créneau comme indisponible
            $pdo->prepare("UPDATE disponibilite SET disponible = 0 WHERE id = ?")
                ->execute([$disponibilite_id]);

            $message = 'Rendez-vous réservé avec succès ! Le médecin confirmera votre rendez-vous.';

            // Rafraîchir les créneaux
            $stmt->execute([$doctor_id]);
            $creneaux = $stmt->fetchAll();
        } else {
            $error = 'Ce créneau vient d\'être réservé par quelqu\'un d\'autre. Veuillez en choisir un autre.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réservation – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body{font-family:'DM Sans',sans-serif;} h1{font-family:'DM Serif Display',serif;}</style>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="max-w-2xl mx-auto p-8">

    <div class="flex items-center justify-between mb-6">
        <a href="rechercher-medecin.php" class="text-sm text-gray-500 hover:text-gray-700">← Retour à la recherche</a>
    </div>

    <div class="bg-white rounded-2xl shadow p-8">

        <!-- En-tête médecin -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center text-4xl mx-auto mb-3">
                👨‍⚕️
            </div>
            <h1 class="text-2xl text-gray-800"><?= htmlspecialchars($medecin['nom']) ?></h1>
            <span class="inline-block mt-1 px-3 py-1 bg-green-50 text-green-700 text-sm font-medium rounded-full">
                <?= htmlspecialchars($medecin['specialite']) ?>
            </span>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-6">
                ✅ <?= htmlspecialchars($message) ?>
                <div class="mt-3">
                    <a href="mes-rdv.php" class="font-semibold underline">Voir mes rendez-vous →</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($creneaux)): ?>
            <form method="POST">
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    Choisir un créneau disponible
                </label>

                <!-- Grille des créneaux -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                    <?php foreach ($creneaux as $i => $c): ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="disponibilite" value="<?= $c['id'] ?>"
                                   class="sr-only peer" <?= $i === 0 ? 'checked' : '' ?>>
                            <div class="border-2 border-gray-200 peer-checked:border-green-500 peer-checked:bg-green-50
                                        rounded-xl p-3 transition text-sm hover:border-green-300">
                                <p class="font-semibold text-gray-800">
                                    <?= date('D d/m/Y', strtotime($c['date_debut'])) ?>
                                </p>
                                <p class="text-gray-500">
                                    <?= date('H:i', strtotime($c['date_debut'])) ?>
                                    → <?= date('H:i', strtotime($c['date_fin'])) ?>
                                </p>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>

                <button type="submit" name="reserver"
                        class="w-full bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-semibold transition shadow">
                    Confirmer la réservation
                </button>
            </form>
        <?php else: ?>
            <div class="bg-amber-50 border border-amber-200 text-amber-700 rounded-xl p-4 text-center">
                <p class="font-semibold">Aucun créneau disponible</p>
                <p class="text-sm mt-1">Ce médecin n'a pas de créneaux libres pour le moment.</p>
            </div>
            <div class="mt-4 text-center">
                <a href="rechercher-medecin.php"
                   class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-xl transition">
                    Chercher un autre médecin
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>
</body>
</html>
