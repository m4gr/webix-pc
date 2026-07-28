<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$build = $_SESSION['build'];
$results = [];

// التحقق من وجود جميع القطع
$allSelected = true;
foreach ($build as $id) {
    if ($id == 0) {
        $allSelected = false;
        break;
    }
}

if (!$allSelected) {
    echo json_encode([]);
    exit;
}

// فحص توافق المعالج واللوحة
if ($build['cpu'] > 0 && $build['motherboard'] > 0) {
    $cpu = $pdo->query("SELECT * FROM processors WHERE id = {$build['cpu']}")->fetch();
    $mb = $pdo->query("SELECT * FROM motherboards WHERE id = {$build['motherboard']}")->fetch();
    
    if ($cpu && $mb) {
        if ($cpu['socket'] === $mb['socket']) {
            $results[] = [
                'status' => 'success',
                'title' => '✅ توافق المعالج واللوحة الأم',
                'message' => "المعالج {$cpu['name']} واللوحة الأم {$mb['name']} متوافقان تماماً، يستخدمان مقبس {$cpu['socket']}.",
                'icon' => 'bi-check-circle-fill'
            ];
        } else {
            $results[] = [
                'status' => 'error',
                'title' => '❌ عدم توافق المعالج واللوحة الأم',
                'message' => "المعالج يستخدم مقبس {$cpu['socket']} بينما اللوحة الأم تستخدم مقبس {$mb['socket']}.",
                'solution' => 'اختر معالجاً يدعم مقبس ' . $mb['socket'] . ' أو لوحة أم تدعم مقبس ' . $cpu['socket'],
                'icon' => 'bi-x-circle-fill'
            ];
        }
    }
}

// فحص توافق الرام واللوحة
if ($build['ram'] > 0 && $build['motherboard'] > 0) {
    $ram = $pdo->query("SELECT * FROM ram WHERE id = {$build['ram']}")->fetch();
    $mb = $pdo->query("SELECT * FROM motherboards WHERE id = {$build['motherboard']}")->fetch();
    
    if ($ram && $mb) {
        if ($ram['memory_type'] === $mb['memory_type']) {
            $results[] = [
                'status' => 'success',
                'title' => '✅ توافق الذاكرة واللوحة الأم',
                'message' => "الذاكرة {$ram['name']} متوافقة مع اللوحة الأم، كلاهما يدعم {$ram['memory_type']}.",
                'icon' => 'bi-check-circle-fill'
            ];
        } else {
            $results[] = [
                'status' => 'error',
                'title' => '❌ عدم توافق الذاكرة واللوحة الأم',
                'message' => "اللوحة الأم تدعم {$mb['memory_type']} بينما الذاكرة المختارة {$ram['memory_type']}.",
                'solution' => "اختر ذاكرة {$mb['memory_type']} أو لوحة أم تدعم {$ram['memory_type']}.",
                'icon' => 'bi-x-circle-fill'
            ];
        }
    }
}

// فحص توافق كرت الشاشة مع الكيس
if ($build['gpu'] > 0 && $build['case'] > 0) {
    $gpu = $pdo->query("SELECT * FROM graphics_cards WHERE id = {$build['gpu']}")->fetch();
    $case = $pdo->query("SELECT * FROM cases WHERE id = {$build['case']}")->fetch();
    
    if ($gpu && $case) {
        if ($gpu['length_mm'] <= $case['max_gpu_length_mm']) {
            $results[] = [
                'status' => 'success',
                'title' => '✅ توافق كرت الشاشة مع الكيس',
                'message' => "كرت الشاشة بطول {$gpu['length_mm']}مم مناسب للكيس الذي يدعم كروت حتى {$case['max_gpu_length_mm']}مم.",
                'icon' => 'bi-check-circle-fill'
            ];
        } else {
            $results[] = [
                'status' => 'error',
                'title' => '❌ عدم توافق كرت الشاشة مع الكيس',
                'message' => "كرت الشاشة بطول {$gpu['length_mm']}مم أطول من الحد الأقصى للكيس ({$case['max_gpu_length_mm']}مم).",
                'solution' => 'اختر كرت شاشة أقصر (أقل من ' . $case['max_gpu_length_mm'] . 'مم) أو كيساً أكبر.',
                'icon' => 'bi-x-circle-fill'
            ];
        }
    }
}

