<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Toaster Magic</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.25), transparent 30%),
                radial-gradient(circle at bottom right, rgba(168, 85, 247, 0.25), transparent 30%),
                #020617;
            overflow-x: hidden;
        }

        @keyframes floatCard {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes toastIn {
            from {
                transform: translateX(120%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes progress {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }

        .main-card {
            animation: floatCard 5s ease-in-out infinite;
        }

        .glass {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .animate-toast {
            animation: toastIn 0.4s ease;
        }

        .progress-bar {
            animation: progress 4s linear forwards;
        }

        .btn-hover:hover {
            transform: translateY(-5px) scale(1.05);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-6 py-10 text-white">

    <!-- Blur Background -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl"></div>

    <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl"></div>

    <!-- Main Card -->
    <div
        class="main-card glass relative z-10 overflow-hidden rounded-3xl shadow-2xl w-full max-w-7xl grid md:grid-cols-2">

        <!-- Left Content -->
        <div class="p-10 lg:p-16 flex flex-col justify-center">

            <!-- Badge -->
            <div
                class="w-fit px-5 py-2 rounded-full bg-blue-500/20 border border-blue-400/20 text-blue-300 text-sm font-semibold mb-6">
                🚀 Laravel 12 UI
            </div>

            <!-- Heading -->
            <h1 class="text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                Modern
                <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                    Toaster
                </span>
                <br>
                Notification System
            </h1>

            <!-- Description -->
            <p class="text-slate-300 text-lg leading-relaxed max-w-2xl mb-10">
                Create beautiful animated toast notifications using Laravel 12
                and Tailwind CSS with modern glassmorphism UI effects and
                smooth interactions.
            </p>

            <!-- Buttons -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                <!-- Success -->
                <a href="/success"
                    class="btn-hover bg-green-500 hover:bg-green-600 px-6 py-4 rounded-2xl shadow-xl text-center transition duration-300">

                    <div class="text-2xl mb-1">✅</div>
                    <div class="font-semibold">Success</div>

                </a>

                <!-- Error -->
                <a href="/error"
                    class="btn-hover bg-red-500 hover:bg-red-600 px-6 py-4 rounded-2xl shadow-xl text-center transition duration-300">

                    <div class="text-2xl mb-1">❌</div>
                    <div class="font-semibold">Error</div>

                </a>

                <!-- Warning -->
                <a href="/warning"
                    class="btn-hover bg-yellow-500 hover:bg-yellow-600 px-6 py-4 rounded-2xl shadow-xl text-center transition duration-300">

                    <div class="text-2xl mb-1">⚠️</div>
                    <div class="font-semibold">Warning</div>

                </a>

                <!-- Info -->
                <a href="/info"
                    class="btn-hover bg-blue-500 hover:bg-blue-600 px-6 py-4 rounded-2xl shadow-xl text-center transition duration-300">

                    <div class="text-2xl mb-1">ℹ️</div>
                    <div class="font-semibold">Info</div>

                </a>

            </div>

        </div>

        <!-- Right Side Card -->
        <div
            class="hidden md:flex items-center justify-center bg-gradient-to-br from-blue-500/10 to-purple-500/10 p-10">

            <div class="glass rounded-3xl p-8 w-full max-w-md shadow-2xl">

                <!-- Header -->
                <div class="flex items-center gap-4 mb-8">

                    <div class="w-16 h-16 rounded-2xl bg-green-500 flex items-center justify-center text-3xl shadow-lg">

                        ✅

                    </div>

                    <div>

                        <h2 class="text-3xl font-bold">
                            Success Toast
                        </h2>

                        <p class="text-slate-300">
                            Modern animated alert
                        </p>

                    </div>

                </div>

                <!-- Progress -->
                <div class="space-y-4">

                    <div class="h-3 rounded-full bg-slate-700 overflow-hidden">
                        <div class="h-full w-3/4 bg-green-400 rounded-full"></div>
                    </div>

                    <div class="h-3 rounded-full bg-slate-700 overflow-hidden">
                        <div class="h-full w-1/2 bg-blue-400 rounded-full"></div>
                    </div>

                    <div class="h-3 rounded-full bg-slate-700 overflow-hidden">
                        <div class="h-full w-1/4 bg-purple-400 rounded-full"></div>
                    </div>

                </div>

                <!-- Description Box -->
                <div class="mt-8 p-5 rounded-2xl bg-slate-900/50 border border-slate-700">

                    <p class="text-slate-300 leading-relaxed">
                        ✨ Interactive toaster notification with smooth
                        animation, responsive layout, and animated progress
                        indicators.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- Toast Include -->
    @include('components.toast')

</body>

</html>