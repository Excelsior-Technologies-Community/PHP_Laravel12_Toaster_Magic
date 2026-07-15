@extends('layouts.app')

@section('content')

<div class="glass rounded-3xl shadow-2xl w-full p-10">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8 flex-wrap gap-4">
        <div>
            <h1 class="text-4xl font-extrabold">📋 Toast History</h1>
            <p class="text-slate-300 mt-1">All triggered notifications logged in database</p>
        </div>
        <div class="flex gap-3">
            <a href="/toaster"
                class="btn-hover glass px-5 py-3 rounded-xl font-semibold shadow hover:scale-105 transition">
                ← Back
            </a>
            @if($logs->total() > 0)
            <form action="/history/clear" method="POST">
                @csrf
                <button type="submit"
                    class="btn-hover bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-xl font-semibold shadow transition"
                    onclick="return confirm('Clear all history?')">
                    🗑️ Clear All
                </button>
            </form>
            @endif
        </div>
    </div>

    {{-- Counter Summary --}}
    @php
    $badgeColors = ['success'=>'bg-green-500','error'=>'bg-red-500','warning'=>'bg-yellow-500','info'=>'bg-blue-500'];
    $icons = ['success'=>'✅','error'=>'❌','warning'=>'⚠️','info'=>'ℹ️'];
    @endphp

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        @foreach(['success','error','warning','info'] as $type)
        <div class="{{ $badgeColors[$type] }} rounded-2xl p-4 text-white text-center shadow-lg">
            <div class="text-3xl mb-1">{{ $icons[$type] }}</div>
            <div class="text-3xl font-extrabold">{{ $counts[$type] ?? 0 }}</div>
            <div class="text-sm font-medium capitalize opacity-90">{{ $type }}</div>
        </div>
        @endforeach
    </div>

    {{-- Log Table --}}
    @if($logs->count())
    <div class="overflow-x-auto rounded-2xl border border-white/10">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-white/10 text-left">
                    <th class="px-5 py-3 font-semibold">#</th>
                    <th class="px-5 py-3 font-semibold">Type</th>
                    <th class="px-5 py-3 font-semibold">Message</th>
                    <th class="px-5 py-3 font-semibold">Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr class="border-t border-white/5 hover:bg-white/5 transition">
                    <td class="px-5 py-3 text-slate-400">{{ $log->id }}</td>
                    <td class="px-5 py-3">
                        <span class="{{ $badgeColors[$log->type] }} px-3 py-1 rounded-full text-white text-xs font-semibold">
                            {{ $icons[$log->type] }} {{ ucfirst($log->type) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">{{ $log->message }}</td>
                    <td class="px-5 py-3 text-slate-400">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $logs->links() }}
    </div>

    @else
    <div class="text-center py-20 text-slate-400">
        <div class="text-6xl mb-4">📭</div>
        <p class="text-xl font-semibold">No toast history yet</p>
        <p class="text-sm mt-2">Trigger some toasts from the main page</p>
        <a href="/toaster" class="inline-block mt-6 bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold transition">
            Go to Toaster →
        </a>
    </div>
    @endif

</div>

@endsection
