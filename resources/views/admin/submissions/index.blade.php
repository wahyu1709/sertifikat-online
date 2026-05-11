@extends('layouts.admin')

@section('page-title', 'List Pengajuan')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <form action="{{ route('admin.submissions.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="search" placeholder="Cari pengajuan..." 
                   value="{{ $search }}"
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-ui-blue focus:border-transparent">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="BARU">BARU</option>
                <option value="PENGECEKAN BERKAS">PENGECEKAN BERKAS</option>
                <option value="PERLU REVISI">PERLU REVISI</option>
                <option value="PROSES">PROSES</option>
                <option value="SELESAI">SELESAI</option>
            </select>
            <button type="submit" class="px-6 py-2 bg-ui-blue text-white rounded-lg hover:bg-ui-dark">Filter</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Form No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengusul</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kegiatan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($submissions as $submission)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-ui-blue">{{ $submission->form_number }}</td>
                <td class="px-6 py-4">
                    <div class="text-sm font-medium text-gray-900">{{ $submission->nama_pengusul }}</div>
                    <div class="text-sm text-gray-500">{{ $submission->email_pengusul }}</div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($submission->nama_kegiatan_lengkap, 40) }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $submission->tanggal_kegiatan->format('d M Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($submission->status === 'BARU')
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">BARU</span>
                    @elseif($submission->status === 'PENGECEKAN BERKAS')
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">REVIEW</span>
                    @elseif($submission->status === 'PERLU REVISI')
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800">REVISI</span>
                    @elseif($submission->status === 'PROSES')
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">PROSES</span>
                    @else
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">SELESAI</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <a href="{{ route('admin.submissions.show', $submission) }}" class="text-ui-blue hover:text-blue-800 font-medium">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-500">Belum ada pengajuan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($submissions->hasPages())
    <div class="mt-6">{{ $submissions->links() }}</div>
@endif
@endsection
