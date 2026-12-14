<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/livre.php';

$livreModel = new Livre($pdo);

// Récupération de l’ID depuis l’URL
$idLivre = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Charger les infos du livre
$stmt = $pdo->prepare("
  SELECT l.*, u.nom AS proprietaire, u.email 
  FROM livres l
  JOIN utilisateurs u ON u.id = l.id_utilisateur
  WHERE l.id = ?
");
$stmt->execute([$idLivre]);
$livre = $stmt->fetch();

if (!$livre) {
    die("<div class='alert alert-danger text-center mt-5'>❌ Livre introuvable.</div>");
}

$title = "Détails du livre - " . e($livre['titre']);
include __DIR__ . '/../../public/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm p-4">
      <div class="row">
        <div class="col-md-5 text-center">
          <?php if ($livre['image']): ?>
            <img src="/change_livre/public/uploads/<?= e($livre['image']) ?>" 
                 class="img-fluid rounded mb-3" 
                 alt="Image du livre">
          <?php else: ?>
            <img src="/change_livre/public/images/default-book.png" 
                 class="img-fluid rounded mb-3" 
                 alt="Aucune image">
          <?php endif; ?>
        </div>

        <div class="col-md-7">
          <h3 class="text-primary"><?= e($livre['titre']) ?></h3>
          <p><strong>Auteur :</strong> <?= e($livre['auteur']) ?></p>
          <p><strong>Catégorie :</strong> <?= e($livre['categorie']) ?></p>
          <p><strong>État :</strong> <?= e($livre['etat']) ?></p>
          <p><strong>Type :</strong> <?= e($livre['type']) ?></p>
          <?php if ($livre['type'] === 'vente'): ?>
            <p><strong>Prix :</strong> <?= e($livre['prix']) ?> DH</p>
          <?php endif; ?>
          <p><strong>Localisation :</strong> <?= e($livre['localisation']) ?></p>
          <p><strong>Description :</strong><br><?= nl2br(e($livre['description'])) ?></p>
          <hr>
          <p><strong>Propriétaire :</strong> <?= e($livre['proprietaire']) ?></p>
          <p><strong>Email :</strong> <a href="mailto:<?= e($livre['email']) ?>"><?= e($livre['email']) ?></a></p>
          <a href="/change_livre/app/controllers/livre.php" class="btn btn-secondary mt-3">Retour à la liste</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../public/footer.php'; ?>
<div class="card-footer text-center">
  <a href="/change_livre/app/views/detaillivre.php?id=<?= $livre['id'] ?>" class="btn btn-outline-primary btn-sm">
    Voir plus
  </a>
</div>
