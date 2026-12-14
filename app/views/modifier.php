<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/livre.php';

if (!estConnecte()) {
    header("Location: /change_livre/app/views/login.php");
    exit;
}

$livreModel = new Livre($pdo);
$message = "";

// Récupération de l'ID du livre
$idLivre = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Vérifier si le livre appartient à l’utilisateur connecté
$stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ? AND id_utilisateur = ?");
$stmt->execute([$idLivre, $_SESSION['utilisateur_id']]);
$livre = $stmt->fetch();

if (!$livre) {
    die("<div class='alert alert-danger text-center mt-5'>❌ Livre introuvable ou accès refusé.</div>");
}

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titre' => trim($_POST['titre']),
        'auteur' => trim($_POST['auteur']),
        'categorie' => trim($_POST['categorie']),
        'etat' => $_POST['etat'],
        'type' => $_POST['type'],
        'prix' => $_POST['prix'],
        'description' => trim($_POST['description']),
        'localisation' => trim($_POST['localisation'])
    ];

    // Gestion de la nouvelle image (si choisie)
    $imageName = $livre['image']; // garder l’ancienne par défaut
    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . '/../../public/uploads/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowed)) {
            move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
        } else {
            $message = "<div class='alert alert-danger'>Format d'image non valide.</div>";
        }
    }

    if (empty($message)) {
        $stmt = $pdo->prepare("UPDATE livres SET 
            titre=?, auteur=?, categorie=?, etat=?, type=?, prix=?, description=?, localisation=?, image=?
            WHERE id=? AND id_utilisateur=?");
        $stmt->execute([
            $data['titre'], $data['auteur'], $data['categorie'], $data['etat'],
            $data['type'], $data['prix'], $data['description'], $data['localisation'],
            $imageName, $idLivre, $_SESSION['utilisateur_id']
        ]);

        $message = "<div class='alert alert-success'>Livre mis à jour avec succès !</div>";

        // Actualiser les données du livre
        $stmt->execute([$idLivre, $_SESSION['utilisateur_id']]);
    }
}

$title = "Modifier un livre";
include __DIR__ . '/../../public/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card p-4 shadow-sm">
      <h3 class="text-center mb-4 text-primary">Modifier le livre</h3>
      <?= $message ?>
      <form method="POST" enctype="multipart/form-data">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Titre du livre</label>
            <input type="text" name="titre" value="<?= e($livre['titre']) ?>" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Auteur</label>
            <input type="text" name="auteur" value="<?= e($livre['auteur']) ?>" class="form-control" required>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Catégorie</label>
            <input type="text" name="categorie" value="<?= e($livre['categorie']) ?>" class="form-control" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">État</label>
            <select name="etat" class="form-select">
              <option <?= $livre['etat']=='neuf'?'selected':'' ?> value="neuf">Neuf</option>
              <option <?= $livre['etat']=='bon'?'selected':'' ?> value="bon">Bon</option>
              <option <?= $livre['etat']=='usé'?'selected':'' ?> value="usé">Usé</option>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
              <option <?= $livre['type']=='vente'?'selected':'' ?> value="vente">Vente</option>
              <option <?= $livre['type']=='pret'?'selected':'' ?> value="pret">Prêt</option>
              <option <?= $livre['type']=='echange'?'selected':'' ?> value="echange">Échange</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Prix (DH)</label>
            <input type="number" step="0.01" name="prix" value="<?= e($livre['prix']) ?>" class="form-control" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"><?= e($livre['description']) ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Localisation</label>
          <input type="text" name="localisation" value="<?= e($livre['localisation']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Image actuelle :</label><br>
          <?php if ($livre['image']): ?>
            <img src="/change_livre/public/uploads/<?= e($livre['image']) ?>" width="150" class="rounded mb-2">
          <?php else: ?>
            <p>Aucune image</p>
          <?php endif; ?>
          <input type="file" name="image" accept="image/*" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">💾 Enregistrer les modifications</button>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../public/footer.php'; ?>
