<?php
/* ==========================================
   منوی کافه زاگرس کارزین
   برای تغییر نام یا قیمت، فقط همین دو لیست را ویرایش کن.
========================================== */

$hotCoffees = [
    'اسپرسو'   => '۹۰,۰۰۰',
    'آمریکانو' => '۹۵,۰۰۰',
    'لاته'     => '۱۱۰,۰۰۰',
    'کاپوچینو' => '۱۲۰,۰۰۰',
    'موکا'     => '۱۳۰,۰۰۰',
    'فلت وایت' => '۱۴۰,۰۰۰',
    'کورتادو'  => '۱۲۰,۰۰۰',
];

$coldCoffees = [
    'آیس آمریکانو' => '۱۳۰,۰۰۰',
    'آیس لاته'     => '۱۴۰,۰۰۰',
    'آیس موکا'     => '۱۵۰,۰۰۰',
    'کلد برو'      => '۱۴۰,۰۰۰',
    'آفوگاتو'      => '۱۶۰,۰۰۰',
];

$categories = [
    [
        'id'    => 'hot',
        'title' => 'قهوه‌های گرم',
        'icon'  => 'i-cup',
        'image' => 'images/hot.webp',
        'alt'   => 'فنجان قهوه گرم با طرح روی فوم',
        'note'  => 'طعم بی‌نظیر قهوه در ترکیب‌های خاص',
        'items' => $hotCoffees,
    ],
    [
        'id'    => 'cold',
        'title' => 'قهوه‌های سرد',
        'icon'  => 'i-glass',
        'image' => 'images/cold.webp',
        'alt'   => 'لیوان آیس لاته همراه یخ',
        'note'  => 'انتخابی خنک برای روزهای گرم',
        'items' => $coldCoffees,
    ],
];

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    <title>منوی قهوه | کافه زاگرس کارزین</title>
    <meta name="description" content="منوی آنلاین کافه زاگرس کارزین، شامل قهوه‌های گرم و سرد با طعمی به‌یادماندنی.">
    <meta name="theme-color" content="#1d0c04">
    <link rel="icon" type="image/png" href="images/logo.png">

    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">

    <style>
        :root {
            --bg: #1d0c04;
            --cream: #fbe3bc;
            --cream-light: #fff1da;
            --gold: #e39d4e;
            --line: #c98d4f;
            --white: #fff8ec;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-width: 280px;
            overflow-x: hidden;
            background: var(--bg);
            color: var(--white);
            font-family: Vazirmatn, Tahoma, Arial, sans-serif;
            line-height: 1.8;
            -webkit-font-smoothing: antialiased;
        }

        img { display: block; max-width: 100%; }

        .container {
            width: min(1040px, 100% - clamp(20px, 5vw, 64px));
            margin-inline: auto;
        }

        /* ---------- هدر ---------- */

        .hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background:
                radial-gradient(ellipse 60% 55% at 8% 42%, rgba(196, 122, 56, .45), transparent 70%),
                linear-gradient(180deg, #170a03, #3a1d0b 55%, #1d0c04);
        }

        .hero-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-areas: "text cup";
            align-items: end;
            max-width: 1100px;
            margin-inline: auto;
        }

        .hero-cup {
            grid-area: cup;
            width: 100%;
            aspect-ratio: 500 / 408;
            object-fit: cover;
            -webkit-mask-image:
                linear-gradient(to right, transparent, #000 14%, #000 66%, transparent 97%),
                linear-gradient(to bottom, transparent, #000 24%, #000 84%, transparent);
            -webkit-mask-composite: source-in;
            mask-image:
                linear-gradient(to right, transparent, #000 14%, #000 66%, transparent 97%),
                linear-gradient(to bottom, transparent, #000 24%, #000 84%, transparent);
            mask-composite: intersect;
        }

        .hero-text {
            grid-area: text;
            align-self: stretch;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            min-width: 0;
            text-align: center;
            padding-bottom: clamp(34px, 5vw, 70px);
        }

        .hero-mountain {
            width: 100%;
            aspect-ratio: 504 / 192;
            object-fit: cover;
            margin-bottom: -4%;
            -webkit-mask-image:
                linear-gradient(to right, transparent, #000 35%, #000 75%, transparent),
                linear-gradient(to bottom, transparent, #000 40%, #000 68%, transparent);
            -webkit-mask-composite: source-in;
            mask-image:
                linear-gradient(to right, transparent, #000 35%, #000 75%, transparent),
                linear-gradient(to bottom, transparent, #000 40%, #000 68%, transparent);
            mask-composite: intersect;
        }

        .hero h1 {
            position: relative;
            font-weight: 900;
            line-height: 1.45;
            text-shadow: 0 4px 18px rgba(0, 0, 0, .6);
        }

        .hero h1 small {
            display: block;
            color: #f6c786;
            font-size: clamp(19px, 3.4vw, 38px);
        }

        .hero h1 strong {
            display: block;
            color: var(--cream-light);
            font-size: clamp(30px, 6.6vw, 74px);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            width: min(80%, 370px);
            margin: 4px auto;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 2px;
            background: var(--gold);
        }

        .divider svg { width: 22px; height: 22px; color: var(--gold); }

        .tagline {
            color: var(--cream);
            font-size: clamp(12px, 1.8vw, 19px);
        }

        .logo {
            position: absolute;
            top: 14px;
            left: 50%;
            z-index: 2;
            width: clamp(84px, 13vw, 150px);
            height: auto;
            transform: translateX(-50%);
            filter: drop-shadow(0 6px 14px rgba(0, 0, 0, .5));
        }

        .wave {
            display: block;
            width: 100%;
            height: clamp(24px, 4vw, 52px);
        }

        .hero .wave { position: relative; margin-top: -14px; }

        /* ---------- دسته‌های منو ---------- */

        main { padding-block: 22px 40px; }

        .category { margin-bottom: clamp(38px, 5vw, 58px); scroll-margin-top: 12px; }

        .category-head {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            position: relative;
            z-index: 2;
            margin-bottom: -22px;
        }

        .category-head::before,
        .category-head::after {
            content: "";
            width: min(150px, 14%);
            height: 2px;
            background: var(--gold);
        }

        .category-head h2 {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 6px clamp(22px, 5vw, 46px);
            border-radius: 999px;
            background: linear-gradient(180deg, #fff0d4, #f4d3a2);
            color: #2a1105;
            font-size: clamp(19px, 3vw, 30px);
            font-weight: 900;
            white-space: nowrap;
            box-shadow: 0 8px 22px rgba(0, 0, 0, .4);
        }

        .category-head svg { width: 1.45em; height: 1.45em; }

        .card {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-areas: "list photo";
            border: 2px solid var(--line);
            border-radius: 24px;
            background: #1f0d05;
        }

        .photo {
            grid-area: photo;
            position: relative;
            min-height: 300px;
            overflow: hidden;
            border-radius: 0 0 0 22px;
            border-top-left-radius: 22px;
        }

        .photo img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            -webkit-mask-image: linear-gradient(to right, #000 70%, transparent);
            mask-image: linear-gradient(to right, #000 70%, transparent);
        }

        .list {
            grid-area: list;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 8px;
            min-width: 0;
            list-style: none;
            padding: clamp(32px, 4vw, 44px) clamp(10px, 2vw, 20px) 26px;
        }

        .item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 14px;
            border: 1px solid rgba(201, 141, 79, .22);
            border-radius: 12px;
            background: linear-gradient(90deg, rgba(92, 48, 22, .22), rgba(92, 48, 22, .5));
            transition: border-color .2s, background-color .2s;
        }

        .item:hover { border-color: var(--line); background-color: rgba(227, 157, 78, .12); }

        .item svg { flex-shrink: 0; width: 22px; height: 22px; color: var(--gold); }

        .item h3 {
            flex: 1;
            min-width: 0;
            font-size: clamp(14px, 1.8vw, 19px);
            font-weight: 700;
        }

        .price {
            color: #f7ae55;
            font-size: clamp(12px, 1.5vw, 16px);
            font-weight: 700;
            white-space: nowrap;
        }

        .note {
            position: absolute;
            bottom: 0;
            left: 50%;
            display: flex;
            align-items: center;
            gap: 14px;
            width: max-content;
            max-width: calc(100% - 28px);
            padding-inline: 12px;
            background: var(--bg);
            color: var(--cream);
            font-size: clamp(11px, 1.5vw, 15px);
            text-align: center;
            transform: translate(-50%, 50%);
        }

        .note::before,
        .note::after {
            content: "";
            width: clamp(10px, 8vw, 110px);
            height: 1px;
            background: var(--line);
        }

        .info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: clamp(10px, 3vw, 28px);
            max-width: 880px;
            margin-inline: auto;
            padding: 16px clamp(14px, 4vw, 44px);
            border: 2px solid var(--line);
            border-radius: 20px;
            background: linear-gradient(180deg, #3a1b0a, #24100a);
            text-align: center;
            font-size: clamp(13px, 1.8vw, 18px);
            font-weight: 700;
        }

        .info svg { flex-shrink: 0; width: clamp(22px, 4vw, 40px); height: clamp(22px, 4vw, 40px); color: var(--gold); }

        /* ---------- فوتر ---------- */

        footer { position: relative; background: var(--bg); }

        .footer-image {
            width: 100%;
            aspect-ratio: 1024 / 90;
            min-height: 100px;
            object-fit: cover;
            -webkit-mask-image: linear-gradient(to bottom, transparent, #000 40%);
            mask-image: linear-gradient(to bottom, transparent, #000 40%);
        }

        footer .wave { position: relative; margin-top: clamp(-52px, -4vw, -24px); margin-bottom: -2px; }

        .footer-text {
            position: relative;
            padding: 6px 14px calc(16px + env(safe-area-inset-bottom));
            background: #1d0c04;
            color: var(--cream);
            font-size: clamp(11px, 1.6vw, 15px);
            text-align: center;
        }

        .footer-text span { display: inline-block; padding-inline: 8px; }

        /* ---------- موبایل ---------- */

        @media (max-width: 700px) {
            .hero-inner {
                grid-template-columns: 1fr;
                grid-template-areas: "text" "cup";
            }

            .hero-text { padding: 96px 12px 0; position: relative; z-index: 1; }
            .hero-mountain { position: absolute; top: 0; left: 0; height: 230px; aspect-ratio: auto; z-index: -1; margin: 0; }
            .hero h1 strong { font-size: clamp(34px, 12vw, 62px); }

            .hero-cup {
                max-width: 520px;
                margin: -6px auto 0;
                -webkit-mask-image:
                    linear-gradient(to right, transparent, #000 8%, #000 80%, transparent),
                    linear-gradient(to bottom, transparent, #000 25%);
                mask-image:
                    linear-gradient(to right, transparent, #000 8%, #000 80%, transparent),
                    linear-gradient(to bottom, transparent, #000 25%);
            }

            .card {
                grid-template-columns: minmax(0, 1fr);
                grid-template-areas: "photo" "list";
            }

            .photo {
                min-height: 0;
                aspect-ratio: 16 / 11;
                border-radius: 22px 22px 0 0;
            }

            .photo img {
                top: 20px;
                height: calc(100% - 20px);
                -webkit-mask-image: linear-gradient(to bottom, transparent, #000 8%, #000 72%, transparent);
                mask-image: linear-gradient(to bottom, transparent, #000 8%, #000 72%, transparent);
            }

            .list { padding-top: 6px; }
        }

        @media (max-width: 360px) {
            .item { gap: 6px; padding-inline: 8px; }
            .item svg { width: 16px; height: 16px; }
            .item h3 { font-size: 13px; }
            .price { font-size: 11px; }
            .category-head { gap: 8px; }
            .category-head h2 { gap: 8px; padding-inline: 16px; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>

<body>

    <!-- آیکن‌ها -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display:none">
        <symbol id="i-bean" viewBox="0 0 24 24">
            <g transform="rotate(38 12 12)">
                <ellipse cx="12" cy="12" rx="8" ry="11" fill="currentColor"/>
                <path d="M13 1.5C8 7 16 16 11 22.5" fill="none" stroke="#2a1105" stroke-width="2.2"/>
            </g>
        </symbol>
        <symbol id="i-cup" viewBox="0 0 24 24">
            <path fill="currentColor" d="M4 10h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5zM3 21h15v1.6H3z"/>
            <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M17 11.5h1.5a2.7 2.7 0 0 1 0 5.400H16M8 2c-2 2 2 3 0 5.500M13 2c-2 2 2 3 0 5.500"/>
        </symbol>
        <symbol id="i-glass" viewBox="0 0 24 24">
            <path fill="currentColor" d="M5 7h14l-1.8 15.500H6.800z"/>
            <path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M12 7l3-6h3"/>
            <path fill="none" stroke="#fbe3bc" stroke-width="1.3" d="M6 10.500h12"/>
            <circle cx="10" cy="15" r="1.400" fill="#fbe3bc"/>
            <circle cx="14" cy="18" r="1.700" fill="#fbe3bc"/>
        </symbol>
    </svg>

    <header class="hero">
        <img class="logo" src="images/logo.png" alt="لوگوی کافه زاگرس" width="172" height="172">

        <div class="hero-inner">
            <div class="hero-text">
                <img class="hero-mountain" src="images/hero-mountain.webp" alt="" width="504" height="192">
                <h1>
                    <small>منوی قهوه</small>
                    <strong>کافه زاگرس</strong>
                </h1>
                <div class="divider" aria-hidden="true">
                    <svg><use href="#i-bean"/></svg>
                </div>
                <p class="tagline">طعم اصیل قهوه، در هر لحظه</p>
            </div>

            <img class="hero-cup" src="images/hero-cup.webp" alt="فنجان قهوه در کنار دانه‌های قهوه" width="500" height="408">
        </div>

        <svg class="wave" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#1d0c04" d="M0 14C250 70 480 55 720 40S1080 30 1200 4V60H0z"/>
            <path fill="none" stroke="#f3c286" stroke-width="3" vector-effect="non-scaling-stroke" d="M0 14C250 70 480 55 720 40S1080 30 1200 4"/>
        </svg>
    </header>

    <main class="container">

        <?php foreach ($categories as $category): ?>
        <section class="category" id="<?= e($category['id']) ?>" aria-labelledby="<?= e($category['id']) ?>-title">
            <div class="category-head">
                <h2 id="<?= e($category['id']) ?>-title">
                    <?= e($category['title']) ?>
                    <svg aria-hidden="true"><use href="#<?= e($category['icon']) ?>"/></svg>
                </h2>
            </div>

            <div class="card">
                <div class="photo">
                    <img src="<?= e($category['image']) ?>" alt="<?= e($category['alt']) ?>" loading="lazy">
                </div>

                <ul class="list">
                    <?php foreach ($category['items'] as $name => $price): ?>
                    <li class="item">
                        <svg aria-hidden="true"><use href="#i-bean"/></svg>
                        <h3><?= e($name) ?></h3>
                        <span class="price"><?= e($price) ?> تومان</span>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <p class="note"><?= e($category['note']) ?></p>
            </div>
        </section>
        <?php endforeach; ?>

        <aside class="info">
            <svg aria-hidden="true"><use href="#i-bean"/></svg>
            <p>در این منو، قهوه‌ها بر اساس نوع سرو به دو بخش گرم و سرد تقسیم شده‌اند تا انتخاب برای مشتریان ساده‌تر باشد.</p>
            <svg aria-hidden="true"><use href="#i-bean"/></svg>
        </aside>

    </main>

    <footer>
        <img class="footer-image" src="images/footer.webp" alt="" loading="lazy" width="1024" height="90">

        <svg class="wave" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#f0d0a0" d="M0 26C180 -8 340 50 600 52S1000 0 1200 24V60H0z"/>
            <path fill="#1d0c04" d="M0 48C200 20 380 62 600 60S1000 26 1200 46V60H0z"/>
        </svg>

        <p class="footer-text">
            <span>کافه زاگرس کارزین</span>|<span>طعم اصیل قهوه، در هر لحظه</span>
        </p>
    </footer>

    <script>
        /* اسکرول خودکار به قهوه‌های گرم هنگام باز شدن سایت */
        (function () {
            var cancelled = false;
            var events = ['wheel', 'touchstart', 'mousedown', 'keydown'];

            /* اگر کاربر خودش دست به صفحه زد، اسکرول خودکار انجام نمی‌شود */
            events.forEach(function (name) {
                window.addEventListener(name, function () { cancelled = true; }, { once: true, passive: true });
            });

            window.addEventListener('load', function () {
                /* مدت مکث قبل از اسکرول (میلی‌ثانیه) */
                setTimeout(function () {
                    if (cancelled || window.scrollY > 10 || location.hash) return;

                    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    document.getElementById('hot').scrollIntoView({
                        behavior: reduce ? 'auto' : 'smooth',
                        block: 'start'
                    });
                }, 100);
            });
        })();
    </script>

</body>
</html>
