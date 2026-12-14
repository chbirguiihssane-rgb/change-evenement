<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/livre.php';

$livreModel = new Livre($pdo);

// Récupération des filtres
$recherche = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';
$categorie = isset($_GET['categorie']) ? trim($_GET['categorie']) : '';
$type = isset($_GET['type']) ? trim($_GET['type']) : '';

// Construction dynamique de la requête SQL
$query = "SELECT l.*, u.nom AS proprietaire FROM livres l JOIN utilisateurs u ON u.id = l.id_utilisateur WHERE 1";
$params = [];

if ($recherche !== '') {
    $query .= " AND (l.titre LIKE ? OR l.auteur LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}
if ($categorie !== '') {
    $query .= " AND l.categorie = ?";
    $params[] = $categorie;
}
if ($type !== '') {
    $query .= " AND l.type = ?";
    $params[] = $type;
}

$query .= " ORDER BY l.date_creation DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$livres = $stmt->fetchAll();

// Récupérer les catégories disponibles
$categories = $pdo->query("SELECT DISTINCT categorie FROM livres ORDER BY categorie ASC")->fetchAll();

$title = "Liste des livres";
include __DIR__ . '/../../public/header.php';
?>

<h2 class="mb-4 text-center text-primary">Liste des livres disponibles</h2>

<!-- Barre de recherche et filtres -->
<form method="GET" class="row g-3 mb-4">
  <div class="col-md-4">
    <input type="text" name="recherche" placeholder="Rechercher par titre ou auteur..." 
           value="<?= e($recherche) ?>" class="form-control">
  </div>
  <div class="col-md-3">
    <select name="categorie" class="form-select">
      <option value="">Toutes les catégories</option>
      <?php foreach($categories as $cat): ?>
        <option value="<?= e($cat['categorie']) ?>" <?= ($cat['categorie']==$categorie)?'selected':'' ?>>
          <?= e(ucfirst($cat['categorie'])) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <select name="type" class="form-select">
      <option value="">Tous les types</option>
      <option value="vente" <?= ($type=='vente')?'selected':'' ?>>Vente</option>
      <option value="pret" <?= ($type=='pret')?'selected':'' ?>>Prêt</option>
      <option value="echange" <?= ($type=='echange')?'selected':'' ?>>Échange</option>
    </select>
  </div>
  <div class="col-md-2 text-center">
    <button type="submit" class="btn btn-primary w-100">Rechercher</button>
  </div>
</form>

<!-- Résultats -->
<?php if (count($livres) === 0): ?>
  <div class="alert alert-warning text-center">Aucun livre trouvé pour votre recherche.</div>
<?php else: ?>
  <div class="row">
    <?php foreach($livres as $livre): ?>
      <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
          <?php if($livre['image']): ?>
            <img src="/change_livre/public/uploads/<?= e($livre['image']) ?>" 
                 class="card-img-top" 
                 style="height:200px;object-fit:cover">
          <?php endif; ?>
          <div class="card-body">
            <h5><?= e($livre['titre']) ?></h5>
            <p class="mb-1 text-muted"><?= e($livre['auteur']) ?></p>
            <p class="mb-1"><strong>Catégorie :</strong> <?= e($livre['categorie']) ?></p>
            <p class="mb-1"><strong>Type :</strong> <?= e($livre['type']) ?></p>
            <?php if ($livre['type'] === 'vente'): ?>
              <p><strong>Prix :</strong> <?= e($livre['prix']) ?> DH</p>
            <?php endif; ?>
            <small>Par <?= e($livre['proprietaire']) ?></small>
          </div>
          <div class="card-footer text-center">
            <a href="/change_livre/app/views/detaillivre.php?id=<?= $livre['id'] ?>" 
               class="btn btn-outline-primary btn-sm">Voir pluse</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/../../public/footer.php'; ?>
