<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HSK Learning')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js']) <!-- if using Vite -->
    <style>
        .hero {
    background: linear-gradient(135deg, #f43f5e, #e11d48);
    color: white;
    text-align: center;
    padding: 100px 20px;
    border-radius: 0 0 40px 40px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    transition: background 0.4s ease, color 0.4s ease;
}

.hero h2 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 15px;
}

.hero p {
    font-size: 18px;
    margin-bottom: 30px;
    color: #fef9c3;
}

.hero .btn {
    background: #facc15;
    color: #1f2937;
    padding: 14px 32px;
    border-radius: 8px;
    font-size: 18px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

.hero .btn:hover {
    background: #fef08a;
    transform: translateY(-2px);
}

/* ===== FEATURES SECTION ===== */
.features {
    text-align: center;
    padding: 80px 20px;
    max-width: 900px;
    margin: 0 auto;
    transition: background 0.4s ease, color 0.4s ease;
}

.features h3 {
    font-size: 30px;
    font-weight: 700;
    color: #e11d48;
    margin-bottom: 25px;
    transition: color 0.4s ease;
}

.feature-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 40px;
}

.feature-item {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 30px 25px;
    width: 260px;
    transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.4s ease, color 0.4s ease;
}

.feature-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.feature-item span {
    font-size: 40px;
    display: block;
    margin-bottom: 10px;
}

.feature-item h4 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 8px;
}

.feature-item p {
    color: #555;
    font-size: 15px;
}

/* ===== DARK MODE ===== */
body.dark .hero {
    background: linear-gradient(135deg, #7f1d1d, #9f1239);
    color: #f1f5f9;
    box-shadow: 0 6px 20px rgba(255,255,255,0.08);
}

body.dark .hero p {
    color: #fde68a;
}

body.dark .hero .btn {
    background: #facc15;
    color: #1e293b;
    box-shadow: 0 3px 8px rgba(255,255,255,0.2);
}

body.dark .hero .btn:hover {
    background: #fde68a;
}

body.dark .features {
    background: #0f172a;
    color: #f1f5f9;
}

body.dark .features h3 {
    color: #facc15;
}

body.dark .feature-item {
    background: #1e293b;
    box-shadow: 0 4px 12px rgba(255,255,255,0.08);
    color: #e2e8f0;
}

body.dark .feature-item p {
    color: #cbd5e1;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .hero h2 { font-size: 36px; }
    .features h3 { font-size: 26px; }
    .feature-item { width: 80%; }
    nav { padding: 15px 20px; }
}

        :root {
            --bg-light: #f8fafc;
            --bg-card-light: #ffffff;
            --text-dark: #0f172a;
            --text-muted-light: #475569;

            --bg-dark: #0f172a;
            --bg-card-dark: #1e293b;
            --text-light: #e2e8f0;
            --text-muted-dark: #94a3b8;

            --accent: #f43f5e;
            --accent-hover: #fb7185;
            --shadow-light: rgba(0, 0, 0, 0.08);
            --shadow-dark: rgba(0, 0, 0, 0.4);
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            transition: background 0.4s ease, color 0.4s ease;
        }

        body.light {
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        body.dark {
            background-color: var(--bg-dark);
            color: var(--text-light);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 60px;
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(12px);
            transition: all 0.4s ease;
        }

        body.light nav {
            background: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 2px 12px var(--shadow-light);
        }

        body.dark nav {
            background: rgba(30, 41, 59, 0.95);
            border-bottom: 1px solid #334155;
            box-shadow: 0 2px 12px var(--shadow-dark);
        }

        .logo {
            font-weight: 700;
            font-size: 22px;
            color: var(--accent);
            letter-spacing: 0.5px;
        }

        nav ul {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 28px;
            margin: 0;
            padding: 0;
        }

        nav ul li a {
            text-decoration: none;
            font-weight: 500;
            position: relative;
            transition: color 0.3s ease;
        }

        body.light nav ul li a {
            color: var(--text-dark);
        }

        body.dark nav ul li a {
            color: var(--text-light);
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            left: 0;
            bottom: -5px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        nav ul li a:hover {
            color: var(--accent-hover);
        }

        /* ===== DARK MODE TOGGLE ===== */
        .toggle-switch {
            position: relative;
            width: 50px;
            height: 26px;
            background-color: #94a3b8;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .toggle-switch::before {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }

        .toggle-switch.active {
            background-color: var(--accent);
        }

        .toggle-switch.active::before {
            transform: translateX(24px);
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 30px 0;
            font-size: 14px;
            transition: background 0.4s ease, color 0.4s ease;
            margin-top: 60px;
        }

        body.light footer {
            background: var(--bg-card-light);
            color: var(--text-muted-light);
            border-top: 1px solid #e2e8f0;
        }

        body.dark footer {
            background: var(--bg-card-dark);
            color: var(--text-muted-dark);
            border-top: 1px solid #334155;
        }

        /* ===== MOBILE MENU ===== */
        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: currentColor;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        @media (max-width: 768px) {
            nav {
                padding: 15px 25px;
            }

            .menu-toggle {
                display: flex;
            }

            nav ul {
                position: absolute;
                top: 65px;
                right: 25px;
                background: var(--bg-card-light);
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 10px 20px rgba(0,0,0,0.1);
                display: none;
            }

            body.dark nav ul {
                background: var(--bg-card-dark);
                box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            }

            nav ul.active {
                display: flex;
                animation: fadeIn 0.3s ease forwards;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        }
    </style>
</head>

<body class="light">
    <nav>
        <div class="logo">HSK Learning</div>
        <div class="menu-toggle" id="menuToggle">
            <span></span><span></span><span></span>
        </div>
        <ul id="navLinks">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('vocab.index') }}">Flashcards</a></li>
            <li><a href="{{ route('lessons') }}">Lessons</a></li>
            <li><a href="{{ route('books') }}">Books</a></li>
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><div class="toggle-switch" id="themeToggle" title="Toggle Dark Mode"></div></li>
        </ul>
    </nav>

    <main>
        @yield('content')
    </main>

<footer>
        &copy; {{ date('Y') }} HSK Learning — Empower Your Chinese Journey 🌙
</footer>

<script>

        const toggle = document.getElementById('themeToggle');
        const body = document.body;
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        // Load saved theme
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.replace('light', 'dark');
            toggle.classList.add('active');
        }

        // Theme switch
        toggle.addEventListener('click', () => {
            const isDark = body.classList.toggle('dark');
            body.classList.toggle('light', !isDark);
            toggle.classList.toggle('active', isDark);
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            themeState.value = isDark ? 'on' : 'off';
            cardFront.style.background = isDark ? '#000000ff' : 'white';
            cardBack.style.background = isDark ? '#000000ff' : '#fff8e1';
        });

        
</script>
</body>
</html>