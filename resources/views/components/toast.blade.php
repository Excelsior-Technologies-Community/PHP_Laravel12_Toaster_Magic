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