<?php
require_once __DIR__ . '/config/cookies.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit();
}

$choice = $_POST['choice'] ?? '';

if ($choice !== 'accept' && $choice !== 'reject') {
    echo json_encode(['success' => false, 'message' => 'Choix invalide']);
    exit();
}

if ($choice === 'accept') {
    freshopia_set_cookie_consent(true);
    echo json_encode(['success' => true, 'status' => 'accepted']);
    exit();
}

freshopia_set_cookie_consent(false);
freshopia_clear_optional_cookies();
echo json_encode(['success' => true, 'status' => 'rejected']);
