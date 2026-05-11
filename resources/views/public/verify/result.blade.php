@extends('layouts.app')

@section('title', $valid ? 'Sertifikat Valid' : 'Verifikasi Gagal')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
            @if($valid)
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <h2 class="text-3xl font-heading font-bold text-green-600 mb-4">SERTIFIKAT VALID</h2>
                <p class="text-gray-600 mb-8 text-lg">{{ $message }}</p>

                @if(isset($certificate))
                <div class="bg-gray-50 rounded-xl p-6 text-left mb-8">
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Nomor Sertifikat</p>
                            <p class="font-mono font-bold text-ui-blue text-lg">{{ $certificate->no_sertifikat }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Nama Peserta</p>
                            <p class="font-semibold text-lg">{{ $certificate->nama_peserta }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Acara</p>
                            <p class="font-medium">{{ $certificate->event->nama_acara_singkat ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('public.search.show', $certificate) }}" 
                   class="inline-block bg-ui-blue text-white px-8 py-3 rounded-xl font-semibold hover:bg-ui-dark transition">
                    Lihat Detail Sertifikat
                </a>
                @endif

            @else
                <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                <h2 class="text-3xl font-heading font-bold text-red-600 mb-4">SERTIFIKAT TIDAK VALID</h2>
                <p class="text-gray-600 mb-8 text-lg">{{ $message }}</p>
            @endif

            <div class="mt-8">
                <a href="{{ route('public.verify.index') }}" 
                   class="text-ui-blue hover:text-blue-800 font-medium">
                    Verifikasi Sertifikat Lain
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
