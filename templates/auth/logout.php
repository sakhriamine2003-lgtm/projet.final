<?php
if (session_status() === PHP_SESSION_NONE) session_start();
session_destroy();
header('Location: medflow/templates/auth/login.php');
exit;
