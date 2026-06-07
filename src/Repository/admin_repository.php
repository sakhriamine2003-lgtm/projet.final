<?php
// src/Repository/admin_repository.php

class AdminRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // ── Médecins ────────────────────────────────────────────────────────────

    public function getAllDoctors(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                doctor.id_doctor,
                doctor.user_id,
                doctor.specialite_id,
                user.nom,
                user.email,
                specialite.nom AS specialite_nom,
                COALESCE(doctor.status, 'actif') AS status
            FROM doctor
            JOIN user       ON doctor.user_id       = user.id
            JOIN specialite ON doctor.specialite_id = specialite.id
            ORDER BY user.nom
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addDoctor(string $nom, string $email, string $password, int $specialite_id, string $status): bool
    {
        // 1. Créer l'utilisateur avec role Doctor (id_role = 2)
        $stmt = $this->pdo->prepare("
            INSERT INTO user (nom, email, password, role_id) VALUES (?, ?, ?, 2)
        ");
        $stmt->execute([$nom, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $user_id = (int)$this->pdo->lastInsertId();

        // 2. Créer l'entrée doctor
        $stmt = $this->pdo->prepare("
            INSERT INTO doctor (user_id, specialite_id, status) VALUES (?, ?, ?)
        ");
        return $stmt->execute([$user_id, $specialite_id, $status]);
    }

    public function changeStatus(int $doctor_id, string $status): bool
    {
        return $this->pdo->prepare("UPDATE doctor SET status = ? WHERE id_doctor = ?")
                         ->execute([$status, $doctor_id]);
    }

    public function deleteDoctor(int $user_id): bool
    {
        // Supprime le doctor + user en cascade (FK)
        // On supprime doctor d'abord pour respecter les FK
        $this->pdo->prepare("DELETE FROM doctor WHERE user_id = ?")->execute([$user_id]);
        return $this->pdo->prepare("DELETE FROM user WHERE id = ?")->execute([$user_id]);
    }

    // ── Spécialités ─────────────────────────────────────────────────────────

    public function getSpecialities(): array
    {
        return $this->pdo->query("SELECT id, nom, description FROM specialite ORDER BY nom")
                         ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addSpeciality(string $nom): bool
    {
        return $this->pdo->prepare("INSERT INTO specialite (nom) VALUES (?)")
                         ->execute([$nom]);
    }

    public function deleteSpeciality(int $id): bool
    {
        return $this->pdo->prepare("DELETE FROM specialite WHERE id = ?")
                         ->execute([$id]);
    }

    // ── Statistiques ────────────────────────────────────────────────────────

    public function countAppointments(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM rendezvous")
                              ->fetchColumn();
    }

    public function getCancelationRate(): float
    {
        $total   = $this->countAppointments();
        if ($total === 0) return 0.0;

        $annule = (int)$this->pdo->query("SELECT COUNT(*) FROM rendezvous WHERE statut = 'annule'")
                                  ->fetchColumn();
        return round($annule / $total * 100, 1);
    }

    public function countDoctors(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM doctor")->fetchColumn();
    }

    public function countPatients(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM patient")->fetchColumn();
    }

    // Stats par médecin pour tableau de bord
    public function getDoctorStats(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                user.nom,
                specialite.nom AS specialite,
                COUNT(rendezvous.id)                                          AS total_rdv,
                SUM(rendezvous.statut = 'termine')                            AS termines,
                SUM(rendezvous.statut = 'annule')                             AS annules,
                COALESCE(doctor.status, 'actif')                              AS status
            FROM doctor
            JOIN user       ON doctor.user_id       = user.id
            JOIN specialite ON doctor.specialite_id = specialite.id
            LEFT JOIN disponibilite ON disponibilite.id_medcin = doctor.id_doctor
            LEFT JOIN rendezvous    ON rendezvous.disponibilite_id = disponibilite.id
            GROUP BY doctor.id_doctor
            ORDER BY termines DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
