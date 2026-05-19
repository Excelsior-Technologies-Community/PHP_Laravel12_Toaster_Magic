# PHP_Laravel12_Toaster_Magic

## Introduction

**PHP_Laravel12_Toaster_Magic** is a modern Laravel 12-based project that demonstrates how to implement elegant and dynamic toast notifications using a clean and reusable architecture.

The project focuses on enhancing user experience by providing real-time feedback through visually appealing notification messages such as success, error, warning, and informational alerts.

It leverages Laravel’s session flash messaging system along with Blade components and Tailwind CSS to create a lightweight yet powerful notification system suitable for real-world applications.

This project is ideal for beginners and intermediate developers who want to understand how to build reusable UI components and improve frontend interaction in Laravel applications.

---

## Project Overview

This project implements a complete toast notification system in Laravel 12 using the MVC architecture.

### Core Concept

- User interacts with UI (buttons)
- Routes trigger controller actions
- Controller sets session-based flash messages
- Application redirects back to the main view
- Blade component reads session data
- Toast notifications are displayed dynamically

### Key Components

- **Controller (ToastController):**
  Handles business logic and sets flash messages.

- **Routes (web.php):**
  Defines endpoints for triggering different toast types.

- **Layout (app.blade.php):**
  Provides global UI structure and includes toast component.

- **Toast Component (toast.blade.php):**
  Reusable UI component for displaying notifications.

- **View (toaster.blade.php):**
  User interface with interactive buttons and modern design.

### Workflow

- User → Click Button → Route → Controller → Session Flash Message → Redirect → View → Toast Display

---

## Step 1: Create Laravel 12 Project

Open terminal and run:

```bash
composer create-project laravel/laravel PHP_Laravel12_Toaster_Magic "12.*"
cd PHP_Laravel12_Toaster_Magic
```

---

## Step 2: Create Controller

```bash
php artisan make:controller ToastController
```

File: `app/Http/Controllers/ToastController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ToastController extends Controller
{
    public function success()
    {
        return redirect('/toaster')->with('success', 'Operation completed successfully!');
    }

    public function error()
    {
        return redirect('/toaster')->with('error', 'Something went wrong!');
    }

    public function warning()
    {
        return redirect('/toaster')->with('warning', 'This is a warning message!');
    }

    public function info()
    {
        return redirect('/toaster')->with('info', 'This is an informational message!');
    }
}
```

---



## Step 3: Create Layout File

File: `resources/views/layouts/app.blade.php`

```html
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
```

---

## Step 4: Create Toast Component

File: `resources/views/components/toast.blade.php`

```html
<div class="fixed top-5 right-5 z-50 flex flex-col gap-4">

    {{-- Success --}}
    @if(session('success'))
    <div class="toast flex items-start gap-3 bg-green-500 text-white px-5 py-4 rounded-xl shadow-xl w-80 animate-toast">
        <div class="text-2xl">✅</div>
        <div class="flex-1">
            <p class="font-semibold">Success</p>
            <p class="text-sm opacity-90">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    {{-- Error --}}
    @if(session('error'))
    <div class="toast flex items-start gap-3 bg-red-500 text-white px-5 py-4 rounded-xl shadow-xl w-80 animate-toast">
        <div class="text-2xl">❌</div>
        <div class="flex-1">
            <p class="font-semibold">Error</p>
            <p class="text-sm opacity-90">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    {{-- Warning --}}
    @if(session('warning'))
    <div class="toast flex items-start gap-3 bg-yellow-400 text-white px-5 py-4 rounded-xl shadow-xl w-80 animate-toast">
        <div class="text-2xl">⚠️</div>
        <div class="flex-1">
            <p class="font-semibold">Warning</p>
            <p class="text-sm opacity-90">{{ session('warning') }}</p>
        </div>
    </div>
    @endif

    {{-- Info --}}
    @if(session('info'))
    <div class="toast flex items-start gap-3 bg-blue-500 text-white px-5 py-4 rounded-xl shadow-xl w-80 animate-toast">
        <div class="text-2xl">ℹ️</div>
        <div class="flex-1">
            <p class="font-semibold">Info</p>
            <p class="text-sm opacity-90">{{ session('info') }}</p>
        </div>
    </div>
    @endif

</div>
```

