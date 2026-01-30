<?php
// Récupération de l'état (success ou error) depuis l'URL
$status = isset($_GET['status']) ? $_GET['status'] : 'error';
$message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : 'حدث خطأ غير متوقع';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حالة التسجيل</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00674F;
            --danger: #dc3545;
            --text: #333;
        }
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f0f4f3;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text);
        }
        .card {
            background: white;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
            animation: slideUp 0.5s ease-out;
        }
        
        /* Animation d'apparition */
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Styles de l'icône */
        .icon-box {
            font-size: 80px;
            margin-bottom: 20px;
            display: inline-block;
            animation: popIn 0.6s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        }
        @keyframes popIn {
            0% { transform: scale(0); }
            100% { transform: scale(1); }
        }

        .success .icon-box { color: var(--primary); }
        .error .icon-box { color: var(--danger); }

        h1 { margin: 0 0 10px 0; font-size: 28px; }
        p { color: #666; font-size: 18px; line-height: 1.6; margin-bottom: 30px; }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        
        .btn-home {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 103, 79, 0.3);
        }
        .btn-home:hover { background-color: #004d3b; transform: translateY(-2px); }

        .btn-retry {
            background-color: var(--danger);
            color: white;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }
        .btn-retry:hover { background-color: #c82333; transform: translateY(-2px); }

    </style>
</head>
<body>

    <div class="card <?php echo $status; ?>">
        
        <?php if ($status == 'success'): ?>
            <div class="icon-box">
                <i class="ri-checkbox-circle-fill"></i>
            </div>
            <h1>تم التسجيل بنجاح!</h1>
            <p>شكراً لك. تم حفظ بيانات الفريق واللاعبين في قاعدة البيانات بنجاح.</p>
            <a href="index.php" class="btn btn-home">
                <i class="ri-home-4-line"></i> العودة للصفحة الرئيسية
            </a>

        <?php else: ?>
            <div class="icon-box">
                <i class="ri-error-warning-fill"></i>
            </div>
            <h1>فشل التسجيل</h1>
            <p>حدث خطأ أثناء محاولة حفظ البيانات.<br>
            <span style="font-size:0.8em; color:#999;">(<?php echo $message; ?>)</span></p>
            <a href="index.php" class="btn btn-retry">
                <i class="ri-refresh-line"></i> المحاولة مرة أخرى
            </a>
        <?php endif; ?>

    </div>

</body>
</html>