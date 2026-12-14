<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/livre.php';

$livreModel = new Livre($pdo);
$livres = $livreModel->tousLesLivres();

include __DIR__ . '/../views/listelivre.php';