---

## Step 5: Create Toast View

File: `resources/views/toaster.blade.php`

```html
@extends('layouts.app')

@section('content')

<div class="min-h-[70vh] flex flex-col items-center justify-center">

    <!-- Heading -->
    <h1 class="text-4xl font-extrabold text-gray-800 mb-3 text-center">
        🚀 Laravel Toaster Magic
    </h1>

    <p class="text-gray-500 mb-10 text-center max-w-xl">
        Experience modern toast notifications with clean UI and smooth interaction.
        Click any button below to trigger different types of alerts.
    </p>

    <!-- Card Container -->
    <div class="bg-white/70 backdrop-blur-lg shadow-xl rounded-2xl p-8 border border-gray-200">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            <!-- Success -->
            <a href="/success"
               class="flex flex-col items-center justify-center bg-green-500 hover:bg-green-600 text-white px-6 py-5 rounded-xl shadow-lg transform hover:-translate-y-1 hover:scale-105 transition duration-300">
                
                <span class="text-2xl mb-2">✅</span>
                <span class="font-semibold">Success</span>
            </a>

            <!-- Error -->
            <a href="/error"
               class="flex flex-col items-center justify-center bg-red-500 hover:bg-red-600 text-white px-6 py-5 rounded-xl shadow-lg transform hover:-translate-y-1 hover:scale-105 transition duration-300">
                
                <span class="text-2xl mb-2">❌</span>
                <span class="font-semibold">Error</span>
            </a>

            <!-- Warning -->
            <a href="/warning"
               class="flex flex-col items-center justify-center bg-yellow-400 hover:bg-yellow-500 text-white px-6 py-5 rounded-xl shadow-lg transform hover:-translate-y-1 hover:scale-105 transition duration-300">
                
                <span class="text-2xl mb-2">⚠️</span>
                <span class="font-semibold">Warning</span>
            </a>

            <!-- Info -->
            <a href="/info"
               class="flex flex-col items-center justify-center bg-blue-500 hover:bg-blue-600 text-white px-6 py-5 rounded-xl shadow-lg transform hover:-translate-y-1 hover:scale-105 transition duration-300">
                
                <span class="text-2xl mb-2">ℹ️</span>
                <span class="font-semibold">Info</span>
            </a>

        </div>

    </div>

</div>

@endsection
```

---

## Step 6: Define Routes

File: routes/web.php

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToastController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/toaster', function () {
    return view('toaster');
})->name('toaster');

Route::get('/success', [ToastController::class, 'success']);
Route::get('/error', [ToastController::class, 'error']);
Route::get('/warning', [ToastController::class, 'warning']);
Route::get('/info', [ToastController::class, 'info']);
```

---

## Step 7: Run Project

Run:

```bash
php artisan serve
```

Open in browser:

```bash
http://127.0.0.1:8000/toaster
```

---

## Output

<img src="screenshots/Screenshot 2026-03-26 180938.png" width="1000">

<img src="screenshots/Screenshot 2026-03-26 180956.png" width="1000">

<img src="screenshots/Screenshot 2026-03-26 181010.png" width="1000">

<img src="screenshots/Screenshot 2026-03-26 181028.png" width="1000">

---

## Project Structure

```
PHP_Laravel12_Toaster_Magic/
│
├── app/
│   └── Http/
│       └── Controllers/
│           └── ToastController.php      # Handles toast logic
│
├── bootstrap/
├── config/
├── database/
│
├── public/
│   └── index.php                        # Entry point
│
├── resources/
│   └── views/
│       │
│       ├── layouts/
│       │   └── app.blade.php            # Main layout (UI structure)
│       │
│       ├── components/
│       │   └── toast.blade.php          # Reusable toast component
│       │
│       ├── toaster.blade.php            # Main UI page (buttons + design)
│       │
│       └── welcome.blade.php            # Default Laravel page (optional)
│
├── routes/
│   └── web.php                          # All routes
│
│
├── storage/
├── tests/
│
├── .env
├── artisan
├── composer.json
└── package.json
```

---

Your PHP_Laravel12_Toaster_Magic Project is now ready!
<<<<<<< HEAD
=======

>>>>>>> development
