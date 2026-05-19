@if(session('toast'))

@php
$type = session('toast.type');
$message = session('toast.message');

$colors = [
'success' => 'bg-green-500',
'error' => 'bg-red-500',
'warning' => 'bg-yellow-500',
'info' => 'bg-blue-500'
];

$icons = [
'success' => '✅',
'error' => '❌',
'warning' => '⚠️',
'info' => 'ℹ️'
];
@endphp

<div id="toast"
    class="fixed top-5 right-5 z-50 w-96 overflow-hidden rounded-2xl shadow-2xl backdrop-blur-lg border border-white/20 animate-toast">

    <div class="{{ $colors[$type] }} p-5 flex items-start gap-4">

        <div class="text-3xl">
            {{ $icons[$type] }}
        </div>

        <div class="flex-1">
            <h2 class="font-bold text-lg capitalize">
                {{ $type }}
            </h2>

            <p class="text-sm opacity-90">
                {{ $message }}
            </p>
        </div>

        <button onclick="closeToast()"
            class="text-white text-xl hover:scale-125 transition">
            ✖
        </button>
    </div>

    <!-- Progress Bar -->
    <div class="h-1 bg-white/40">
        <div class="h-full bg-white progress-bar"></div>
    </div>
</div>

<script>
    function closeToast() {
        const toast = document.getElementById('toast');

        toast.style.opacity = '0';
        toast.style.transform = 'translateX(120%)';

        setTimeout(() => {
            toast.remove();
        }, 400);
    }

    setTimeout(() => {
        closeToast();
    }, 4000);
</script>

@endif