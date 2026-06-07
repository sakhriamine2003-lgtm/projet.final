<?php
// config/database.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$dbname = 'medflow';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die("Connexion échouée : " . $e->getMessage());
}

// ─── Helpers de session ────────────────────────────────────────────────────

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function currentRole(): string {
    return $_SESSION['role'] ?? '';
}

function requireRole(string $role): void {
    if (!isLoggedIn() || currentRole() !== $role) {
        header('Location: medflow/templates/auth/login.php');
        exit;
    }
}

function currentUserId(): int {
    return (int)($_SESSION['user_id'] ?? 0);
}

// Pour le médecin : id dans la table doctor
function currentDoctorId(): int {
    return (int)($_SESSION['doctor_id'] ?? 0);
}

// Pour le patient : id dans la table patient
function currentPatientId(): int {
    return (int)($_SESSION['patient_id'] ?? 0);
}
