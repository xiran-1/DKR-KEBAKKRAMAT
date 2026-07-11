@extends('layouts.app')

@section('page-title', 'Beranda')

@section('content')
<div class="max-w-7xl mx-auto">


    {{-- GRID 2 KOLOM --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ===== KOLOM KIRI ===== --}}
        <div class="space-y-6">
            {{-- Rapat Terdekat --}}
            <div class="card-pramuka">
                <h3 class="font-bold text-pramuka-700 text-base mb-3">📅 Rapat Terdekat</h3>
                @if(isset($upcomingRapat) && count($upcomingRapat) > 0)
                    @foreach($upcomingRapat as $rapat)
                        <div class="bg-blue-50 rounded-lg px-4 py-3">
                            <div class="font-semibold text-pramuka-700">{{ \Carbon\Carbon::parse($rapat->tanggal)->translatedFormat('d M Y') }}</div>
                            <div class="text-sm text-pramuka-500">{{ $rapat->waktu }} - {{ $rapat->tempat }}</div>
                            <div class="text-xs text-pramuka-400 mt-1">{{ $rapat->agenda }}</div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-400 text-sm">Belum ada jadwal rapat mendatang.</p>
                @endif
            </div>

            {{-- Best Staff Bulan Ini --}}
            <div class="card-pramuka">
                <h3 class="font-bold text-pramuka-700 text-base mb-3">⭐ Best Staff Bulan Ini</h3>
                @if(isset($bestStaffThisMonth) && count($bestStaffThisMonth) > 0)
                    @foreach($bestStaffThisMonth as $bs)
                        <div class="bg-yellow-50 rounded-lg px-4 py-3">
                            <div class="font-semibold text-pramuka-700">{{ $bs->user->name ?? 'Nama' }}</div>
                            <div class="text-xs text-pramuka-500">{{ $bs->keterangan ?? 'Keterangan' }}</div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-400 text-sm">Belum ada best staff bulan ini.</p>
                @endif
            </div>

                        {{-- Program Kerja Terbaru --}}
            <div class="card-pramuka">
                <h3 class="font-bold text-pramuka-700 text-base mb-3">📋 Program Kerja Terbaru</h3>
                @if(isset($latestPrograms) && count($latestPrograms) > 0)
                    @foreach($latestPrograms as $pk)
                        <div class="bg-green-50 rounded-lg px-4 py-3 mb-3 last:mb-0">
                            <div class="font-semibold text-pramuka-700">{{ $pk->nama ?? 'Program' }}</div>
                            <div class="text-xs text-pramuka-500">
                                {{ $pk->tanggal ?? '' }} | PJ: {{ $pk->penanggung_jawab ?? '' }} | {{ $pk->status ?? '' }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-400 text-sm">Belum ada program kerja.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection