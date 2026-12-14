<?php
session_start();
// Connexion à la base de données
$DB_HOST = '127.0.0.1';
$DB_NAME = 'prete_changement_livre';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die(" Erreur de connexion à la base : " . $e->getMessage());}
// Fonctions globales
function estConnecte() {
    return isset($_SESSION['utilisateur_id']);
}
function e($texte) {
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}
function utilisateurActuel($pdo) {
    if (!estConnecte()) return null;
    $stmt = $pdo->prepare("SELECT id, nom, email, role, points FROM utilisateurs WHERE id = ?");
    $stmt->execute([$_SESSION['utilisateur_id']]);
    return $stmt->fetch();
}
