@extends('layouts.admin')

@section('page-title', 'Tambah Sertifikat')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.certificates.index') }}" class="text-ui-blue hover:text-blue-800">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.certificates.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-8">
        @csrf
        
        <div class="space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Sertifikat *</label>
                    <input type="text" name="no_sertifikat" required value="{{ old('no_sertifikat') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Acara *</label>
                    <select name="event_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                        <option value="">Pilih Acara</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}">{{ $event->nama_acara_singkat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Peserta *</label>
                <input type="text" name="nama_peserta" required value="{{ old('nama_peserta') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Institusi Peserta</label>
                <input type="text" name="institusi_peserta" value="{{ old('institusi_peserta') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Peran *</label>
                    <select name="participant_role_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Poin SKP</label>
                    <input type="number" name="skp_poin_peserta" value="{{ old('skp_poin_peserta', 0) }}" min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Detail Kepesertaan</label>
                <input type="text" name="detail_kepesertaan" value="{{ old('detail_kepesertaan') }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Sertifikat (PNG/JPG)</label>
                <input type="file" name="sertifikat_file" accept="image/png,image/jpeg"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue">
                <p class="text-xs text-gray-500 mt-1">Optional - Upload jika menggunakan opsi "Upload PDF dari Server"</p>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                <a href="{{ route('admin.certificates.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-6 py-3 bg-ui-blue text-white rounded-lg hover:bg-ui-dark font-semibold">
                    Simpan Sertifikat
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
