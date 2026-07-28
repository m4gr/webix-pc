<?php
require_once 'includes/config.php';

// تهيئة التجميعة في الجلسة
if (!isset($_SESSION['build'])) {
    $_SESSION['build'] = [
        'cpu' => 0,
        'motherboard' => 0,
        'gpu' => 0,
        'ram' => 0,
        'psu' => 0,
        'case' => 0
    ];
}

// جلب جميع القطع من قاعدة البيانات
$processors = $pdo->query("SELECT * FROM processors ORDER BY price DESC")->fetchAll();
$motherboards = $pdo->query("SELECT * FROM motherboards ORDER BY price DESC")->fetchAll();
$graphicsCards = $pdo->query("SELECT * FROM graphics_cards ORDER BY price DESC")->fetchAll();
$rams = $pdo->query("SELECT * FROM ram ORDER BY price DESC")->fetchAll();
$powerSupplies = $pdo->query("SELECT * FROM power_supplies ORDER BY price DESC")->fetchAll();
$cases = $pdo->query("SELECT * FROM cases ORDER BY price DESC")->fetchAll();

// دوال مساعدة
function getComponentName($type, $id) {
    global $pdo;
    if ($id == 0) return 'لم يتم الاختيار';
    $tables = [
        'cpu' => 'processors',
        'motherboard' => 'motherboards',
        'gpu' => 'graphics_cards',
        'ram' => 'ram',
        'psu' => 'power_supplies',
        'case' => 'cases'
    ];
    $stmt = $pdo->prepare("SELECT name FROM {$tables[$type]} WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetchColumn() ?: 'غير معروف';
}

function getComponentPrice($type, $id) {
    global $pdo;
    if ($id == 0) return 0;
    $tables = [
        'cpu' => 'processors',
        'motherboard' => 'motherboards',
        'gpu' => 'graphics_cards',
        'ram' => 'ram',
        'psu' => 'power_supplies',
        'case' => 'cases'
    ];
    $stmt = $pdo->prepare("SELECT price FROM {$tables[$type]} WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetchColumn() ?: 0;
}

function getComponentSocket($type, $id) {
    global $pdo;
    if ($id == 0) return null;
    $tables = [
        'cpu' => 'processors',
        'motherboard' => 'motherboards'
    ];
    if (!isset($tables[$type])) return null;
    $stmt = $pdo->prepare("SELECT socket FROM {$tables[$type]} WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetchColumn();
}

function getComponentMemoryType($type, $id) {
    global $pdo;
    if ($id == 0) return null;
    $tables = [
        'ram' => 'ram',
        'motherboard' => 'motherboards'
    ];
    if (!isset($tables[$type])) return null;
    $stmt = $pdo->prepare("SELECT memory_type FROM {$tables[$type]} WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetchColumn();
}

function calculateTotal() {
    $build = $_SESSION['build'];
    $total = 0;
    foreach ($build as $type => $id) {
        $total += getComponentPrice($type, $id);
    }
    return $total;
}

function getComponentIcon($type) {
    $icons = [
        'cpu' => 'bi-cpu',
        'motherboard' => 'bi-motherboard',
        'gpu' => 'bi-gpu-card',
        'ram' => 'bi-memory',
        'psu' => 'bi-plug',
        'case' => 'bi-pc-display'
    ];
    return $icons[$type];
}

function getComponentArabicName($type) {
    $names = [
        'cpu' => 'المعالج',
        'motherboard' => 'اللوحة الأم',
        'gpu' => 'كرت الشاشة',
        'ram' => 'الذاكرة',
        'psu' => 'مزود الطاقة',
        'case' => 'الكيس'
    ];
    return $names[$type];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بناء تجميعة - Webix PC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Tajawal', sans-serif; }
        body { background: #0F172A; color: #F8FAFC; }
        
        /* Navbar */
        .navbar { background: #0F172A; border-bottom: 1px solid #1E293B; padding: 15px 0; }
        .navbar-brand { font-weight: 800; font-size: 24px; color: #F8FAFC !important; }
        .navbar-brand i { color: #2563EB; }
        .nav-link { color: #94A3B8 !important; font-weight: 500; }
        .nav-link:hover, .nav-link.active { color: #F8FAFC !important; }
        .nav-link i { margin-left: 8px; }
        
        /* Builder Layout */
        .builder-container { padding: 30px 0; }
        .main-content { }
        .sidebar { position: sticky; top: 30px; }
        
        /* Component Cards */
        .component-card { background: #1E293B; border-radius: 15px; padding: 20px; margin-bottom: 20px; border: 1px solid transparent; transition: all 0.3s; }
        .component-card:hover { border-color: #2563EB; }
        .component-card .header { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; flex-wrap: wrap; }
        .component-card .icon { font-size: 28px; color: #2563EB; width: 50px; height: 50px; background: #0F172A; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .component-card .title { font-weight: 700; font-size: 18px; }
        .component-card .subtitle { color: #94A3B8; font-size: 14px; }
        .component-card .specs { color: #94A3B8; font-size: 14px; }
        .component-card .price { font-weight: 700; color: #22C55E; }
        .btn-select { background: #2563EB; color: white; border: none; padding: 8px 25px; border-radius: 50px; font-weight: 500; transition: all 0.3s; }
        .btn-select:hover { background: #1D4ED8; transform: translateY(-2px); color: white; }
        .btn-select-outline { background: transparent; color: #2563EB; border: 2px solid #2563EB; padding: 8px 25px; border-radius: 50px; font-weight: 500; transition: all 0.3s; }
        .btn-select-outline:hover { background: #2563EB; color: white; }
        
        .compatibility-badge { display: inline-block; padding: 4px 15px; border-radius: 50px; font-size: 12px; font-weight: 700; }
        .compatibility-badge.success { background: #22C55E20; color: #22C55E; }
        .compatibility-badge.error { background: #EF444420; color: #EF4444; }
        .compatibility-badge.warning { background: #F59E0B20; color: #F59E0B; }
        
        /* Sidebar */
        .summary-card { background: #1E293B; border-radius: 15px; padding: 25px; }
        .summary-card h5 { font-weight: 700; margin-bottom: 20px; }
        .summary-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #2D3A4A; }
        .summary-item:last-child { border-bottom: none; }
        .summary-item .label { color: #94A3B8; }
        .summary-item .value { font-weight: 700; }
        .progress-bar { background: #1E293B; border-radius: 10px; height: 10px; overflow: hidden; margin: 15px 0; }
        .progress-fill { background: #2563EB; height: 100%; border-radius: 10px; transition: width 0.5s; }
        
        .btn-reset { background: #EF4444; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 700; width: 100%; margin-top: 10px; transition: all 0.3s; }
        .btn-reset:hover { background: #DC2626; transform: translateY(-2px); }
        .btn-check { background: #22C55E; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 700; width: 100%; transition: all 0.3s; }
        .btn-check:hover { background: #16A34A; transform: translateY(-2px); }
        
        /* Modal */
        .modal-content { background: #1E293B; color: #F8FAFC; border: none; border-radius: 15px; }
        .modal-header { border-bottom: 1px solid #2D3A4A; }
        .modal-footer { border-top: 1px solid #2D3A4A; }
        .modal .form-control { background: #0F172A; border: 1px solid #2D3A4A; color: #F8FAFC; }
        .modal .form-control:focus { background: #0F172A; border-color: #2563EB; color: #F8FAFC; box-shadow: none; }
        .modal .form-control::placeholder{color:#F8FAFC;}
        .modal .btn-close { filter: invert(1); }
        
        .component-item { background: #0F172A; border-radius: 10px; padding: 15px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s; }
        .component-item:hover { background: #1E293B; border: 1px solid #2563EB; }
        .component-item .name { font-weight: 700; }
        .component-item .specs { color: #94A3B8; font-size: 13px; }
        .component-item .price { color: #22C55E; font-weight: 700; }
        .component-item .compatible-tag { background: #22C55E20; color: #22C55E; padding: 2px 12px; border-radius: 50px; font-size: 12px; font-weight: 700; }
        .component-item .incompatible-tag { background: #EF444420; color: #EF4444; padding: 2px 12px; border-radius: 50px; font-size: 12px; font-weight: 700; }
        .component-item .warning-tag { background: #F59E0B20; color: #F59E0B; padding: 2px 12px; border-radius: 50px; font-size: 12px; font-weight: 700; }
        
        /* Compatibility Report */
        .report-section { margin-top: 30px; }
        .report-item { background: #1E293B; border-radius: 10px; padding: 15px; margin-bottom: 10px; display: flex; align-items: center; gap: 15px; }
        .report-item .status-icon { font-size: 24px; }
        .report-item .status-icon.success { color: #22C55E; }
        .report-item .status-icon.error { color: #EF4444; }
        .report-item .status-icon.warning { color: #F59E0B; }
        .report-item .content { flex: 1; }
        .report-item .content h6 { font-weight: 700; margin: 0; }
        .report-item .content p { color: #94A3B8; margin: 0; font-size: 14px; }
        .report-item .solution { color: #2563EB; font-size: 13px; }
        
        @media (max-width: 768px) {
            .sidebar { position: relative; top: 0; margin-top: 30px; }
            .component-card .header { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-pc-display"></i> Webix PC</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="home.php"><i class="bi bi-house"></i> الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link active" href="builder.php"><i class="bi bi-tools"></i> بناء تجميعة</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="builder-container">
    <div class="container">
        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8 main-content">
                <h4 class="mb-4"><i class="bi bi-tools"></i> اختر قطعك</h4>
                
                <?php
                $componentTypes = [
                    'cpu' => ['data' => $processors, 'label' => 'المعالج'],
                    'motherboard' => ['data' => $motherboards, 'label' => 'اللوحة الأم'],
                    'gpu' => ['data' => $graphicsCards, 'label' => 'كرت الشاشة'],
                    'ram' => ['data' => $rams, 'label' => 'الذاكرة'],
                    'psu' => ['data' => $powerSupplies, 'label' => 'مزود الطاقة'],
                    'case' => ['data' => $cases, 'label' => 'الكيس']
                ];
                
                foreach ($componentTypes as $type => $info):
                    $selectedId = $_SESSION['build'][$type];
                    $selectedName = getComponentName($type, $selectedId);
                    $selectedPrice = getComponentPrice($type, $selectedId);
                ?>
                <div class="component-card" id="card-<?= $type ?>">
                    <div class="header">
                        <div class="icon"><i class="<?= getComponentIcon($type) ?>"></i></div>
                        <div>
                            <div class="title"><?= $info['label'] ?></div>
                            <div class="subtitle" id="selected-name-<?= $type ?>"><?= $selectedName ?></div>
                        </div>
                        <div class="me-auto"></div>
                        <div class="price" id="selected-price-<?= $type ?>"><?= $selectedPrice > 0 ? number_format($selectedPrice, 2) . ' ر.س' : '' ?></div>
                        <button class="btn-select" onclick="openModal('<?= $type ?>')">
                            <i class="bi bi-plus-circle"></i> <?= $selectedId > 0 ? 'تغيير' : 'اختيار' ?>
                        </button>
                    </div>
                    <div class="specs" id="specs-<?= $type ?>">
                        <?php if ($selectedId > 0): ?>
                            <!-- سيتم عرض المواصفات عبر JavaScript -->
                        <?php endif; ?>
                    </div>
                    <div id="compatibility-<?= $type ?>" style="margin-top:10px;"></div>
                </div>
                <?php endforeach; ?>
                
                <!-- تقرير التوافق -->
                <div class="report-section" id="report-section">
                    <h5><i class="bi bi-clipboard-check"></i> تقرير توافق التجميعة</h5>
                    <div id="report-container"></div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar">
                    <div class="summary-card">
                        <h5><i class="bi bi-clipboard-data"></i> ملخص التجميعة</h5>
                        
                        <div class="summary-item">
                            <span class="label">السعر الإجمالي</span>
                            <span class="value" id="total-price"><?= number_format(calculateTotal(), 2) ?> ر.س</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">الاستهلاك المتوقع</span>
                            <span class="value" id="power-consumption">0 واط</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">مزود الطاقة</span>
                            <span class="value" id="psu-wattage">0 واط</span>
                        </div>
                        
                        <div style="margin: 15px 0;">
                            <div style="display:flex;justify-content:space-between;font-size:14px;color:#94A3B8;margin-bottom:5px;">
                                <span>اكتمال التجميعة</span>
                                <span id="progress-text">0%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" id="progress-fill" style="width: 0%;"></div>
                            </div>
                        </div>
                        
                        <div class="summary-item">
                            <span class="label">مشاكل التوافق</span>
                            <span class="value" id="compatibility-issues" style="color:#22C55E;">0</span>
                        </div>
                        
                        <button class="btn-check mt-3" onclick="checkCompatibility()">
                            <i class="bi bi-check-circle"></i> فحص التجميعة
                        </button>
                        <button class="btn-reset" onclick="resetBuild()">
                            <i class="bi bi-arrow-counterclockwise"></i> إعادة تعيين
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="componentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">اختر قطعة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <input type="text" class="form-control" id="searchInput" placeholder="بحث...">
                    </div>
                    <div class="col-md-4">
                        <select class="form-control" id="filterBrand">
                            <option value="">كل العلامات</option>
                        </select>
                    </div>
                </div>
                <!-- رسالة التوافق -->
                <div id="compatibilityFilterMessage" class="alert alert-info" style="display:none;"></div>
                <div id="componentList"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentType = '';
let allComponents = {};
let currentBuild = {};

// تعريف بيانات القطع
<?php
$allData = [];
foreach ($componentTypes as $type => $info) {
    $allData[$type] = $info['data'];
}
echo "allComponents = " . json_encode($allData) . ";\n";
echo "currentBuild = " . json_encode($_SESSION['build']) . ";\n";
?>

function openModal(type) {
    currentType = type;
    const modal = new bootstrap.Modal(document.getElementById('componentModal'));
    const labels = {
        'cpu': 'اختر معالج',
        'motherboard': 'اختر لوحة أم',
        'gpu': 'اختر كرت شاشة',
        'ram': 'اختر ذاكرة',
        'psu': 'اختر مزود طاقة',
        'case': 'اختر كيس'
    };
    document.getElementById('modal-title').textContent = labels[type];
    
    // تعبئة فلتر العلامات
    const filterBrand = document.getElementById('filterBrand');
    filterBrand.innerHTML = '<option value="">كل العلامات</option>';
    const brands = [...new Set(allComponents[type].map(c => c.brand))];
    brands.forEach(brand => {
        filterBrand.innerHTML += `<option value="${brand}">${brand}</option>`;
    });
    
    renderComponents(type);
    modal.show();
}

function renderComponents(type, search = '', brand = '') {
    const list = document.getElementById('componentList');
    let components = allComponents[type];
    
    // فلترة حسب التوافق مع القطع المختارة
    let filteredMessage = '';
    let filteredCount = components.length;
    
    // فلترة المعالجات بناءً على مقبس اللوحة الأم
    if (type === 'cpu' && currentBuild.motherboard > 0) {
        const motherboard = allComponents.motherboard.find(m => m.id == currentBuild.motherboard);
        if (motherboard) {
            const compatible = components.filter(c => c.socket === motherboard.socket);
            if (compatible.length < components.length) {
                filteredMessage = `🔍 تم تصفية المعالجات لتظهر فقط المتوافقة مع مقبس ${motherboard.socket} (اللوحة الأم المختارة)`;
                components = compatible;
                filteredCount = compatible.length;
            }
        }
    }
    
    // فلترة اللوحات الأم بناءً على مقبس المعالج
    if (type === 'motherboard' && currentBuild.cpu > 0) {
        const cpu = allComponents.cpu.find(c => c.id == currentBuild.cpu);
        if (cpu) {
            const compatible = components.filter(c => c.socket === cpu.socket);
            if (compatible.length < components.length) {
                filteredMessage = `🔍 تم تصفية اللوحات الأم لتظهر فقط المتوافقة مع مقبس ${cpu.socket} (المعالج المختار)`;
                components = compatible;
                filteredCount = compatible.length;
            }
        }
    }
    
    // فلترة الرامات بناءً على نوع الذاكرة في اللوحة الأم
    if (type === 'ram' && currentBuild.motherboard > 0) {
        const motherboard = allComponents.motherboard.find(m => m.id == currentBuild.motherboard);
        if (motherboard) {
            const compatible = components.filter(c => c.memory_type === motherboard.memory_type);
            if (compatible.length < components.length) {
                filteredMessage = `🔍 تم تصفية الرامات لتظهر فقط المتوافقة مع ${motherboard.memory_type} (اللوحة الأم المختارة)`;
                components = compatible;
                filteredCount = compatible.length;
            }
        }
    }
    
    // فلترة كروت الشاشة بناءً على طول الكيس
    if (type === 'gpu' && currentBuild.case > 0) {
        const caseItem = allComponents.case.find(c => c.id == currentBuild.case);
        if (caseItem) {
            const compatible = components.filter(c => c.length_mm <= caseItem.max_gpu_length_mm);
            if (compatible.length < components.length) {
                filteredMessage = `🔍 تم تصفية كروت الشاشة لتظهر فقط المناسبة للكيس (حد أقصى ${caseItem.max_gpu_length_mm}مم)`;
                components = compatible;
                filteredCount = compatible.length;
            }
        }
    }
    
    // فلترة الكيسات بناءً على حجم اللوحة الأم
    if (type === 'case' && currentBuild.motherboard > 0) {
        const motherboard = allComponents.motherboard.find(m => m.id == currentBuild.motherboard);
        if (motherboard) {
            const compatible = components.filter(c => {
                const supported = JSON.parse(c.supported_form_factors);
                return supported.includes(motherboard.form_factor);
            });
            if (compatible.length < components.length) {
                filteredMessage = `🔍 تم تصفية الكيسات لتظهر فقط المناسبة للوحة الأم ${motherboard.form_factor}`;
                components = compatible;
                filteredCount = compatible.length;
            }
        }
    }
    
    // فلترة حسب البحث
    if (search) {
        components = components.filter(c => c.name.includes(search));
    }
    
    // فلترة حسب العلامة التجارية
    if (brand) {
        components = components.filter(c => c.brand === brand);
    }
    
    // عرض رسالة الفلترة
    const filterMsg = document.getElementById('compatibilityFilterMessage');
    if (filteredMessage && filteredCount < allComponents[type].length) {
        filterMsg.style.display = 'block';
        filterMsg.textContent = filteredMessage;
    } else {
        filterMsg.style.display = 'none';
    }
    
    if (components.length === 0) {
        list.innerHTML = '<p class="text-center" style="color:#94A3B8;">لا توجد قطع متوافقة مع الاختيارات الحالية</p>';
        return;
    }
    
    // عرض القطع مع علامات التوافق
    list.innerHTML = components.map(c => {
        let compatibilityTag = '';
        let isCompatible = true;
        
        // التحقق من التوافق مع القطع المختارة
        if (type === 'cpu' && currentBuild.motherboard > 0) {
            const motherboard = allComponents.motherboard.find(m => m.id == currentBuild.motherboard);
            if (motherboard) {
                isCompatible = c.socket === motherboard.socket;
                compatibilityTag = isCompatible ? 
                    '<span class="compatible-tag"><i class="bi bi-check-circle"></i> متوافق</span>' : 
                    '<span class="incompatible-tag"><i class="bi bi-x-circle"></i> غير متوافق</span>';
            }
        }
        
        if (type === 'motherboard' && currentBuild.cpu > 0) {
            const cpu = allComponents.cpu.find(cpu => cpu.id == currentBuild.cpu);
            if (cpu) {
                isCompatible = c.socket === cpu.socket;
                compatibilityTag = isCompatible ? 
                    '<span class="compatible-tag"><i class="bi bi-check-circle"></i> متوافق</span>' : 
                    '<span class="incompatible-tag"><i class="bi bi-x-circle"></i> غير متوافق</span>';
            }
        }
        
        if (type === 'ram' && currentBuild.motherboard > 0) {
            const motherboard = allComponents.motherboard.find(m => m.id == currentBuild.motherboard);
            if (motherboard) {
                isCompatible = c.memory_type === motherboard.memory_type;
                compatibilityTag = isCompatible ? 
                    '<span class="compatible-tag"><i class="bi bi-check-circle"></i> متوافق</span>' : 
                    '<span class="incompatible-tag"><i class="bi bi-x-circle"></i> غير متوافق</span>';
            }
        }
        
        return `
            <div class="component-item" onclick="selectComponent('${currentType}', ${c.id})">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="name">${c.name} ${compatibilityTag}</div>
                        <div class="specs">${getSpecs(currentType, c)}</div>
                    </div>
                    <div>
                        <div class="price">${formatPrice(c.price)}</div>
                        <button class="btn-select" style="padding:4px 15px;font-size:12px;">اختيار</button>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function getSpecs(type, component) {
    switch(type) {
        case 'cpu': return `${component.cores} نواة / ${component.threads} خيط • ${component.base_clock} جيجاهرتز • ${component.socket}`;
        case 'motherboard': return `${component.socket} • ${component.memory_type} • ${component.form_factor}`;
        case 'gpu': return `${component.vram_gb} جيجابايت • ${component.chipset_brand} • ${component.length_mm}مم`;
        case 'ram': return `${component.capacity_gb} جيجابايت • ${component.speed_mhz} ميجاهرتز • ${component.memory_type}`;
        case 'psu': return `${component.wattage} واط • ${component.efficiency_rating}`;
        case 'case': return `يدعم ${component.supported_form_factors.replace(/[\[\]"]/g, '').replace(/,/g, ', ')} • ${component.max_gpu_length_mm}مم`;
        default: return '';
    }
}

function formatPrice(price) {
    return Number(price).toFixed(2) + ' ر.س';
}

function selectComponent(type, id) {
    // إرسال الطلب إلى API
    fetch('api/select-component.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ type: type, id: id })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // تحديث currentBuild
            currentBuild[type] = id;
            
            // إغلاق المودال
            const modal = bootstrap.Modal.getInstance(document.getElementById('componentModal'));
            modal.hide();
            
            // تحديث الواجهة
            updateComponent(type, id);
            updateSummary();
            checkCompatibility();
        } else {
            alert('حدث خطأ: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في الاتصال');
    });
}

function updateComponent(type, id) {
    const component = allComponents[type].find(c => c.id == id);
    if (!component) return;
    
    document.getElementById(`selected-name-${type}`).textContent = component.name;
    document.getElementById(`selected-price-${type}`).textContent = formatPrice(component.price);
    
    // تحديث زر الاختيار
    const card = document.getElementById(`card-${type}`);
    const btn = card.querySelector('.btn-select');
    btn.innerHTML = `<i class="bi bi-pencil"></i> تغيير`;
}

function updateSummary() {
    fetch('api/get-components.php')
    .then(response => response.json())
    .then(data => {
        document.getElementById('total-price').textContent = formatPrice(data.totalPrice);
        document.getElementById('power-consumption').textContent = data.powerConsumption + ' واط';
        document.getElementById('psu-wattage').textContent = data.psuWattage + ' واط';
        
        const progress = data.progress;
        document.getElementById('progress-fill').style.width = progress + '%';
        document.getElementById('progress-text').textContent = progress + '%';
    })
    .catch(error => console.error('Error:', error));
}

function checkCompatibility() {
    fetch('api/check-compatibility.php')
    .then(response => response.json())
    .then(data => {
        const container = document.getElementById('report-container');
        if (data.length === 0) {
            container.innerHTML = '<p style="color:#94A3B8;">لم يتم اختيار جميع القطع للفحص</p>';
            return;
        }
        
        let issues = 0;
        container.innerHTML = data.map(item => {
            const statusClass = item.status;
            const icon = item.icon;
            if (item.status === 'error' || item.status === 'warning') issues++;
            
            let solutionHtml = '';
            if (item.solution) {
                solutionHtml = `<div class="solution"><i class="bi bi-lightbulb"></i> ${item.solution}</div>`;
            }
            
            return `
                <div class="report-item">
                    <div class="status-icon ${statusClass}"><i class="${icon}"></i></div>
                    <div class="content">
                        <h6>${item.title}</h6>
                        <p>${item.message}</p>
                        ${solutionHtml}
                    </div>
                </div>
            `;
        }).join('');
        
        document.getElementById('compatibility-issues').textContent = issues;
        document.getElementById('compatibility-issues').style.color = issues > 0 ? '#EF4444' : '#22C55E';
    })
    .catch(error => console.error('Error:', error));
}

function resetBuild() {
    if (!confirm('هل أنت متأكد من إعادة تعيين التجميعة؟')) return;
    
    fetch('api/reset-build.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

// أحداث البحث والفلتر
document.getElementById('searchInput').addEventListener('input', function() {
    const search = this.value;
    const brand = document.getElementById('filterBrand').value;
    renderComponents(currentType, search, brand);
});

document.getElementById('filterBrand').addEventListener('change', function() {
    const search = document.getElementById('searchInput').value;
    const brand = this.value;
    renderComponents(currentType, search, brand);
});

// تحديث عند تحميل الصفحة
window.onload = function() {
    updateSummary();
    setTimeout(checkCompatibility, 500);
};
</script>

</body>
</html>