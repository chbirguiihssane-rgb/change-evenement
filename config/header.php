<?php
// public/header.php
require_once __DIR__ . '/config.php';
$utilisateur = utilisateurActuel($pdo);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= isset($title) ? e($title) : "changement_livre" ?></title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Ton CSS -->
  <link rel="stylesheet" href="/change_livre/public/style.css">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="/change_livre/index.php">
      <img src="/change_livre/public/images/logo.png" alt="logo" width="30" class="me-2">
      change livre
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <?php if($utilisateur): ?>
          <!-- Utilisateur connecté -->
          <li class="nav-item">
            <a class="nav-link" href="#"><?= e($utilisateur['nom']) ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link disabled text-warning">
            <?= $utilisateur['points'] ?> pts
            </a>
          </li>

          <li class="nav-item"><a class="nav-link" href="/change_livre/app/views/ajouterlivre.php">Ajouter un livre</a></li>
          <li class="nav-item"><a class="nav-link" href="/change_livre/app/views/meslivres.php">Mes livres</a></li>
          <li class="nav-item"><a class="nav-link" href="/change_livre/app/views/classement.php">Classement</a></li>
          <li class="nav-item"><a class="nav-link" href="/change_livre/app/views/logout.php">Déconnexion</a></li>

        <?php else: ?>
          <!-- Si l'utilisateur n'est pas connecté -->
          <li class="nav-item"><a class="nav-link" href="/change_livre/app/views/login.php">Connexion</a></li>
          <li class="nav-item"><a class="nav-link" href="/change_livre/app/views/register.php">Inscription</a></li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
