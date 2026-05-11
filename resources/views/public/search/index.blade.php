@extends('layouts.app')

@section('title', 'Cari Sertifikat - FIK UI')

@section('content')
<div class="bg-ui-blue text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="text-ui-yellow hover:text-yellow-400">&larr; Kembali</a>
        <h1 class="text-4xl font-heading font-bold mt-4">Cari Sertifikat</h1>
        <p class="text-gray-200 mt-2">Temukan sertifikat berdasarkan nomor atau nama</p>
    </div>
</div>

<main class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
        <form action="{{ route('public.search.search') }}" method="GET" class="flex gap-4">
            <input type="text" name="query" 
                   placeholder="Masukkan nomor sertifikat atau nama peserta..."
                   value="{{ request('query') }}" required
                   class="flex-1 px-6 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-ui-blue focus:border-transparent text-lg">
            <button type="submit" 
                    class="px-8 py-4 bg-ui-blue text-white rounded-xl font-semibold hover:bg-ui-dark transition">
                Cari
            </button>
        </form>
    </div>

    @if(request('query'))
        @if($certificates->count() > 0)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b">
                    <p class="text-sm text-gray-600">Ditemukan {{ $certificates->total() }} sertifikat</p>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($certificates as $cert)
                    <div class="p-6 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $cert->nama_peserta }}</h3>
                                <p class="text-gray-600 mt-1">{{ $cert->institusi_peserta ?? '-' }}</p>
                                <p class="text-sm text-gray-500 mt-2">
                                    <span class="font-mono text-ui-blue">{{ $cert->no_sertifikat }}</span> • 
                                    {{ $cert->event->nama_acara_singkat ?? '-' }} • 
                                    {{ $cert->created_at->format('d M Y') }}
                                </p>
                            </div>
                            <a href="{{ route('public.search.show', $cert) }}" 
                               class="px-6 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark font-medium">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($certificates->hasPages())
                    <div class="px-6 py-4 bg-gray-50 border-t">
                        {{ $certificates->links() }}
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ditemukan</h3>
                <p class="text-gray-600">Tidak ada sertifikat yang sesuai dengan pencarian Anda.</p>
            </div>
        @endif
    @else
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <p class="text-gray-600">Masukkan nomor sertifikat atau nama peserta untuk mencari.</p>
        </div>
    @endif
</main>
@endsection
