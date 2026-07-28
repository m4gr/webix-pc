<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$build = $_SESSION['build'];

// حساب السعر الإجمالي
$totalPrice = 0;
$tables = [
    'cpu' => 'processors',
    'motherboard' => 'motherboards',
    'gpu' => 'graphics_cards',
    'ram' => 'ram',
    'psu' => 'power_supplies',
    'case' => 'cases'
];

foreach ($build as $type => $id) {
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT price FROM {$tables[$type]} WHERE id = ?");
        $stmt->execute([$id]);
        $price = $stmt->fetchColumn();
        $totalPrice += $price ?: 0;
    }
}

// حساب استهلاك الطاقة
$powerConsumption = 0;
if ($build['cpu'] > 0) {
    $stmt = $pdo->prepare("SELECT power_watts FROM processors WHERE id = ?");
    $stmt->execute([$build['cpu']]);
    $powerConsumption += $stmt->fetchColumn() ?: 0;
}
if ($build['gpu'] > 0) {
    $stmt = $pdo->prepare("SELECT power_watts FROM graphics_cards WHERE id = ?");
    $stmt->execute([$build['gpu']]);
    $powerConsumption += $stmt->fetchColumn() ?: 0;
}
$powerConsumption += 100; // باقي المكونات

// قوة مزود الطاقة
$psuWattage = 0;
if ($build['psu'] > 0) {
    $stmt = $pdo->prepare("SELECT wattage FROM power_supplies WHERE id = ?");
    $stmt->execute([$build['psu']]);
    $psuWattage = $stmt->fetchColumn() ?: 0;
}

// حساب نسبة الاكتمال
$selected = 0;
foreach ($build as $id) {
    if ($id > 0) $selected++;
}
$progress = round(($selected / 6) * 100);

echo json_encode([
    'totalPrice' => $totalPrice,
    'powerConsumption' => $powerConsumption,
    'psuWattage' => $psuWattage,
    'progress' => $progress
]);
?>