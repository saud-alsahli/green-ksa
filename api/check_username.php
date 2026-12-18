<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
$u = trim($_GET['u'] ?? '');
$s = db()->prepare('SELECT 1 FROM users WHERE username = ?'); $s->execute([$u]);
echo json_encode(['available' => !$s->fetch()]);
