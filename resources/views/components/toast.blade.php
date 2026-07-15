@if(session('toasts'))
@php
$colors = ['success'=>'bg-green-500','error'=>'bg-red-500','warning'=>'bg-yellow-500','info'=>'bg-blue-500'];
$icons  = ['success'=>'✅','error'=>'❌','warning'=>'⚠️','info'=>'ℹ️'];
@endphp

<div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-3 w-96">
    @foreach(session('toasts') as $i => $toast)
    @php $type = $toast['type']; $msg = $toast['message']; @endphp
    <div id="toast-{{ $i }}" data-type="{{ $type }}"
        class="toast-item overflow-hidden rounded-2xl shadow-2xl backdrop-blur-lg border border-white/20 animate-toast"
        style="animation-delay: {{ $i * 0.15 }}s">
        <div class="{{ $colors[$type] }} p-4 flex items-start gap-3">
            <div class="text-2xl">{{ $icons[$type] }}</div>
            <div class="flex-1">
                <h2 class="font-bold capitalize">{{ $type }}</h2>
                <p class="text-sm opacity-90">{{ $msg }}</p>
            </div>
            <button onclick="closeToast('toast-{{ $i }}')" class="text-white text-lg hover:scale-125 transition">✖</button>
        </div>
        <div class="h-1 bg-white/30"><div class="h-full bg-white progress-bar"></div></div>
    </div>
    @endforeach
</div>

<script>
function closeToast(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.transition = 'all 0.4s ease';
    el.style.opacity = '0';
    el.style.transform = 'translateX(120%)';
    setTimeout(() => el.remove(), 400);
}

// Audio Engine — Web Audio API (no external files needed)
const AudioEngine = {
    ctx: null,
    init() {
        if (!this.ctx) this.ctx = new (window.AudioContext || window.webkitAudioContext)();
    },
    play(type) {
        this.init();
        const cfg = {
            success: { freq: [523, 659, 784], dur: 0.12, wave: 'sine' },
            error:   { freq: [300, 200],       dur: 0.18, wave: 'sawtooth' },
            warning: { freq: [440, 440, 330],  dur: 0.14, wave: 'triangle' },
            info:    { freq: [440, 550],        dur: 0.12, wave: 'sine' },
        };
        const c = cfg[type] || cfg.info;
        c.freq.forEach((f, i) => {
            const osc  = this.ctx.createOscillator();
            const gain = this.ctx.createGain();
            osc.connect(gain);
            gain.connect(this.ctx.destination);
            osc.type = c.wave;
            osc.frequency.setValueAtTime(f, this.ctx.currentTime + i * c.dur);
            gain.gain.setValueAtTime(0.25, this.ctx.currentTime + i * c.dur);
            gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + i * c.dur + c.dur);
            osc.start(this.ctx.currentTime + i * c.dur);
            osc.stop(this.ctx.currentTime + i * c.dur + c.dur + 0.05);
        });
    }
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.toast-item').forEach((el, i) => {
        const type = el.dataset.type;
        // Play sound on first user interaction context
        setTimeout(() => {
            try { AudioEngine.play(type); } catch(e) {}
        }, i * 150 + 100);

        setTimeout(() => closeToast(el.id), 4500 + i * 300);
    });
});
</script>
@endif
