<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$_SESSION['build'] = [
    'cpu' => 0,
    'motherboard' => 0,
    'gpu' => 0,
    'ram' => 0,
    'psu' => 0,
    'case' => 0
];

echo json_encode(['success' => true]);
?>