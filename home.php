<?php
require_once 'includes/config.php';

// جلب عدد القطع من قاعدة البيانات
$cpuCount = $pdo->query("SELECT COUNT(*) FROM processors")->fetchColumn();
$mbCount = $pdo->query("SELECT COUNT(*) FROM motherboards")->fetchColumn();
$gpuCount = $pdo->query("SELECT COUNT(*) FROM graphics_cards")->fetchColumn();
$ramCount = $pdo->query("SELECT COUNT(*) FROM ram")->fetchColumn();
$psuCount = $pdo->query("SELECT COUNT(*) FROM power_supplies")->fetchColumn();
$caseCount = $pdo->query("SELECT COUNT(*) FROM cases")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webix PC - ابنِ جهازك المثالي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Tajawal', sans-serif; }
        body { background: #0F172A; color: #F8FAFC; }
        .navbar { background: #0F172A; border-bottom: 1px solid #1E293B; padding: 15px 0; }
        .navbar-brand { font-weight: 800; font-size: 24px; color: #F8FAFC !important; }
        .navbar-brand i { color: #2563EB; }
        .nav-link { color: #94A3B8 !important; font-weight: 500; }
        .nav-link:hover, .nav-link.active { color: #F8FAFC !important; }
        .nav-link i { margin-left: 8px; }
        
        .hero { padding: 80px 0; text-align: center; }
        .hero h1 { font-size: 48px; font-weight: 800; margin-bottom: 20px; }
        .hero h1 span { color: #2563EB; }
        .hero p { color: #94A3B8; font-size: 18px; max-width: 600px; margin: 0 auto 30px; }
        .btn-primary { background: #2563EB; border: none; padding: 14px 40px; font-weight: 700; border-radius: 50px; }
        .btn-primary:hover { background: #1D4ED8; transform: translateY(-2px); transition: all 0.3s; }
        
        .stats { display: flex; justify-content: center; gap: 30px; margin: 40px 0; flex-wrap: wrap; }
        .stat-item { background: #1E293B; padding: 20px 30px; border-radius: 15px; text-align: center; min-width: 120px; }
        .stat-item h3 { color: #2563EB; font-weight: 800; margin: 0; }
        .stat-item p { color: #94A3B8; margin: 5px 0 0; }
        
        .steps { padding: 60px 0; }
        .steps h2 { text-align: center; margin-bottom: 50px; font-weight: 700; }
        .step-card { background: #1E293B; padding: 30px; border-radius: 15px; text-align: center; height: 100%; }
        .step-card .icon { font-size: 48px; color: #2563EB; margin-bottom: 15px; }
        .step-card h5 { font-weight: 700; margin-bottom: 10px; }
        .step-card p { color: #94A3B8; }
        
        .categories { padding: 60px 0; }
        .categories h2 { text-align: center; margin-bottom: 50px; font-weight: 700; }
        .category-card { background: #1E293B; padding: 40px; border-radius: 15px; text-align: center; cursor: pointer; transition: all 0.3s; }
        .category-card:hover { transform: translateY(-5px); background: #2563EB; }
        .category-card i { font-size: 48px; margin-bottom: 15px; }
        .category-card h5 { font-weight: 700; }
        
        .footer { background: #0F172A; border-top: 1px solid #1E293B; padding: 50px 0 20px; margin-top: 60px; }
        .footer h5 { color: #F8FAFC; font-weight: 700; margin-bottom: 20px; }
        .footer p, .footer a { color: #94A3B8; text-decoration: none; }
        .footer a:hover { color: #F8FAFC; }
        
        @media (max-width: 768px) {
            .hero h1 { font-size: 32px; }
            .stats { gap: 15px; }
            .stat-item { padding: 15px 20px; min-width: 80px; }
            .stat-item h3 { font-size: 20px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-pc-display"></i> Webix PC
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-house"></i> الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link" href="builder.php"><i class="bi bi-tools"></i> بناء تجميعة</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>ابنِ جهازك المثالي <span>بثقة</span></h1>
        <p>اختر قطع الكمبيوتر المناسبة وافحص التوافق بسهولة مع Webix PC</p>
        <a href="builder.php" class="btn btn-primary btn-lg"><i class="bi bi-arrow-left"></i> ابدأ بناء التجميعة</a>
        
        <div class="stats">
            <div class="stat-item"><h3><?= $cpuCount ?></h3><p>معالجات</p></div>
            <div class="stat-item"><h3><?= $mbCount ?></h3><p>لوحات أم</p></div>
            <div class="stat-item"><h3><?= $gpuCount ?></h3><p>كروت شاشة</p></div>
            <div class="stat-item"><h3><?= $ramCount ?></h3><p>ذاكرة</p></div>
            <div class="stat-item"><h3><?= $psuCount ?></h3><p>مزودات طاقة</p></div>
            <div class="stat-item"><h3><?= $caseCount ?></h3><p>صناديق</p></div>
        </div>
    </div>
</section>

<section class="steps">
    <div class="container">
        <h2>كيف تعمل <span style="color:#2563EB;">Webix PC</span>؟</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="step-card">
                    <div class="icon"><i class="bi bi-hand-index-thumb"></i></div>
                    <h5>اختر القطع</h5>
                    <p>اختر القطع المناسبة لجهازك من مجموعتنا المتنوعة</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="icon"><i class="bi bi-check-circle"></i></div>
                    <h5>افحص التوافق</h5>
                    <p>نظامنا يفحص توافق القطع ويشرح لك كل التفاصيل</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="icon"><i class="bi bi-share"></i></div>
                    <h5>احفظ أو شارك</h5>
                    <p>احفظ تجميعتك أو شاركها مع الأصدقاء</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="categories">
    <div class="container">
        <h2>أشهر أنواع <span style="color:#2563EB;">التجميعات</span></h2>
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="category-card">
                    <i class="bi bi-joystick"></i>
                    <h5>ألعاب</h5>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="category-card">
                    <i class="bi bi-code-square"></i>
                    <h5>برمجة</h5>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="category-card">
                    <i class="bi bi-film"></i>
                    <h5>مونتاج</h5>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="category-card">
                    <i class="bi bi-brush"></i>
                    <h5>تصميم</h5>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5><i class="bi bi-pc-display"></i> Webix PC</h5>
                <p>ابنِ جهازك المثالي بثقة</p>
            </div>
            <div class="col-md-4">
                <h5>روابط سريعة</h5>
                <p><a href="#">الرئيسية</a></p>
                <p><a href="builder.php">بناء تجميعة</a></p>
            </div>
            <div class="col-md-4">
                <h5>تواصل معنا</h5>
                <p><i class="bi bi-envelope"></i> info@webixpc.com</p>
                <p><i class="bi bi-twitter"></i> @WebixPC</p>
            </div>
        </div>
        <hr style="border-color: #1E293B; margin: 20px 0;">
        <p style="text-align: center; color: #94A3B8;">&copy; 2026 Webix PC. جميع الحقوق محفوظة</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>