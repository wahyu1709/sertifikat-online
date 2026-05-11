@extends('layouts.app')

@section('title', 'Cek Validitas - FIK UI')

@section('content')
<div class="bg-ui-blue text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="text-ui-yellow hover:text-yellow-400">&larr; Kembali</a>
        <h1 class="text-4xl font-heading font-bold mt-4">Cek Validitas Sertifikat</h1>
        <p class="text-gray-200 mt-2">Verifikasi keaslian sertifikat FIK UI</p>
    </div>
</div>

<main class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <p class="text-gray-600 mb-6">
            Masukkan nomor sertifikat untuk memverifikasi keaslian sertifikat yang diterbitkan oleh FIK UI.
        </p>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('public.verify.verify') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="certificate_number" class="block text-sm font-medium text-gray-700 mb-2">
                    Nomor Sertifikat
                </label>
                <input type="text" name="certificate_number" id="certificate_number" 
                       placeholder="SERT-XX/UN2.F12/D/XX/XXXX" required
                       class="w-full px-6 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-ui-blue focus:border-transparent font-mono text-lg">
            </div>

            <button type="submit" 
                    class="w-full bg-ui-blue text-white px-8 py-4 rounded-xl font-semibold hover:bg-ui-dark transition text-lg">
                Verifikasi
            </button>
        </form>

        <div class="mt-8 pt-8 border-t text-center">
            <p class="text-sm text-gray-500">
                Atau scan QR Code yang tertera pada sertifikat
            </p>
        </div>
    </div>
</main>
@endsection
