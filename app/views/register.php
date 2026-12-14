<?php
$title = "Inscription";
require_once __DIR__ . '/../../config/config.php';

// 🔹 Si déjà connecté, on redirige vers l’accueil
if (estConnecte()) {
    header("Location: /change_%20LIVRE/index.php");
    exit;
}

$erreur = "";
$succes = "";

// 🔹 Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    // Vérification des champs
    if (empty($nom) || empty($email) || empty($password) || empty($confirm)) {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } elseif ($password !== $confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            // Inscription (hachage du mot de passe)
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $hash]);

            header("Location: /change_%20LIVRE/app/views/login.php?succes=Inscription réussie !");
            exit;
        }
    }
}

include __DIR__ . '/../../config/header.php';
?>

<div class="row justify-content-center mt-5">
  <div class="col-md-6">
    <div class="card shadow-sm p-4">
      <h3 class="text-center text-primary mb-4">Créer un compte</h3>

      <?php if ($erreur): ?>
        <div class="alert alert-danger text-center"><?= e($erreur) ?></div>
      <?php endif; ?>
      <?php if ($succes): ?>
        <div class="alert alert-success text-center"><?= e($succes) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="mb-3">
          <label for="nom" class="form-label">Nom complet</label>
          <input type="text" name="nom" id="nom" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Adresse email</label>
          <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="confirm" class="form-label">Confirmer le mot de passe</label>
          <input type="password" name="confirm" id="confirm" class="form-control" required>
        </div>

        <div class="d-grid mt-4">
          <button type="submit" class="btn btn-success">S'inscrire</button>
        </div>
      </form>

      <p class="text-center mt-3 mb-0">
        Déjà inscrit ?
        <a href="/change_%20LIVRE/app/views/login.php" class="text-decoration-none">Se connecter</a>
      </p>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../config/footer.php'; ?>
