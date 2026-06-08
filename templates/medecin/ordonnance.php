<?php
require_once __DIR__ . '/../../config/database.php';

requireRole('Doctor');

$id_medcin = currentDoctorId();
$id_rdv = (int)($_GET['id'] ?? 0);



$q = $pdo->prepare("
    SELECT rendezvous.*, patient.id_patient, user.nom,ordonnance.id AS ordonnance_id,ordonnance.contenu
    FROM rendezvous
    JOIN patient ON rendezvous.patient_id = patient.id_patient
    JOIN user ON patient.user_id = user.id
    LEFT JOIN ordonnance ON rendezvous.id = ordonnance.rendezVous_id
    WHERE rendezvous.id = ?
");

$q->execute([$id_rdv]);
$r = $q->fetch(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ordonnance</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body
class="min-h-screen bg-gray-100 flex items-center justify-center p-6"
>

<div class="max-w-3xl w-full bg-white shadow-lg rounded-xl p-8">

    <h1 class="text-3xl font-bold text-center text-blue-600 mb-6">
        Ordonnance Médicale
    </h1>

    <div class="mb-5">
        <p>
            <strong>Patient :</strong>
            <?= htmlspecialchars($r['nom']) ?>
        </p>
    </div>
    <form method="POST">

        <textarea
            name="contenu"
            rows="12"
            class="w-full border rounded-lg p-4 mb-4"
            placeholder="Saisir l'ordonnance..."
        ><?= htmlspecialchars($r['contenu']) ?></textarea>

        <div class="flex gap-3">

            <button
                type="submit"
                name="save"
                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700"
            >
                Enregistrer
            </button>

            <button
                type="button"
                onclick="window.print()"
                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700"
            >
                Imprimer
            </button>

        </div>

    </form>

</div>

</body>
</html>