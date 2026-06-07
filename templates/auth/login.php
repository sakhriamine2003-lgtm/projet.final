<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("
        SELECT u.id, u.nom, u.email, u.password,
               r.nom_role AS role,
               d.id_doctor,
               p.id_patient
        FROM user u
        JOIN role r ON u.role_id = r.id_role
        LEFT JOIN doctor d ON d.user_id = u.id
        LEFT JOIN patient p ON p.user_id = u.id
        WHERE u.email = ?
    ");

    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['doctor_id'] = $user['id_doctor'];
        $_SESSION['patient_id'] = $user['id_patient'];

        switch ($user['role']) {

            case 'Admin':
                header('Location: /medflow/templates/admin/dashboard.php');
                exit;

            case 'Doctor':
                header('Location: /medflow/templates/medecin/dashboard.php');
                exit;

            case 'Patient':
                header('Location: /medflow/templates/patient/dashboard_patient.php');
                exit;

            default:
                $error = 'Rôle utilisateur non reconnu.';
        }

    } else {
        $error = 'Email ou mot de passe incorrect.';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MedFlow – Connexion</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }

        h1, h2 {
            font-family: 'DM Serif Display', serif;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4">

<div class="w-full max-w-md">

    <!-- Logo -->
    <div class="text-center mb-8">
        <h1 class="text-4xl text-white mb-1">MedFlow</h1>
        <p class="text-slate-400 text-sm">
            Gestion de rendez-vous médicaux
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-2xl p-8">

        <h2 class="text-2xl text-slate-800 mb-6">
            Connexion
        </h2>

        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 mb-5 text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                    Adresse e-mail
                </label>

                <input
                    type="email"
                    name="email"
                    required
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    placeholder="vous@exemple.com"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                    Mot de passe
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition">
            </div>

            <button
                type="submit"
                class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 rounded-xl transition shadow-lg shadow-teal-500/20">
                Se connecter
            </button>

        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-400 space-y-1">

            <p class="font-semibold text-slate-500 mb-2">
                Comptes de test (mot de passe : <code>password</code>)
            </p>

            <p>Admin : admin@medflow.com</p>
            <p>Médecin : hassan@medflow.com / sara@medflow.com</p>
            <p>Patient : yassine@medflow.com / omar@medflow.com</p>

        </div>

    </div>

</div>

</body>
</html>