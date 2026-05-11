@extends('layouts.app')

@section('title', 'Detail Sertifikat - FIK UI')

@section('content')
<div class="bg-ui-blue text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('public.search.index') }}" class="text-ui-yellow hover:text-yellow-400">&larr; Kembali</a>
        <h1 class="text-4xl font-heading font-bold mt-4">Detail Sertifikat</h1>
        <p class="text-gray-200 mt-2">Informasi lengkap sertifikat</p>
    </div>
</div>

<main class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Header with Status -->
        <div class="bg-gradient-to-r from-ui-blue to-ui-dark text-white p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold">{{ $certificate->nama_peserta }}</h2>
                    <p class="text-gray-200 mt-1">{{ $certificate->participantRole->name ?? 'Peserta' }}</p>
                </div>
                <span class="px-4 py-2 bg-green-500 text-white font-semibold rounded-full text-sm">
                    ✓ Terverifikasi
                </span>
            </div>
        </div>

        <div class="p-8">
            <!-- Certificate Number -->
            <div class="mb-8 pb-8 border-b">
                <label class="block text-sm font-medium text-gray-500 mb-1">Nomor Sertifikat</label>
                <p class="text-2xl font-bold text-ui-blue">{{ $certificate->no_sertifikat }}</p>
            </div>

            <!-- Event Information -->
            <div class="mb-8 pb-8 border-b">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kegiatan</h3>
                @if($certificate->event)
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Nama Kegiatan</label>
                            <p class="text-gray-900 font-medium">{{ $certificate->event->nama_acara_lengkap }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Nama Singkat</label>
                            <p class="text-gray-900">{{ $certificate->event->nama_acara_singkat }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Tanggal</label>
                            <p class="text-gray-900">{{ \Carbon\Carbon::parse($certificate->event->tanggal_acara)->format('d F Y') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Lokasi</label>
                            <p class="text-gray-900">{{ $certificate->event->lokasi_acara }}</p>
                        </div>
                        @if($certificate->event->skp_acara)
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-1">SKP</label>
                                <p class="text-gray-900">{{ $certificate->event->skp_acara }}</p>
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-gray-500 italic">Informasi kegiatan tidak tersedia</p>
                @endif
            </div>

            <!-- Participant Information -->
            <div class="mb-8 pb-8 border-b">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Peserta</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Nama Lengkap</label>
                        <p class="text-gray-900 font-medium">{{ $certificate->nama_peserta }}</p>
                    </div>
                    @if($certificate->institusi_peserta)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Institusi</label>
                            <p class="text-gray-900">{{ $certificate->institusi_peserta }}</p>
                        </div>
                    @endif
                    @if($certificate->detail_kepesertaan)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-500 mb-1">Detail Kepesertaan</label>
                            <p class="text-gray-900">{{ $certificate->detail_kepesertaan }}</p>
                        </div>
                    @endif
                    @if($certificate->skp_poin_peserta && $certificate->skp_poin_peserta > 0)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Poin SKP</label>
                            <p class="text-ui-yellow font-bold text-lg">{{ $certificate->skp_poin_peserta }} SKP</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Certificate Image -->
            @if($certificate->sertifikat_file_path)
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Sertifikat</h3>
                    <div class="border rounded-lg overflow-hidden">
                        <img src="{{ asset('storage/' . $certificate->sertifikat_file_path) }}" 
                             alt="Sertifikat {{ $certificate->nama_peserta }}" 
                             class="w-full h-auto">
                    </div>
                    <a href="{{ asset('storage/' . $certificate->sertifikat_file_path) }}" 
                       download
                       class="mt-4 inline-block px-6 py-3 bg-ui-blue text-white rounded-lg hover:bg-ui-dark transition">
                        📥 Download Sertifikat
                    </a>
                </div>
            @endif

            <!-- Verification Info -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">✓ Sertifikat Terverifikasi</h3>
                <p class="text-sm text-gray-600">
                    Sertifikat ini telah diterbitkan dan diverifikasi oleh <strong>Fakultas Ilmu Keperawatan Universitas Indonesia</strong>.
                </p>
                <p class="text-xs text-gray-500 mt-4">
                    Diterbitkan pada: {{ $certificate->created_at->format('d F Y, H:i') }} WIB
                </p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-8 flex items-center justify-center space-x-4">
        <a href="{{ route('public.search.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
            ← Cari Lagi
        </a>
        <a href="{{ asset('storage/' . $certificate->sertifikat_file_path) }}" 
           download
           class="px-6 py-3 bg-ui-blue text-white rounded-lg hover:bg-ui-dark">
            📥 Download
        </a>
    </div>
</main>
@endsection
