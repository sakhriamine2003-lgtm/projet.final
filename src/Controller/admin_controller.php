<?php
// src/Controller/admin_controller.php
require_once __DIR__ . '/../../config/database.php';
requireRole('Admin');

require_once __DIR__ . '/../Repository/admin_repository.php';
$repo = new AdminRepository($pdo);

$action = $_POST['action'] ?? '';

switch ($action) {

    case 'add_doctor':
        $nom          = trim($_POST['doctor_name'] ?? '');
        $email        = trim($_POST['email']        ?? '');
        $password     = $_POST['password']           ?? '';
        $specialite_id= (int)($_POST['specialite_id'] ?? 0);
        $status       = $_POST['status'] ?? 'actif';

        if ($nom && $email && $password && $specialite_id) {
            $repo->addDoctor($nom, $email, $password, $specialite_id, $status);
        }
        break;

    case 'change_status':
        $doctor_id = (int)($_POST['doctor_id'] ?? 0);
        $status    = $_POST['status'] ?? 'actif';
        if ($doctor_id) {
            $repo->changeStatus($doctor_id, $status);
        }
        break;

    case 'delete_doctor':
        $user_id = (int)($_POST['user_id'] ?? 0);
        if ($user_id) {
            $repo->deleteDoctor($user_id);
        }
        break;

    case 'add_specialite':
        $nom = trim($_POST['specialite_name'] ?? '');
        if ($nom) {
            $repo->addSpeciality($nom);
        }
        break;

    case 'delete_specialite':
        $id = (int)($_POST['specialite_id'] ?? 0);
        if ($id) {
            $repo->deleteSpeciality($id);
        }
        break;
}

header('Location: ../medflow/templates/admin/dashboard.php');
exit;
