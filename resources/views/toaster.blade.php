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