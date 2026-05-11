<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحقق من الشهادة | سُوار</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: #030712; color: #fff; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .verify-card { background: #09090b; border: 1px solid rgba(255,255,255,0.1); border-radius: 32px; padding: 48px; width: 100%; max-width: 600px; text-align: center; }
        .icon-box { width: 100px; height: 100px; background: rgba(34, 197, 94, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 32px; font-size: 3rem; color: #22c55e; }
        h1 { font-size: 2rem; font-weight: 900; margin-bottom: 12px; }
        .status { color: #22c55e; font-weight: 700; margin-bottom: 40px; }
        .info-grid { text-align: right; background: rgba(255,255,255,0.02); border-radius: 20px; padding: 24px; margin-bottom: 40px; }
        .info-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .info-row:last-child { border: none; }
        .label { color: #a1a1aa; }
        .value { font-weight: 700; }
        .btn { display: inline-block; padding: 16px 40px; background: #7c3aed; color: #fff; text-decoration: none; border-radius: 100px; font-weight: 700; }
    </style>
</head>
<body>
    <div class="verify-card">
        <div class="icon-box"><i class="fas fa-check-circle"></i></div>
        <h1>تم التحقق من الشهادة</h1>
        <p class="status">هذه شهادة رسمية صادرة عن منظومة سُوار التعليمية</p>
        
        <div class="info-grid">
            <div class="info-row">
                <span class="label">اسم الطالب:</span>
                <span class="value">{{ $certificate->student->name }}</span>
            </div>
            <div class="info-row">
                <span class="label">المادة الدراسية:</span>
                <span class="value">{{ $certificate->subject->name }}</span>
            </div>
            <div class="info-row">
                <span class="label">الصف الدراسي:</span>
                <span class="value">{{ $certificate->grade_name }}</span>
            </div>
            <div class="info-row">
                <span class="label">الدرجة النهائية:</span>
                <span class="value">{{ $certificate->final_score }}%</span>
            </div>
            <div class="info-row">
                <span class="label">تاريخ الإصدار:</span>
                <span class="value">{{ $certificate->issued_at->format('Y/m/d') }}</span>
            </div>
            <div class="info-row">
                <span class="label">كود التحقق:</span>
                <span class="value">{{ $certificate->certificate_code }}</span>
            </div>
        </div>

        <a href="/" class="btn">العودة للرئيسية</a>
    </div>
</body>
</html>
