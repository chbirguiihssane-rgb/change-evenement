<?php
$title = "Connexion";
require_once __DIR__ . '/../../config/config.php';
Si l’utilisateur est déjà connecté, on le redirige
if (estConnecte()) {
    header("Location: /change_20LIVRE/index.php");
    exit;
}

$erreur = "";

//Vérification du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['utilisateur_id'] = $user['id'];
            header("Location: /change_%20LIVRE/index.php?succes=Connexion réussie !");
            exit;
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}

include __DIR__ . '/../../config/header.php';
?>

<div class="row justify-content-center mt-5">
  <div class="col-md-6">
    <div class="card shadow-sm p-4">
      <h3 class="text-center text-primary mb-4">Connexion</h3>

      <?php if ($erreur): ?>
        <div class="alert alert-danger text-center"><?= e($erreur) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="mb-3">
          <label for="email" class="form-label">Adresse email</label>
          <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="d-grid mt-4">
          <button type="submit" class="btn btn-primary">Se connecter</button>
        </div>
      </form>

      <p class="text-center mt-3 mb-0">
        Pas encore de compte ?
        <a href="/change_%20LIVRE/app/views/register.php" class="text-decoration-none">Créer un compte</a>
      </p>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../config/footer.php'; ?>
