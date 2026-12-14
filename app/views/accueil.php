<<?php
$title = "Accueil";
include __DIR__ . '/../../config/header.php';
?>

<!-- Section d’accueil avec bannière -->
<div class="hero-banner text-center text-light d-flex align-items-center justify-content-center">
  <div>
    <h1 class="display-4 fw-bold mb-3"> change_livre</h1>
    <p class="lead mb-4">Échangez, prêtez ou vendez vos livres entre étudiants facilement !</p>
    <a href="/change_%20LIVRE/app/views/listelivre.php" class="btn btn-lg btn-warning shadow-sm me-2">
      Voir les livres
    </a>
    <a href="/change_%20LIVRE/app/views/register.php" class="btn btn-lg btn-outline-light shadow-sm">
      S'inscrire gratuitement
    </a>
  </div>
</div>

<!-- Section fonctionnalités -->
<section class="container py-5">
  <h2 class="text-center text-primary mb-4">Nos fonctionnalités</h2>
  <div class="row g-4">
    <div class="col-md-4 text-center">
      <div class="card p-3 shadow-sm border-0">
        <h4>Rechercher</h4>
        <p>Accédez à des centaines de livres disponibles dans votre université.</p>
      </div>
    </div>
    <div class="col-md-4 text-center">
      <div class="card p-3 shadow-sm border-0">
        <h4>Échanger</h4>
        <p>Partagez vos livres et trouvez des partenaires d’échange rapidement.</p>
      </div>
    </div>
    <div class="col-md-4 text-center">
      <div class="card p-3 shadow-sm border-0">
        <h4>Vendre ou prêter</h4>
        <p>Proposez vos livres en vente ou en prêt en quelques clics.</p>
      </div>
    </div>
  </div>
</section>

<!-- Citation -->
<section class="quote-section text-center text-light py-5">
  <blockquote class="blockquote">
    <p class="mb-3">Un livre est un rêve que vous tenez entre vos mains.</p>
    <footer class="blockquote-footer text-light">Neil Gaiman</footer>
  </blockquote>
</section>

<?php include __DIR__ . '/../../config/footer.php'; ?>

