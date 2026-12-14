<?php
require_once __DIR__ . '/../../config/config.php';

$title = "Classement des utilisateurs";
include __DIR__ . '/../../public/header.php';

// Récupérer le top 5 des utilisateurs avec le plus de points
$stmt = $pdo->query("
  SELECT nom, email, points, date_creation 
  FROM utilisateurs 
  ORDER BY points DESC, date_creation ASC 
  LIMIT 5
");
$topUsers = $stmt->fetchAll();
?>

<h2 class="text-center mb-4 text-primary">Classement des utilisateurs</h2>

<?php if (count($topUsers) === 0): ?>
  <div class="alert alert-info text-center">Aucun utilisateur pour le moment.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped table-bordered text-center">
      <thead class="table-primary">
        <tr>
          <th>Rang</th>
          <th>Nom</th>
          <th>Email</th>
          <th>Points</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($topUsers as $index => $user): ?>
          <tr>
            <td><strong>#<?= $index + 1 ?></strong></td>
            <td><?= e($user['nom']) ?></td>
            <td><?= e($user['email']) ?></td>
            <td><span class="badge bg-success"><?= e($user['points']) ?> pts</span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/../../public/footer.php'; ?>
