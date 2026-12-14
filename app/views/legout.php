<?php
require_once __DIR__ . '/../../config/config.php';

// Vérifier si la session est active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Supprimer toutes les variables de session
$_SESSION = [];

// Détruire la session
session_destroy();

// Supprimer le cookie de session s’il existe (optionnel mais recommandé)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Rediriger vers la page de connexion avec un message
header("Location: /change_%20LIVRE/app/views/login.php?succes=Déconnexion réussie !");
exit;
?>