// فحص توافق اللوحة مع الكيس
if ($build['motherboard'] > 0 && $build['case'] > 0) {
    $mb = $pdo->query("SELECT * FROM motherboards WHERE id = {$build['motherboard']}")->fetch();
    $case = $pdo->query("SELECT * FROM cases WHERE id = {$build['case']}")->fetch();
    
    if ($mb && $case) {
        $supported = json_decode($case['supported_form_factors'], true);
        if (in_array($mb['form_factor'], $supported)) {
            $results[] = [
                'status' => 'success',
                'title' => '✅ توافق اللوحة الأم مع الكيس',
                'message' => "اللوحة الأم {$mb['form_factor']} متوافقة مع الكيس الذي يدعم هذا الحجم.",
                'icon' => 'bi-check-circle-fill'
            ];
        } else {
            $results[] = [
                'status' => 'error',
                'title' => '❌ عدم توافق اللوحة الأم مع الكيس',
                'message' => "اللوحة الأم {$mb['form_factor']} غير متوافقة مع الكيس الذي يدعم " . implode('، ', $supported),
                'solution' => "اختر لوحة أم بحجم " . implode(' أو ', $supported) . " أو كيساً يدعم {$mb['form_factor']}.",
                'icon' => 'bi-x-circle-fill'
            ];
        }
    }
}

// فحص مزود الطاقة
if ($build['psu'] > 0) {
    $psu = $pdo->query("SELECT * FROM power_supplies WHERE id = {$build['psu']}")->fetch();
    
    if ($psu) {
        // حساب الاستهلاك
        $consumption = 0;
        if ($build['cpu'] > 0) {
            $cpu = $pdo->query("SELECT power_watts FROM processors WHERE id = {$build['cpu']}")->fetch();
            $consumption += $cpu['power_watts'] ?? 0;
        }
        if ($build['gpu'] > 0) {
            $gpu = $pdo->query("SELECT power_watts FROM graphics_cards WHERE id = {$build['gpu']}")->fetch();
            $consumption += $gpu['power_watts'] ?? 0;
        }
        $consumption += 100; // إضافة استهلاك باقي المكونات
        
        $recommended = $consumption * 1.25;
        $margin = (($psu['wattage'] - $consumption) / $consumption) * 100;
        
        if ($psu['wattage'] >= $recommended) {
            $results[] = [
                'status' => 'success',
                'title' => '✅ مزود الطاقة ممتاز',
                'message' => "مزود الطاقة {$psu['wattage']}واط مناسب جداً مع هامش أمان " . round($margin) . "% للاستهلاك المتوقع {$consumption}واط.",
                'icon' => 'bi-check-circle-fill'
            ];
        } elseif ($psu['wattage'] >= $consumption * 1.10) {
            $results[] = [
                'status' => 'warning',
                'title' => '⚠️ مزود الطاقة مقبول',
                'message' => "مزود الطاقة {$psu['wattage']}واط مقبول مع هامش أمان " . round($margin) . "% ولكن يُفضل اختيار قوة أكبر.",
                'solution' => "يُنصح باختيار باور بقوة {$recommended}واط على الأقل.",
                'icon' => 'bi-exclamation-triangle-fill'
            ];
        } elseif ($psu['wattage'] >= $consumption) {
            $results[] = [
                'status' => 'error',
                'title' => '❌ مزود الطاقة ضعيف',
                'message' => "مزود الطاقة {$psu['wattage']}واط بالكاد يكفي الاستهلاك المتوقع {$consumption}واط.",
                'solution' => "اختر باور بقوة {$recommended}واط على الأقل لضمان الاستقرار.",
                'icon' => 'bi-x-circle-fill'
            ];
        } else {
            $results[] = [
                'status' => 'error',
                'title' => '❌ مزود الطاقة غير مناسب',
                'message' => "مزود الطاقة {$psu['wattage']}واط أقل من الاستهلاك المتوقع {$consumption}واط.",
                'solution' => "اختر مزود طاقة بقوة {$recommended}واط على الأقل.",
                'icon' => 'bi-x-circle-fill'
            ];
        }
    }
}

echo json_encode($results);
?>