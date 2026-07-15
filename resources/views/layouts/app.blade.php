<!DOCTYPE html>
<html lang="en" id="html-root">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Toaster Magic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; }

        body.dark-mode {
            background:
                radial-gradient(circle at top left, rgba(59,130,246,0.25), transparent 30%),
                radial-gradient(circle at bottom right, rgba(168,85,247,0.25), transparent 30%),
                #020617;
            color: white;
        }

        body.light-mode {
            background:
                radial-gradient(circle at top left, rgba(59,130,246,0.10), transparent 30%),
                radial-gradient(circle at bottom right, rgba(168,85,247,0.10), transparent 30%),
                #f1f5f9;
            color: #0f172a;
        }

        body.light-mode .glass {
            background: rgba(255,255,255,0.75) !important;
            border: 1px solid rgba(0,0,0,0.08) !important;
            color: #0f172a;
        }

        body.light-mode .text-slate-300 { color: #475569 !important; }
        body.light-mode .text-white     { color: #0f172a !important; }
        body.light-mode .bg-slate-900\/50 { background: rgba(241,245,249,0.8) !important; }
        body.light-mode .border-slate-700 { border-color: #cbd5e1 !important; }
        body.light-mode .bg-slate-700     { background: #cbd5e1 !important; }

        @keyframes floatCard { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        @keyframes toastIn   { from{transform:translateX(120%);opacity:0} to{transform:translateX(0);opacity:1} }
        @keyframes progress  { from{width:100%} to{width:0%} }

        .main-card    { animation: floatCard 5s ease-in-out infinite; }
        .glass        { background:rgba(255,255,255,0.07); backdrop-filter:blur(18px); border:1px solid rgba(255,255,255,0.08); }
        .animate-toast{ animation: toastIn 0.4s ease; }
        .progress-bar { animation: progress 4s linear forwards; }
        .btn-hover:hover { transform: translateY(-5px) scale(1.05); }
    </style>
</head>

<body class="dark-mode min-h-screen flex items-center justify-center px-6 py-10 overflow-x-hidden">

    <!-- Dark/Light Toggle -->
    <button id="theme-toggle" onclick="toggleTheme()"
        class="fixed top-5 left-5 z-50 glass px-4 py-2 rounded-full text-sm font-semibold shadow-lg hover:scale-105 transition">
        🌙 Dark
    </button>

    <!-- History Link -->
    <a href="/history"
        class="fixed top-5 left-36 z-50 glass px-4 py-2 rounded-full text-sm font-semibold shadow-lg hover:scale-105 transition">
        📋 History
    </a>

    <!-- Blur BG -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-7xl">
        @yield('content')
    </div>

    @include('components.toast')

    <script>
        function toggleTheme() {
            const body = document.body;
            const btn  = document.getElementById('theme-toggle');
            if (body.classList.contains('dark-mode')) {
                body.classList.replace('dark-mode', 'light-mode');
                btn.textContent = '☀️ Light';
                localStorage.setItem('theme', 'light');
            } else {
                body.classList.replace('light-mode', 'dark-mode');
                btn.textContent = '🌙 Dark';
                localStorage.setItem('theme', 'dark');
            }
        }

        // Restore saved theme
        if (localStorage.getItem('theme') === 'light') {
            document.body.classList.replace('dark-mode', 'light-mode');
            document.getElementById('theme-toggle').textContent = '☀️ Light';
        }
    </script>

</body>
</html>
