<?php
require_once __DIR__ . '/../../config/database.php';
requireRole('Doctor');

$id_medcin = currentDoctorId();
$id_rdv    = (int)($_GET['id']     ?? 0);
$action    = $_GET['action'] ?? ''; // confirme | annule | termine

$allowed = ['confirme', 'annule', 'termine'];

if ($id_rdv && in_array($action, $allowed)) {
    // Vérification : le RDV appartient bien à CE médecin
    $check = $pdo->prepare("
        SELECT rendezvous.id, disponibilite.id AS dispo_id
        FROM rendezvous
        JOIN disponibilite ON rendezvous.disponibilite_id = disponibilite.id
        WHERE rendezvous.id = ? AND disponibilite.id_medcin = ?
    ");
    $check->execute([$id_rdv, $id_medcin]);
    $rdv = $check->fetch();

    if ($rdv) {
        // Mettre à jour le statut
        $pdo->prepare("UPDATE rendezvous SET statut = ? WHERE id = ?")
            ->execute([$action, $id_rdv]);

        // Si annulé → libérer le créneau
        if ($action === 'annule') {
            $pdo->prepare("UPDATE disponibilite SET disponible = 1 WHERE id = ?")
                ->execute([$rdv['dispo_id']]);
        }
    }
}

header('Location: dashboard.php');
exit;
