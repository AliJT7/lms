<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فشل التحقق | سُوار</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: #030712; color: #fff; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .verify-card { background: #09090b; border: 1px solid rgba(255,255,255,0.1); border-radius: 32px; padding: 48px; width: 100%; max-width: 500px; text-align: center; }
        .icon-box { width: 100px; height: 100px; background: rgba(239, 68, 68, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 32px; font-size: 3rem; color: #ef4444; }
        h1 { font-size: 2rem; font-weight: 900; margin-bottom: 12px; }
        p { color: #a1a1aa; margin-bottom: 40px; }
        .btn { display: inline-block; padding: 16px 40px; background: #1e293b; color: #fff; text-decoration: none; border-radius: 100px; font-weight: 700; }
    </style>
</head>
<body>
    <div class="verify-card">
        <div class="icon-box"><i class="fas fa-times-circle"></i></div>
        <h1>عذراً، الكود غير صحيح</h1>
        <p>لا يوجد سجل لشهادة بالكود المذكور ({{ $code }}). يرجى التأكد من الكود والمحاولة مرة أخرى.</p>
        <a href="/" class="btn">العودة للرئيسية</a>
    </div>
</body>
</html>
