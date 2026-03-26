<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Toaster Magic</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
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

        .animate-toast {
            animation: toastIn 0.4s ease-out;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- Main Container -->
    <div class="container mx-auto mt-10 p-6 bg-white rounded shadow">
        @yield('content')
    </div>

    <!-- Toast Component -->
    @include('components.toast')

    <!-- Auto Hide Toast -->
    <script>
        setTimeout(() => {
            document.querySelectorAll('.toast').forEach(el => {
                el.style.transition = "all 0.5s ease";
                el.style.opacity = "0";
                el.style.transform = "translateX(100%)";

                setTimeout(() => el.remove(), 500);
            });
        }, 3000);
    </script>

</body>

</html>