{{--
واجهة الهبوط الرئيسية (Landing Page) لـ سُوار التعليمية.
تعتمد هذه الواجهة على تصميم Bento Grid الحديث وتستخدم GSAP للأنيميشن.
تم تنسيق الألوان لتتبع نمط الـ Dark Mode الاحترافي (Zinc & Violet).
--}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سُوار التعليمية | منظومة متكاملة لإدارة التعلم الذكي</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&family=Outfit:wght@400;600;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">

    <style>
        :root {
            --bg: #030712;
            --zinc-950: #030712;
            --zinc-900: #09090b;
            --zinc-800: #18181b;
            --zinc-700: #27272a;
            --primary: #7c3aed;
            --primary-glow: rgba(124, 58, 237, 0.3);
            --secondary: #f59e0b;
            --secondary-glow: rgba(245, 158, 11, 0.3);
            --text-primary: #f9fafb;
            --text-secondary: #a1a1aa;
            --border: rgba(255, 255, 255, 0.06);
            --accent-gradient: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: var(--bg);
            color: var(--text-primary);
            overflow-x: hidden;
            line-height: 1.7;
        }

        /* ── Typography Enhancements ── */
        h1,
        h2,
        h3,
        h4 {
            font-family: 'Tajawal', sans-serif;
            font-weight: 900;
        }

        .outfit {
            font-family: 'Outfit', sans-serif;
        }

        .gradient-text {
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ── Hero Section ── */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 120px 2rem;
            background: radial-gradient(circle at 50% -20%, rgba(124, 58, 237, 0.15), transparent 70%);
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(124, 58, 237, 0.08);
            border: 1px solid rgba(124, 58, 237, 0.2);
            color: var(--primary);
            padding: 10px 24px;
            border-radius: 100px;
            font-weight: 800;
            font-size: 0.85rem;
            margin-bottom: 2.5rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .hero-title {
            font-size: clamp(3rem, 8vw, 5.5rem);
            line-height: 1;
            margin-bottom: 2rem;
            letter-spacing: -2px;
        }

        .hero-desc {
            font-size: 1.25rem;
            color: var(--text-secondary);
            max-width: 800px;
            margin: 0 auto 3.5rem;
            font-weight: 500;
        }

        /* ── Navigation ── */
        nav {
            position: fixed;
            top: 24px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1200px;
            padding: 12px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(3, 7, 18, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            border-radius: 100px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .nav-brand {
            font-weight: 900;
            font-size: 1.75rem;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-brand span {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            gap: 40px;
        }

        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #fff;
        }

        /* ── Buttons ── */
        .btn-premium {
            padding: 16px 40px;
            background: var(--primary);
            color: #fff;
            font-weight: 800;
            font-size: 1.05rem;
            border-radius: 100px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            box-shadow: 0 10px 20px var(--primary-glow);
        }

        .btn-premium:hover {
            transform: scale(1.05) translateY(-3px);
            box-shadow: 0 20px 40px var(--primary-glow);
            color: #fff;
        }

        .btn-secondary {
            padding: 16px 40px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            color: #fff;
            font-weight: 700;
            border-radius: 100px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--text-secondary);
        }

        /* ── Section Logic ── */
        .section-padding {
            padding: 120px 0;
        }

        .section-title-large {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .section-subtitle {
            color: var(--text-secondary);
            text-align: center;
            max-width: 700px;
            margin: 0 auto 80px;
            font-size: 1.15rem;
        }

        /* ── Feature Cards ── */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
        }

        .feature-card {
            background: var(--zinc-900);
            border: 1px solid var(--border);
            padding: 48px;
            border-radius: 32px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at top right, rgba(124, 58, 237, 0.1), transparent 50%);
            opacity: 0;
            transition: 0.4s;
        }

        .feature-card:hover {
            transform: translateY(-12px);
            border-color: rgba(124, 58, 237, 0.3);
            background: #0d0d10;
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon-wrapper {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 32px;
            transition: 0.5s;
        }

        .feature-card:hover .feature-icon-wrapper {
            background: var(--primary);
            color: #fff;
            transform: rotate(10deg) scale(1.1);
        }

        .feature-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #fff;
        }

        .feature-description {
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.8;
        }

        /* ── Step-by-Step ── */
        .process-step {
            display: flex;
            gap: 48px;
            margin-bottom: 64px;
            align-items: center;
        }

        .step-number {
            font-size: 6rem;
            font-family: 'Outfit', sans-serif;
            font-weight: 900;
            line-height: 1;
            color: rgba(255, 255, 255, 0.03);
            -webkit-text-stroke: 1px rgba(255, 255, 255, 0.1);
        }

        .step-content h3 {
            font-size: 2rem;
            margin-bottom: 12px;
            color: var(--primary);
        }

        /* ── About Section ── */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            grid-template-rows: repeat(2, 300px);
            gap: 24px;
        }

        .bento-item {
            background: var(--zinc-900);
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .bento-1 {
            grid-column: span 8;
            grid-row: span 1;
            background: linear-gradient(to right, rgba(124, 58, 237, 0.2), transparent), var(--zinc-900);
        }

        .bento-2 {
            grid-column: span 4;
            grid-row: span 2;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .bento-3 {
            grid-column: span 4;
            grid-row: span 1;
        }

        .bento-4 {
            grid-column: span 4;
            grid-row: span 1;
        }

        /* ── Footer ── */
        footer {
            background: #020205;
            padding: 100px 0 48px;
            border-top: 1px solid var(--border);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 64px;
            margin-bottom: 80px;
        }

        .footer-logo {
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 24px;
        }

        .footer-logo span {
            color: var(--primary);
        }

        .footer-title {
            color: #fff;
            font-size: 1.1rem;
            margin-bottom: 24px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .footer-link {
            color: var(--text-secondary);
            text-decoration: none;
            display: block;
            margin-bottom: 12px;
            transition: 0.3s;
        }

        .footer-link:hover {
            color: var(--primary);
            padding-right: 8px;
        }

        .dev-badge {
            background: var(--zinc-800);
            padding: 32px;
            border-radius: 24px;
            border: 1px solid var(--border);
        }

        /* ── Vision Bridge ── */
        .vision-bridge {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
            border: 1px solid var(--border);
            border-radius: 48px;
            padding: 80px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            margin: 60px 0;
            backdrop-filter: blur(10px);
        }

        .vision-bridge::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, var(--primary-glow) 0%, transparent 70%);
            opacity: 0.3;
            z-index: -1;
        }

        .vision-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 900;
            margin-bottom: 1.5rem;
        }

        .vision-text {
            font-size: 1.25rem;
            color: var(--text-secondary);
            max-width: 900px;
            margin: 0 auto 2.5rem;
            line-height: 2;
        }

        .vision-icon {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 2rem;
            filter: drop-shadow(0 0 20px var(--primary-glow));
        }

        /* ── Animations ── */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .float {
            animation: float 6s ease-in-out infinite;
        }

        @media (max-width: 992px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .bento-grid {
                display: flex;
                flex-direction: column;
            }

            .process-step {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav>
        <a href="#" class="nav-brand">سُوار<span>.</span></a>
        <div class="nav-links d-none d-lg-flex">
            <a href="#features" class="nav-link">المميزات</a>
            <a href="#about" class="nav-link">المنظومة</a>
            <a href="#process" class="nav-link">كيف نعمل؟</a>
            <a href="#contact" class="nav-link">تواصل معنا</a>
        </div>
        <div class="d-flex gap-3">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isTeacher() ? route('teacher.dashboard') : route('student.dashboard')) }}"
                    class="btn-premium py-2 px-4">
                    <i class="fas fa-th-large"></i> لوحة التحكم
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-secondary py-2 px-4 d-none d-sm-block">دخول</a>
                <a href="{{ route('register') }}" class="btn-premium py-2 px-4">ابدأ الآن</a>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container text-center">
            <div class="hero-tag">
                <i class="fas fa-sparkles"></i> الجيل القادم من أنظمة إدارة التعلم
            </div>
            <h1 class="hero-title">
                منظومة سُوار<br>
                <span class="gradient-text">الذكية المتكاملة</span>
            </h1>
            <p class="hero-desc">
                أول منصة تعليمية عربية تدمج بين الذكاء الاصطناعي، أساليب التحفيز (Gamification)، والتعلم القائم على
                المهام في بيئة رقمية آمنة ومبتكرة.
            </p>
            <div class="d-flex justify-content-center gap-4 flex-wrap">
                <a href="{{ route('register') }}" class="btn-premium">انضم إلينا اليوم <i
                        class="fas fa-arrow-left"></i></a>
                <a href="#about" class="btn-secondary">استكشف النظام</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section-padding container">
        <h2 class="section-title-large">أركان التجربة التعليمية</h2>
        <p class="section-subtitle">لقد أعدنا تعريف مفهوم الـ LMS لنقدم لك نظاماً يتجاوز مجرد تخزين الدروس إلى صناعة
            المعرفة.</p>

        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon-wrapper"><i class="fas fa-microchip"></i></div>
                <h3 class="feature-title">خوارزميات التعلم التكيفي</h3>
                <p class="feature-description">
                    محرك ذكاء اصطناعي يقوم بتحليل سلوك المتعلم لحظياً، لرسم مسار تعليمي مخصص يتجاوز الثغرات المعرفية
                    ويضمن تحقيق أقصى استفادة من المحتوى.
                </p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrapper"><i class="fas fa-gamepad"></i></div>
                <h3 class="feature-title">محرك التحفيز الديناميكي</h3>
                <p class="feature-description">
                    نظام Gamification متقدم يدمج عناصر اللعب (Points, Badges, Leaderboards) في صلب العملية التعليمية
                    لرفع معدلات التفاعل بنسبة تصل إلى 80%.
                </p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrapper"><i class="fas fa-chart-pie"></i></div>
                <h3 class="feature-title">تحليلات البيانات الضخمة</h3>
                <p class="feature-description">
                    توليد تقارير تنبؤية (Predictive Analytics) تساعد المعلمين على اكتشاف الطلاب المتعثرين قبل وقوع الفشل
                    الأكاديمي بناءً على أنماط التفاعل.
                </p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrapper"><i class="fas fa-bolt"></i></div>
                <h3 class="feature-title">بنية PWA فائقة السرعة</h3>
                <p class="feature-description">
                    تقنية Progressive Web App تتيح الوصول للمنصة كأنها تطبيق أصلي على الجوال، مع دعم العمل في بيئات
                    الاتصال الضعيف وسرعة استجابة مذهلة.
                </p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrapper"><i class="fas fa-robot"></i></div>
                <h3 class="feature-title">الأتمتة الكاملة للتقييم</h3>
                <p class="feature-description">
                    نظام تقييم آلي للواجبات والاختبارات يوفر تغذية راجعة فورية للطلاب، مما يقلل العبء الإداري على
                    المعلمين بنسبة 60% ويسرع وتيرة التعلم.
                </p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrapper"><i class="fas fa-layer-group"></i></div>
                <h3 class="feature-title">هيكلية الخدمات المصغرة</h3>
                <p class="feature-description">
                    تصميم برمجي متطور يضمن استقرار النظام تحت ضغط آلاف المستخدمين المتزامنين، مع مرونة عالية في إضافة
                    مهارات تعليمية جديدة مستقبلاً.
                </p>
            </div>
        </div>
    </section>

    <!-- Vision Bridge Section -->
    <section class="container" id="vision-bridge">
        <div class="vision-bridge">
            <div class="vision-icon float">
                <i class="fas fa-rocket-launch"></i>
            </div>
            <h2 class="vision-title">نصنع المستقبل <span class="gradient-text">بالعلم والابتكار</span></h2>
            <p class="vision-text">
                في سُوار، نؤمن أن كل طالب هو قصة نجاح تنتظر أن تُكتب. نحن لا نقدم دروساً فحسب، بل نبني بيئة رقمية ملهمة
                تمكنك من تجاوز حدودك والوصول إلى أقصى إمكانياتك. انضم إلى رحلة المعرفة اليوم واكتشف آفاقاً جديدة لم تكن
                تتخيلها.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn-premium">ابدأ رحلتك الآن</a>
                <a href="#contact" class="btn-secondary">تواصل معنا</a>
            </div>
        </div>
    </section>

    <!-- About / Bento Section -->
    <section id="about" class="section-padding container">
        <h2 class="section-title-large">أكثر من مجرد منصة</h2>
        <p class="section-subtitle">نحن نبني جسراً بين التكنولوجيا الحديثة واحتياجات التعليم العربي المعاصر.</p>

        <div class="bento-grid">
            <div class="bento-item bento-1">
                <h3 class="fw-900 mb-3">الرؤية التقنية للمشروع</h3>
                <p class="text-secondary">تم تطوير سُوار باستخدام تقنيات Laravel 12 و GSAP لتقديم واجهة مستخدم هي الأسرع
                    والأكثر سلاسة، مع بنية قاعدة بيانات مصممة للتعامل مع آلاف المستخدمين بكفاءة عالية.</p>
            </div>
            <div class="bento-item bento-2">
                <div class="float">
                    <i class="fas fa-graduation-cap text-primary" style="font-size: 5rem;"></i>
                    <h2 class="mt-4 fw-900 outfit">+5000</h2>
                    <p class="text-secondary">طالب مستهدف</p>
                </div>
            </div>
            <div class="bento-item bento-3">
                <h4 class="fw-800 text-primary mb-2">للمعلمين</h4>
                <p class="small text-secondary">أدوات أتمتة التصحيح ومتابعة الفصول الدراسية بضغطة زر واحدة.</p>
            </div>
            <div class="bento-item bento-4">
                <h4 class="fw-800 text-secondary mb-2">للطلاب</h4>
                <p class="small text-secondary">ملف شخصي يعكس الإنجازات والمهارات المكتسبة بشكل بصري جذاب.</p>
            </div>
        </div>
    </section>

    <!-- How it Works / Process -->
    <section id="process" class="section-padding container">
        <h2 class="section-title-large">رحلة المتعلم في سُوار</h2>
        <div class="mt-5">
            <div class="process-step">
                <div class="step-number">01</div>
                <div class="step-content">
                    <h3>التحقق والتنسيب</h3>
                    <p class="text-secondary">بمجرد التسجيل، يتم تحديد المستوى الدراسي للطالب لتوجيهه إلى الفصول
                        المناسبة له تلقائياً.</p>
                </div>
            </div>
            <div class="process-step">
                <div class="step-number">02</div>
                <div class="step-content">
                    <h3>التفاعل مع المحتوى</h3>
                    <p class="text-secondary">مشاهدة الدروس المرئية وقراءة المواد التعليمية المجهزة من قبل نخبة من
                        المعلمين.</p>
                </div>
            </div>
            <div class="process-step">
                <div class="step-number">03</div>
                <div class="step-content">
                    <h3>الإنجاز والتقييم</h3>
                    <p class="text-secondary">حل الاختبارات التفاعلية والقيام بالمهام العملية للحصول على النقاط ورفع
                        المستوى الأكاديمي.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Dev Info -->
    <section id="contact" class="section-padding container">
        <div class="dev-badge text-center">
            <h2 class="fw-900 mb-4">هل لديك استفسار؟</h2>
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <p class="mb-1 text-secondary">رقم الجوال</p>
                    <h5 class="fw-800" dir="ltr">+970 567 093 747</h5>
                </div>
                <div class="col-md-4 border-start border-end" style="border-color: var(--border) !important;">
                    <p class="mb-1 text-secondary">البريد الإلكتروني</p>
                    <h5 class="fw-800">alitabash0@gmail.com</h5>
                </div>
                <div class="col-md-4">
                    <p class="mb-1 text-secondary">الموقع الجغرافي</p>
                    <h5 class="fw-800">مشروع تخرج - جامعه الاقصى</h5>
                </div>
            </div>
            <div class="mt-5">
                <a href="mailto:alitabash0@gmail.com" class="btn-premium">تحدث إلينا الآن <i
                        class="fas fa-envelope"></i></a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-logo">سُوار<span>.</span></div>
                    <p class="text-secondary">نحن نؤمن أن التعليم هو سُوار الذي يزين العقول، ولذلك نسعى لتقديمه بأفضل
                        حلة تقنية ممكنة.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="https://github.com/AliJT7" target="_blank" class="nav-link fs-4"><i
                                class="fab fa-github"></i></a>
                        <a href="#" class="nav-link fs-4"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div>
                    <h5 class="footer-title">المنصة</h5>
                    <a href="#features" class="footer-link">المميزات</a>
                    <a href="#about" class="footer-link">عن المنظومة</a>
                    <a href="#process" class="footer-link">كيف نعمل؟</a>
                </div>
                <div>
                    <h5 class="footer-title">المساعدة</h5>
                    <a href="#" class="footer-link">الأسئلة الشائعة</a>
                    <a href="#" class="footer-link">الدعم الفني</a>
                    <a href="#" class="footer-link">الشروط والأحكام</a>
                </div>
                <div class="dev-badge p-4">
                    <h6 class="fw-900 mb-2">مطور المنظومة</h6>
                    <p class="text-white fw-800 mb-1">علي جهاد علي الطبش</p>
                    <p class="small text-secondary mb-0">كليه الحاسبات - تكنولوجيا الملعومات التطبيقيه</p>
                </div>
            </div>
            <div class="text-center pt-4 border-top" style="border-color: var(--border) !important;">
                <p class="small text-secondary">جميع الحقوق محفوظة © 2026 | سُوار التعليمية</p>
            </div>
        </div>
    </footer>

    <!-- GSAP Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            gsap.registerPlugin(ScrollTrigger);

            // Hero Staggered Animation
            const heroTl = gsap.timeline();
            heroTl.from(".hero-tag", { y: -20, opacity: 0, duration: 0.8 })
                .from(".hero-title", { y: 40, opacity: 0, duration: 1, ease: "power4.out" }, "-=0.4")
                .from(".hero-desc", { y: 20, opacity: 0, duration: 0.8 }, "-=0.6")
                .from(".hero .btn-premium, .hero .btn-secondary", { y: 20, opacity: 0, stagger: 0.2 }, "-=0.6");

            // Scroll Reveal for Cards
            gsap.from(".feature-card", {
                scrollTrigger: { trigger: ".feature-grid", start: "top 85%" },
                y: 60, opacity: 0, stagger: 0.1, duration: 1, ease: "power3.out"
            });

            // Process Steps Reveal
            gsap.from(".process-step", {
                scrollTrigger: { trigger: "#process", start: "top 80%" },
                x: -50, opacity: 0, stagger: 0.3, duration: 1
            });

            // Vision Bridge Animation
            gsap.from(".vision-bridge", {
                scrollTrigger: { trigger: "#vision-bridge", start: "top 85%" },
                scale: 0.9, opacity: 0, duration: 1.2, ease: "back.out(1.7)"
            });
            gsap.from(".vision-bridge > *", {
                scrollTrigger: { trigger: "#vision-bridge", start: "top 80%" },
                y: 30, opacity: 0, stagger: 0.2, duration: 1, ease: "power2.out"
            });
        });
    </script>
</body>

</html>