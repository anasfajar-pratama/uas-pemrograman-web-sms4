@extends('layouts.app')
@section('title', 'Riwayat Peringkat')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('ujian.enter-code') }}" class="text-gray-500 hover:text-gray-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Riwayat Peringkat</h1>
                <p class="text-sm text-gray-500">Peringkat Anda pada ujian-ujian yang telah diselesaikan.</p>
            </div>
        </div>
    </div>

    @if($history->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border px-6 py-12 text-center text-gray-400">
            Belum ada ujian yang diselesaikan.
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h2 class="font-bold text-gray-800">Total: {{ $history->count() }} ujian</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                            <th class="px-5 py-3 font-semibold">No</th>
                            <th class="px-5 py-3 font-semibold">Ujian</th>
                            <th class="px-5 py-3 font-semibold">Selesai</th>
                            <th class="px-5 py-3 font-semibold">Poin</th>
                            <th class="px-5 py-3 font-semibold">Peringkat</th>
                            <th class="px-5 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($history as $i => $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3 text-gray-500">{{ $i + 1 }}</td>
                            <td class="px-5 py-3">
                                <p class="font-semibold text-gray-800">{{ $item['exam']->name }}</p>
                                <code class="text-xs text-gray-400 font-mono">{{ $item['exam']->code }}</code>
                            </td>
                            <td class="px-5 py-3 text-gray-500">{{ $item['session']->finished_at->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-3">
                                <span class="font-bold text-gray-700">{{ $item['score'] }}</span>
                                <span class="text-xs text-gray-400">/ {{ $item['total_points'] }} poin</span>
                            </td>
                            <td class="px-5 py-3">
                                @if($item['rank'])
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item['rank'] === 1 ? 'bg-yellow-100 text-yellow-700' : ($item['rank'] === 2 ? 'bg-gray-200 text-gray-700' : ($item['rank'] === 3 ? 'bg-amber-100 text-amber-700' : 'bg-blue-50 text-blue-600')) }}">
                                        #{{ $item['rank'] }}
                                    </span>
                                    <span class="text-xs text-gray-400">dari {{ $item['participants'] }}</span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ route('ujian.hasil', $item['exam']->code) }}"
                                   class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg transition font-semibold whitespace-nowrap">
                                    Lihat Peringkat
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
