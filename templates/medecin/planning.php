<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Doctor');

$id_medcin = currentDoctorId();

$sql = "
SELECT r.*, u.nom AS patient_nom, d.date_debut, d.date_fin
FROM rendezvous r
JOIN patient p ON p.id_patient = r.patient_id
JOIN user u ON u.id = p.user_id
JOIN disponibilite d ON d.id = r.disponibilite_id
WHERE d.id_medcin = ?
ORDER BY d.date_debut
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_medcin]);
$rdvs = $stmt->fetchAll();

$couleurs = [
    'en_attente' => 'bg-yellow-100',
    'confirme'   => 'bg-green-100',
    'annule'     => 'bg-red-100',
    'termine'    => 'bg-gray-100'
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Planning</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-5">

<h1 class="text-2xl font-bold mb-5">Planning</h1>

    <?php foreach ($rdvs as $r): ?>
        <div class="<?= $couleurs[$r['statut']] ?> p-4 mb-3 rounded">
            <b><?= ($r['patient_nom']) ?></b><br>

            <?= $r['date_debut'] ?> →
            <?= $r['date_fin'] ?><br>

            Statut : <?=($r['statut']) ?>
        </div>
    <?php endforeach; ?>

</body>
</html>