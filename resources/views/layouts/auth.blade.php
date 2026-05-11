<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'سُوار - المنصة التعليمية')</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">

    <style>
        :root {
            --bg: #030712;
            --zinc-900: #111827;
            --zinc-800: #1f2937;
            --primary: #7c3aed;
            --primary-hover: #6d28d9;
            --accent: #f59e0b;
            --text: #f9fafb;
            --muted: #9ca3af;
            --border: rgba(255, 255, 255, 0.08);
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            background-image: radial-gradient(circle at 50% 50%, rgba(124, 58, 237, 0.05), transparent 50%);
        }

        .auth-card {
            background: var(--zinc-900);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            animation: slideIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-brand h2 {
            font-weight: 900;
            font-size: 2rem;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .auth-brand span { color: var(--primary); }

        .auth-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            display: inline-block;
            animation: pulse 2s infinite ease-in-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); filter: drop-shadow(0 0 0px var(--primary)); }
            50% { transform: scale(1.1); filter: drop-shadow(0 0 10px var(--primary)); }
            100% { transform: scale(1); filter: drop-shadow(0 0 0px var(--primary)); }
        }

        .form-control {
            background: var(--zinc-800);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 12px;
            padding: 0.8rem 1.2rem;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: var(--zinc-800);
            border-color: var(--primary);
            color: var(--text);
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.15);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--muted);
            margin-bottom: 0.5rem;
        }

        .btn-auth {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            font-size: 1rem;
            font-weight: 800;
            width: 100%;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.2);
        }

        .btn-auth:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(124, 58, 237, 0.3);
        }

        .divider {
            border-top: 1px solid var(--border);
            margin: 2rem 0;
            position: relative;
        }

        .demo-box {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.25rem;
            font-size: 0.85rem;
        }

        .demo-box p { margin: 0; color: var(--muted); }
        .demo-box strong { color: var(--text); }
        
        a { color: var(--primary); text-decoration: none; font-weight: 600; }
        a:hover { color: var(--primary-hover); text-decoration: underline; }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
            border-radius: 12px;
        }
    </style>
</head>
<body>
    @yield('content')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Service Worker Cleanup
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations().then(function(registrations) {
                for(let registration of registrations) {
                    registration.unregister();
                }
            });
        }
    </script>
</body>
</html>
