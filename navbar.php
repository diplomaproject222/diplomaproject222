<?php
// navbar.php
// شريط التنقّل + زر تغيير اللغة + إظهار اسم المستخدم

$userName = $_SESSION['user_name'] ?? null;
?>
<header class="main-header">
    <div class="logo-area">
        <i class="fa-solid fa-glasses"></i>
        <div class="logo-text">
            <span class="text-en">Smart Glasses Tracker</span>
            <span class="text-ar">نظام تتبع النظارة الذكية</span>
        </div>
    </div>

    <nav class="main-nav">
        <a href="dashboard.php">
            <i class="fa-solid fa-house"></i>
            <span class="text-en">Home</span>
            <span class="text-ar">الرئيسية</span>
        </a>

        <a href="dashboard.php#mapSection">
            <i class="fa-solid fa-map-location-dot"></i>
            <span class="text-en">Tracking Map</span>
            <span class="text-ar">خريطة التتبع</span>
        </a>

        <?php if (!$userName): ?>
            <a href="register.php">
                <i class="fa-solid fa-user-plus"></i>
                <span class="text-en">Register</span>
                <span class="text-ar">إنشاء حساب</span>
            </a>
            <a href="login.php">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span class="text-en">Login</span>
                <span class="text-ar">تسجيل الدخول</span>
            </a>
        <?php else: ?>
            <span class="welcome-chip">
                <i class="fa-solid fa-user"></i>
                <span class="text-en">Welcome, <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="text-ar">أهلاً، <?php echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); ?></span>
            </span>
            <a href="logout.php" class="logout-link">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span class="text-en">Logout</span>
                <span class="text-ar">تسجيل الخروج</span>
            </a>
        <?php endif; ?>

        <!-- زر تغيير اللغة -->
        <button type="button" class="lang-toggle" id="langToggleBtn">
            <i class="fa-solid fa-language"></i>
            <span class="text-en">العربية</span>
            <span class="text-ar">English</span>
        </button>
    </nav>
</header>

<style>
    /* التبديل بين العربي والإنجليزي */
    .text-en, .text-ar { display: inline; }
    body.lang-en .text-ar { display: none; }
    body.lang-ar .text-en { display: none; }

    .main-header {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #fff;
        padding: 10px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 2px 10px rgba(15,23,42,0.35);
        position: sticky;
        top: 0;
        z-index: 100;
    }
    .logo-area {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .logo-area i {
        font-size: 26px;
    }
    .logo-text {
        display: flex;
        flex-direction: column;
        font-size: 13px;
        line-height: 1.2;
    }
    .logo-text .text-en { font-weight: 600; }
    .logo-text .text-ar { font-size: 12px; opacity: 0.9; }

    .main-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        font-size: 13px;
    }
    .main-nav a,
    .main-nav .welcome-chip,
    .main-nav .lang-toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        text-decoration: none;
        color: #e5e7eb;
        background: rgba(15,23,42,0.15);
        border: none;
        transition: background 0.2s, transform 0.1s, box-shadow 0.1s;
        cursor: pointer;
        white-space: nowrap;
    }
    .main-nav a:hover,
    .main-nav .lang-toggle:hover {
        background: rgba(15,23,42,0.35);
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .welcome-chip {
        background: rgba(15,23,42,0.05);
        cursor: default;
        box-shadow: none;
    }
    .logout-link {
        background: #dc2626;
    }
    .logout-link:hover {
        background: #b91c1c;
    }
    .main-nav i {
        font-size: 14px;
    }
    .lang-toggle {
        background: #fbbf24;
        color: #111827;
        font-weight: 600;
    }
    .lang-toggle:hover {
        background: #f59e0b;
    }

    @media (max-width: 720px) {
        .main-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .main-nav {
            width: 100%;
        }
    }
</style>

<script>
    // حفظ واستخدام لغة الموقع
    (function () {
        const body = document.body;
        const btn  = document.getElementById('langToggleBtn');

        let saved = localStorage.getItem('siteLang');
        if (saved !== 'ar' && saved !== 'en') {
            saved = 'en';
        }
        body.classList.remove('lang-en', 'lang-ar');
        body.classList.add('lang-' + saved);

        if (btn) {
            btn.addEventListener('click', function () {
                const current = body.classList.contains('lang-ar') ? 'ar' : 'en';
                const next = current === 'en' ? 'ar' : 'en';
                body.classList.remove('lang-en', 'lang-ar');
                body.classList.add('lang-' + next);
                localStorage.setItem('siteLang', next);
            });
        }
    })();
</script>
