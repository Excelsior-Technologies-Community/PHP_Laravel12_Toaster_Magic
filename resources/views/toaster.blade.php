@extends('layouts.app')

@section('content')

<div class="main-card glass rounded-3xl shadow-2xl w-full overflow-hidden">

    <div class="grid md:grid-cols-2">

        {{-- LEFT --}}
        <div class="p-10 lg:p-14 flex flex-col justify-center">

            <div class="w-fit px-5 py-2 rounded-full bg-blue-500/20 border border-blue-400/20 text-blue-300 text-sm font-semibold mb-6">
                🚀 Laravel 12 UI
            </div>

            <h1 class="text-5xl lg:text-6xl font-extrabold leading-tight mb-4">
                Modern
                <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Toaster</span>
                <br>Notification System
            </h1>

            <p class="text-slate-300 text-base leading-relaxed mb-8">
                Beautiful animated toast notifications with history log, custom messages, audio alerts, and dark/light mode.
            </p>

            {{-- Toast Buttons with Counter Badges --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">

                @php
                $btns = [
                    ['type'=>'success', 'icon'=>'✅', 'color'=>'bg-green-500 hover:bg-green-600', 'url'=>'/success'],
                    ['type'=>'error',   'icon'=>'❌', 'color'=>'bg-red-500 hover:bg-red-600',     'url'=>'/error'],
                    ['type'=>'warning', 'icon'=>'⚠️', 'color'=>'bg-yellow-500 hover:bg-yellow-600','url'=>'/warning'],
                    ['type'=>'info',    'icon'=>'ℹ️', 'color'=>'bg-blue-500 hover:bg-blue-600',   'url'=>'/info'],
                ];
                @endphp

                @foreach($btns as $btn)
                <a href="{{ $btn['url'] }}"
                    class="btn-hover {{ $btn['color'] }} relative px-6 py-4 rounded-2xl shadow-xl text-center transition duration-300 text-white">
                    {{-- Counter Badge --}}
                    @if(($counts[$btn['type']] ?? 0) > 0)
                    <span class="absolute -top-2 -right-2 bg-white text-gray-900 text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center shadow">
                        {{ $counts[$btn['type']] }}
                    </span>
                    @endif
                    <div class="text-2xl mb-1">{{ $btn['icon'] }}</div>
                    <div class="font-semibold capitalize">{{ $btn['type'] }}</div>
                </a>
                @endforeach

            </div>

            {{-- Show All Button --}}
            <a href="/show-all"
                class="btn-hover w-full text-center bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white font-bold py-4 rounded-2xl shadow-xl transition duration-300 mb-8 block">
                🎉 Show All Toasts
            </a>

            {{-- Custom Toast Form --}}
            <div class="glass rounded-2xl p-6 border border-white/10">
                <h3 class="font-bold text-lg mb-4">✏️ Custom Toast</h3>
                <form action="/custom" method="POST" class="flex flex-col gap-3">
                    @csrf
                    <input type="text" name="message" placeholder="Enter your message..."
                        class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        required maxlength="200">
                    <div class="grid grid-cols-2 gap-3">
                        <select name="type"
                            class="px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="success" class="text-black">✅ Success</option>
                            <option value="error"   class="text-black">❌ Error</option>
                            <option value="warning" class="text-black">⚠️ Warning</option>
                            <option value="info"    class="text-black">ℹ️ Info</option>
                        </select>
                        <button type="submit"
                            class="btn-hover bg-purple-500 hover:bg-purple-600 text-white font-bold py-3 rounded-xl shadow-lg transition duration-300">
                            🚀 Send
                        </button>
                    </div>
                </form>
            </div>

        </div>

        {{-- RIGHT --}}
        <div class="hidden md:flex items-center justify-center bg-gradient-to-br from-blue-500/10 to-purple-500/10 p-10">
            <div class="glass rounded-3xl p-8 w-full max-w-md shadow-2xl">

                <div class="flex items-center gap-4 mb-8">
                    <div class="w-16 h-16 rounded-2xl bg-green-500 flex items-center justify-center text-3xl shadow-lg">✅</div>
                    <div>
                        <h2 class="text-3xl font-bold">Toast Stats</h2>
                        <p class="text-slate-300">Total triggers per type</p>
                    </div>
                </div>

                @php
                $statBars = [
                    ['type'=>'success','color'=>'bg-green-400'],
                    ['type'=>'error',  'color'=>'bg-red-400'],
                    ['type'=>'warning','color'=>'bg-yellow-400'],
                    ['type'=>'info',   'color'=>'bg-blue-400'],
                ];
                $maxCount = max(array_values($counts->toArray() + ['_'=>1]));
                @endphp

                <div class="space-y-4">
                    @foreach($statBars as $bar)
                    @php $cnt = $counts[$bar['type']] ?? 0; $pct = $maxCount > 0 ? round(($cnt/$maxCount)*100) : 0; @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="capitalize font-medium">{{ $bar['type'] }}</span>
                            <span class="text-slate-300">{{ $cnt }}</span>
                        </div>
                        <div class="h-3 rounded-full bg-slate-700 overflow-hidden">
                            <div class="h-full {{ $bar['color'] }} rounded-full transition-all duration-700" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-8 p-5 rounded-2xl bg-slate-900/50 border border-slate-700">
                    <p class="text-slate-300 leading-relaxed text-sm">
                        🔊 Audio alerts, 📋 history log, ✏️ custom messages, 🌙 dark/light mode — all in one system.
                    </p>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection
