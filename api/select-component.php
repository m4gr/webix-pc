<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['type']) || !isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير مكتملة']);
    exit;
}

$type = $data['type'];
$id = (int)$data['id'];

// التحقق من صحة النوع
$validTypes = ['cpu', 'motherboard', 'gpu', 'ram', 'psu', 'case'];
if (!in_array($type, $validTypes)) {
    echo json_encode(['success' => false, 'message' => 'نوع غير صحيح']);
    exit;
}

// تحديث الجلسة
$_SESSION['build'][$type] = $id;

echo json_encode(['success' => true]);
?>