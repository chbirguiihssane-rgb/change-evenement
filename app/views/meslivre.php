<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/livre.php';

if (!estConnecte()) {
    header("Location: /change_livre/app/views/login.php");
    exit;
}

$livreModel = new Livre($pdo);
$utilisateur = utilisateurActuel($pdo);
$message = "";

// Suppression d’un livre
if (isset($_GET['supprimer'])) {
    $idLivre = intval($_GET['supprimer']);
    $stmt = $pdo->prepare("DELETE FROM livres WHERE id = ? AND id_utilisateur = ?");
    $stmt->execute([$idLivre, $_SESSION['utilisateur_id']]);
    $message = "<div class='alert alert-success'>Livre supprimé avec succès.</div>";
}

// Récupérer les livres de cet utilisateur
$livreModel->supprimer($idLivre, $_SESSION['utilisateur_id']);
$mesLivres = $stmt->fetchAll();

$title = "Mes livres";
include __DIR__ . '/../../public/header.php';
?>

<h2 class="text-center mb-4"> Mes livres</h2>
<?= $message ?>

<?php if (count($mesLivres) === 0): ?>
  <div class="alert alert-info text-center">Vous n’avez ajouté aucun livre pour le moment.</div>
<?php else: ?>
  <div class="row">
    <?php foreach ($mesLivres as $livre): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <?php if ($livre['image']): ?>
            <img src="/change_livre/public/uploads/<?= e($livre['image']) ?>" class="card-img-top" style="height:200px;object-fit:cover">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= e($livre['titre']) ?></h5>
            <p class="card-text text-muted"><?= e($livre['auteur']) ?></p>
            <p><strong>Type :</strong> <?= e($livre['type']) ?></p>
            <p><strong>Prix :</strong> <?= e($livre['prix']) ?> DH</p>
          </div>
          <div class="card-footer text-center">
            <a href="modifierlivre.php?id=<?= $livre['id'] ?>" class="btn btn-outline-primary btn-sm">✏️ Modifier</a>
            <a href="meslivres.php?supprimer=<?= $livre['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Supprimer ce livre ?');">🗑️ Supprimer</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/../../public/footer.php'; ?>
