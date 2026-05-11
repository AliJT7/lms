<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شهادة إتمام - {{ $certificate->student->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #7c3aed;
            --secondary: #f59e0b;
            --border: #e2e8f0;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .certificate-container {
            width: 100%;
            max-width: 1000px;
            background: #fff;
            padding: 60px;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            border: 20px solid #fff;
            outline: 2px solid var(--border);
            overflow: hidden;
        }

        /* Border Decoration */
        .certificate-container::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border: 2px solid var(--primary);
            margin: 10px;
            pointer-events: none;
        }

        .corner-decoration {
            position: absolute;
            width: 150px;
            height: 150px;
            border: 15px solid var(--primary);
            opacity: 0.1;
        }
        .top-left { top: -75px; left: -75px; border-radius: 50%; }
        .bottom-right { bottom: -75px; right: -75px; border-radius: 50%; }

        .header { text-align: center; margin-bottom: 40px; }
        .logo { font-size: 2.5rem; font-weight: 900; color: #1e293b; margin-bottom: 10px; }
        .logo span { color: var(--primary); }
        
        .title {
            font-size: 3.5rem;
            font-weight: 900;
            color: #1e293b;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .subtitle {
            font-size: 1.2rem;
            color: #64748b;
            margin-bottom: 50px;
        }

        .content { text-align: center; margin-bottom: 50px; }
        .present { font-size: 1.4rem; color: #64748b; margin-bottom: 20px; }
        .student-name {
            font-size: 3rem;
            font-weight: 900;
            color: var(--primary);
            margin-bottom: 20px;
            border-bottom: 2px solid #f1f5f9;
            display: inline-block;
            padding: 0 40px;
        }
        
        .achievement-text {
            font-size: 1.4rem;
            line-height: 1.8;
            color: #334155;
            max-width: 800px;
            margin: 0 auto;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 60px;
            padding-top: 40px;
        }

        .signature { text-align: center; width: 200px; }
        .sig-line { border-top: 2px solid #1e293b; margin-bottom: 10px; }
        .sig-name { font-weight: 700; color: #1e293b; }
        .sig-title { font-size: 0.9rem; color: #64748b; }

        .verification { text-align: right; }
        .qr-placeholder {
            width: 100px;
            height: 100px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            margin-right: auto;
        }
        .code { font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 0.9rem; color: #1e293b; }

        .stamp {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 120px;
            border: 4px double var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            font-weight: 900;
            opacity: 0.4;
            transform: translateX(-50%) rotate(-15deg);
        }

        @media print {
            body { background: #fff; padding: 0; }
            .certificate-container { box-shadow: none; border: none; outline: none; }
            .no-print { display: none; }
        }

        .actions {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            border: none;
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
        }
    </style>
</head>
<body>

    <div class="actions no-print">
        <button onclick="window.print()" class="btn"><i class="fas fa-print"></i> طباعة الشهادة</button>
        <a href="{{ route('student.certificates.index') }}" class="btn" style="background: #1e293b;"><i class="fas fa-arrow-right"></i> عودة</a>
    </div>

    <div class="certificate-container">
        <div class="corner-decoration top-left"></div>
        <div class="corner-decoration bottom-right"></div>
        
        <div class="header">
            <div class="logo">سُوار<span>.</span></div>
            <h1 class="title">شهادة إنجاز</h1>
            <p class="subtitle">تصدر هذه الشهادة اعترافاً بالتفوق الأكاديمي</p>
        </div>

        <div class="content">
            <p class="present">نشهد بأن الطالب / الطالبة:</p>
            <h2 class="student-name">{{ $certificate->student->name }}</h2>
            <p class="achievement-text">
                قد أكمل بنجاح مادة <strong>{{ $certificate->subject->name }}</strong> 
                للسنة الدراسية 2026 ضمن صف <strong>{{ $certificate->grade_name }}</strong>، 
                وقد حصل على تقدير نهائي بنسبة <strong>{{ $certificate->final_score }}%</strong>.
            </p>
        </div>

        <div class="stamp">
            <span>معتمد</span>
        </div>

        <div class="footer">
            <div class="signature">
                <div class="sig-line"></div>
                <p class="sig-name">{{ $certificate->teacher->name }}</p>
                <p class="sig-title">معلم المادة</p>
            </div>
            
            <div class="verification">
                <div class="qr-placeholder">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($certificate->getVerificationUrl()) }}" alt="QR Code">
                </div>
                <p class="code">كود التحقق: {{ $certificate->certificate_code }}</p>
                <p style="font-size: 0.7rem; color: #64748b; margin-top: 5px;">يمكن التحقق من صحة هذه الشهادة عبر مسح الرمز</p>
            </div>

            <div class="signature">
                <div class="sig-line"></div>
                <p class="sig-name">إدارة منظومة سُوار</p>
                <p class="sig-title">قسم الشؤون التعليمية</p>
            </div>
        </div>
    </div>

</body>
</html>
