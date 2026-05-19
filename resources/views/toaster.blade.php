@extends('layouts.app')

@section('content')

<div class="flex flex-col items-center justify-center min-h-[80vh]">

    <h1 class="text-5xl font-extrabold mb-4 text-center">
        🚀 Laravel 12 Toaster Magic
    </h1>

    <p class="text-gray-300 text-center max-w-2xl mb-12">
        Modern animated toast notifications using Laravel 12 + Tailwind CSS.
        Trigger beautiful alerts with smooth UI interactions.
    </p>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

        <!-- Success -->
        <a href="/success"
            class="bg-green-500 hover:bg-green-600 px-8 py-6 rounded-2xl shadow-xl transition transform hover:-translate-y-2 hover:scale-105 text-center">

            <div class="text-4xl mb-2">✅</div>
            <div class="font-bold">Success</div>
        </a>

        <!-- Error -->
        <a href="/error"
            class="bg-red-500 hover:bg-red-600 px-8 py-6 rounded-2xl shadow-xl transition transform hover:-translate-y-2 hover:scale-105 text-center">

            <div class="text-4xl mb-2">❌</div>
            <div class="font-bold">Error</div>
        </a>

        <!-- Warning -->
        <a href="/warning"
            class="bg-yellow-500 hover:bg-yellow-600 px-8 py-6 rounded-2xl shadow-xl transition transform hover:-translate-y-2 hover:scale-105 text-center">

            <div class="text-4xl mb-2">⚠️</div>
            <div class="font-bold">Warning</div>
        </a>

        <!-- Info -->
        <a href="/info"
            class="bg-blue-500 hover:bg-blue-600 px-8 py-6 rounded-2xl shadow-xl transition transform hover:-translate-y-2 hover:scale-105 text-center">

            <div class="text-4xl mb-2">ℹ️</div>
            <div class="font-bold">Info</div>
        </a>

    </div>

</div>

@endsection