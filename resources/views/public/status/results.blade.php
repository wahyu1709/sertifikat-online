@extends('layouts.app')

@section('title', 'Hasil Pencarian Status - FIK UI')

@section('content')
<!-- Header -->
<div class="bg-ui-blue text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('public.status.index') }}" class="text-ui-yellow hover:text-yellow-400">&larr; Kembali</a>
        <h1 class="text-4xl font-heading font-bold mt-4">Hasil Pencarian Status</h1>
        <p class="text-gray-200 mt-2">Status pengajuan untuk email: <strong>{{ $submissions->first()->email_pengusul ?? '' }}</strong></p>
    </div>
</div>

<main class="max-w-7xl mx-auto px-4 py-12">
    @if($submissions->count() > 0)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Form</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pengusul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($submissions as $submission)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-mono font-semibold text-ui-blue">{{ $submission->form_number }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $submission->nama_pengusul }}</div>
                                    <div class="text-sm text-gray-500">{{ $submission->email_pengusul }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ Str::limit($submission->nama_kegiatan_lengkap, 50) }}</div>
                                    @if($submission->event)
                                        <div class="text-xs text-gray-500 mt-1">{{ $submission->event->nama_acara_singkat }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $submission->tanggal_kegiatan->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $submission->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($submission->status === 'BARU')
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            BARU
                                        </span>
                                    @elseif($submission->status === 'PENGECEKAN BERKAS')
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            PENGECEKAN BERKAS
                                        </span>
                                    @elseif($submission->status === 'PERLU REVISI')
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                            PERLU REVISI
                                        </span>
                                    @elseif($submission->status === 'PROSES')
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                            PROSES
                                        </span>
                                    @elseif($submission->status === 'SELESAI')
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            SELESAI ✓
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($submissions->hasPages())
            <div class="mt-8">
                {{ $submissions->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ditemukan</h3>
            <p class="text-gray-600 mb-6">Tidak ada pengajuan dengan email tersebut atau pengajuan tidak ditampilkan di frontend.</p>
            <a href="{{ route('public.status.index') }}" class="inline-block px-6 py-3 bg-ui-blue text-white rounded-lg hover:bg-ui-dark font-semibold">
                Lihat Semua Pengajuan
            </a>
        </div>
    @endif
</main>
@endsection
