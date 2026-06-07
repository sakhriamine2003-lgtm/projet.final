<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Doctor');

$id_medcin = currentDoctorId();
$id_rdv    = (int)($_GET['id'] ?? 0);

// Récupérer le RDV + vérifier qu'il appartient à ce médecin
$q = $pdo->prepare("
    SELECT rendezvous.*, user.nom AS patient_nom, user.email,
           ordonnance.contenu AS ordonnance_contenu
    FROM rendezvous
    JOIN patient       ON rendezvous.patient_id      = patient.id_patient
    JOIN user          ON patient.user_id             = user.id
    JOIN disponibilite ON rendezvous.disponibilite_id = disponibilite.id
    LEFT JOIN ordonnance ON rendezvous.id = ordonnance.rendezVous_id
    WHERE rendezvous.id = ? AND disponibilite.id_medcin = ?
");
$q->execute([$id_rdv, $id_medcin]);
$rdv = $q->fetch();

if (!$rdv) {
    die('Rendez-vous introuvable ou accès non autorisé.');
}

$message = '';

if (isset($_POST['save'])) {
    $contenu = trim($_POST['contenu'] ?? '');

    // Upsert : insert ou update
    $exist = $pdo->prepare("SELECT id FROM ordonnance WHERE rendezVous_id = ?");
    $exist->execute([$id_rdv]);

    if ($exist->fetch()) {
        $pdo->prepare("UPDATE ordonnance SET contenu = ? WHERE rendezVous_id = ?")
            ->execute([$contenu, $id_rdv]);
    } else {
        $pdo->prepare("INSERT INTO ordonnance (contenu, rendezVous_id) VALUES (?, ?)")
            ->execute([$contenu, $id_rdv]);
    }

    // Passer le RDV à "termine"
    $pdo->prepare("UPDATE rendezvous SET statut = 'termine' WHERE id = ?")
        ->execute([$id_rdv]);

    $message = 'Ordonnance enregistrée et consultation clôturée.';
    $rdv['ordonnance_contenu'] = $contenu;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ordonnance – MedFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body{font-family:'DM Sans',sans-serif;}
        h1{font-family:'DM Serif Display',serif;}
        @media print {
            .no-print { display:none; }
            .print-only { display:block; }
            body { background: white; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
<div class="relative max-w-2xl w-full bg-white shadow-xl rounded-2xl p-8">

    <div class="no-print flex justify-between items-center mb-6">
        <a href="dashboard.php" class="text-slate-500 hover:text-slate-700 text-sm">← Retour</a>
    </div>

    <h1 class="text-3xl text-blue-600 mb-2 text-center">Ordonnance Médicale</h1>
    <p class="text-center text-slate-500 text-sm mb-6">
        Patient : <strong class="text-slate-800"><?= htmlspecialchars($rdv['patient_nom']) ?></strong>
    </p>

    <?php if ($message): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-3 mb-5 text-sm">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="no-print">
        <textarea name="contenu" rows="12"
                  class="w-full border-2 border-blue-200 focus:border-blue-500 outline-none p-4 rounded-lg mb-4 text-sm"
                  placeholder="Écrire l'ordonnance…"><?= htmlspecialchars($rdv['ordonnance_contenu'] ?? '') ?></textarea>

        <div class="flex gap-3">
            <button type="submit" name="save"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                Enregistrer & clôturer
            </button>
            <button type="button" onclick="window.print()"
                    class="flex-1 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                Imprimer
            </button>
        </div>
    </form>

    <!-- Version imprimable -->
    <div class="print-only hidden">
        <pre class="text-sm whitespace-pre-wrap"><?= htmlspecialchars($rdv['ordonnance_contenu'] ?? '') ?></pre>
    </div>

</div>
</body>
</html>
