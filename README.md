# MedFlow — Corrections Appliquées

## Problèmes corrigés

### 1. Session & RBAC (problème principal)
**Avant** : `$id_medcin = 1` et `$patientId = 1` codés en dur dans chaque fichier.

**Après** : Tout passe par `config/database.php` qui centralise :
```php
requireRole('Doctor');          // ← bloque si pas connecté ou mauvais rôle
$id_medcin  = currentDoctorId();  // ← depuis $_SESSION['doctor_id']
$patient_id = currentPatientId(); // ← depuis $_SESSION['patient_id']
```

La session est remplie **une seule fois** au login :
```php
$_SESSION['user_id']    = $user['id'];
$_SESSION['nom']        = $user['nom'];
$_SESSION['role']       = $user['role'];      // Admin | Doctor | Patient
$_SESSION['doctor_id']  = $user['id_doctor']; // null si pas médecin
$_SESSION['patient_id'] = $user['id_patient'];// null si pas patient
```

### 2. Relation acteurs (Doctor/Patient séparés)
La table `user` est partagée, mais les IDs métier sont distincts :
- `doctor.id_doctor` ≠ `user.id`
- `patient.id_patient` ≠ `user.id`

Avant, le code confondait ces IDs. Maintenant la session stocke **les deux** :
- `$_SESSION['doctor_id']` = `doctor.id_doctor`
- `$_SESSION['patient_id']` = `patient.id_patient`

### 3. SQL — colonnes manquantes
Ajout de deux colonnes absentes du schéma original :
- `user.password VARCHAR(255)` — pour l'authentification
- `doctor.status VARCHAR(20)` — pour activer/désactiver un médecin

### 4. AdminRepository — suppression de la classe Database
Le repository utilisait `Database::getInstance()` (classe inexistante).
Remplacé par injection directe de `$pdo` :
```php
$repo = new AdminRepository($pdo);
```

### 5. Sécurité des actions médecin
Chaque action de changement de statut vérifie que le RDV appartient
bien au médecin connecté (anti-IDOR) :
```php
WHERE rendezvous.id = ? AND disponibilite.id_medcin = ?
```

## Structure des fichiers
```
config/
  database.php        ← PDO + helpers session (requireRole, currentDoctorId…)
src/
  Repository/
    admin_repository.php
  Controller/
    admin_controller.php
templates/
  auth/
    login.php
    logout.php
  admin/
    dashboard.php
  medecin/
    dashboard.php
    planning.php
    rendez-vous.php
    ordonnance.php
    valider-rdv.php
  patient/
    dashboard_patient.php
    mes-rdv.php
    ordonnances_patient.php
    rechercher-medecin.php
    reservation.php
medflow.sql             ← Schéma corrigé + données de test
```

## Comptes de test (mot de passe : `password`)
| Rôle    | Email                  |
|---------|------------------------|
| Admin   | admin@medflow.com      |
| Médecin | hassan@medflow.com     |
| Médecin | sara@medflow.com       |
| Patient | yassine@medflow.com    |
| Patient | omar@medflow.com       |
