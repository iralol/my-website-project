<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'HSK Vocabulary Flashcards')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* === BASE STYLES === */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            color: #333;
            line-height: 1.6;
            transition: background-color 0.4s, color 0.4s;
        }

        header {
            background: #f9fafb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 10%;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: background 0.4s, box-shadow 0.4s;
        }

        header h1 {
            color: #e11d48;
            font-size: 24px;
            font-weight: 700;
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        nav a:hover { color: #e11d48; }

        .theme-switch {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .theme-label { font-weight: 600; font-size: 15px; }

        .theme-input { display: none; }

        .theme-slider {
            position: relative;
            width: 50px;
            height: 25px;
            background: linear-gradient(145deg, #60a5fa, #3b82f6);
            border-radius: 25px;
            cursor: pointer;
        }

        .theme-slider::before {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            left: 3px; top: 2.5px;
            background-color: #fff;
            border-radius: 50%;
            transition: all 0.4s ease;
        }

        .theme-input:checked + .theme-slider {
            background: linear-gradient(145deg, #1e293b, #334155);
        }

        .theme-input:checked + .theme-slider::before {
            transform: translateX(25px);
            background-color: #facc15;
        }

        .auth-btn {
            background: #e11d48;
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .auth-btn:hover { background: #be123c; }

        footer {
            text-align: center;
            padding: 30px;
            background: #f3f4f6;
            color: #666;
            margin-top: 40px;
            transition: background 0.4s, color 0.4s;
        }

        /* === DARK MODE === */
        body.dark-mode { background-color: #111827; color: #f3f4f6; }
        body.dark-mode header { background: #1e293b; box-shadow: 0 2px 8px rgba(255,255,255,0.05); }
        body.dark-mode header h1 { color: #f472b6; }
        body.dark-mode nav a { color: #f3f4f6; }
        body.dark-mode nav a:hover { color: #f472b6; }
        body.dark-mode footer { background: #1e293b; color: #9ca3af; }
    </style>
</head>

<body>
<header>
    <h1>HSK Flashcards</h1>

    <nav>
        <a href="/">Home</a>
        <a href="/vocab">Flashcards</a>
        <a href="#">Lessons</a>
        <a href="#">Books</a>
        <a href="#">About</a>
    </nav>

    <div style="display:flex; align-items:center; gap:20px;">
        <!-- Dark mode toggle -->
        <div class="theme-switch">
        <span class="theme-label">☀️</span>
        <input type="checkbox" id="themeToggle" class="theme-input">
        <label for="themeToggle" class="theme-slider"></label>
        <span class="theme-label">🌙</span>
        </div>

        <!-- Auth buttons -->
        @guest
        <a href="{{ route('login') }}" class="auth-btn">Sign In</a>
        <button class="auth-btn" onclick="toggleModal()">Sign Up</button>
        @endguest
        @auth
        <a href="{{ route('dashboard') }}" class="auth-btn">{{ Auth::user()->name }}</a>
        @endauth
    </div>
</header>

<main>
    @yield('content')
</main>

<footer>
    © 2025 HSK Vocabulary Flashcards. All rights reserved.
</footer>

<!-- Include Sign In / Sign Up Modal -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
    // DARK MODE TOGGLE
    const toggle = document.getElementById('themeToggle');
    const body = document.body;

    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        toggle.checked = true;
    }

    toggle.addEventListener('change', () => {
        const isDark = toggle.checked;
        body.classList.toggle('dark-mode', isDark);
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });

</script>
</body>
</html>
