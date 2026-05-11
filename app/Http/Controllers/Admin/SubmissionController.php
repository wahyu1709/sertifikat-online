<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Event;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = $request->get('search');
        $event = $request->get('event_id');

        $query = Submission::with(['event', 'language', 'reviewer']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('form_number', 'like', "%{$search}%")
                  ->orWhere('nama_pengusul', 'like', "%{$search}%")
                  ->orWhere('email_pengusul', 'like', "%{$search}%")
                  ->orWhere('nama_kegiatan_lengkap', 'like', "%{$search}%");
            });
        }

        if ($event) {
            $query->where('event_id', $event);
        }

        $submissions = $query->latest()->paginate(20);
        $events = Event::where('is_active', true)->get();
        $languages = Language::where('is_active', true)->get();

        return view('admin.submissions.index', compact('submissions', 'status', 'search', 'events', 'languages'));
    }

    public function show(Submission $submission)
    {
        $submission->load(['event', 'language', 'reviewer', 'logs.user']);

        return view('admin.submissions.show', compact('submission'));
    }

    public function update(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'status' => 'required|in:BARU,PENGECEKAN BERKAS,PERLU REVISI,PROSES,SELESAI',
            'event_id' => 'nullable|exists:events,id',
            'tampil_frontend' => 'boolean',
            'informasi' => 'nullable|string|max:500',
            'acc_pimpinan' => 'boolean',
            'bukti_persetujuan_pimpinan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'data_penerima_dengan_nomor' => 'nullable|mimes:xlsx,xls|max:10240',
        ]);

        $buktiPath = $submission->bukti_persetujuan_pimpinan_path;
        if ($request->hasFile('bukti_persetujuan_pimpinan')) {
            if ($submission->bukti_persetujuan_pimpinan_path) {
                Storage::disk('public')->delete($submission->bukti_persetujuan_pimpinan_path);
            }
            $buktiPath = $request->file('bukti_persetujuan_pimpinan')->store('submissions/' . $submission->file_upload_id, 'public');
        }

        $dataWithPathPath = $submission->data_penerima_dengan_nomor_path;
        if ($request->hasFile('data_penerima_dengan_nomor')) {
            $dataWithPathPath = $request->file('data_penerima_dengan_nomor')->store('submissions/' . $submission->file_upload_id, 'public');
        }

        $submission->update([
            'status' => $validated['status'],
            'event_id' => $validated['event_id'] ?? null,
            'tampil_frontend' => $validated['tampil_frontend'] ?? false,
            'informasi' => $validated['informasi'] ?? null,
            'acc_pimpinan' => $validated['acc_pimpinan'] ?? false,
            'bukti_persetujuan_pimpinan_path' => $buktiPath,
            'data_penerima_dengan_nomor_path' => $dataWithPathPath,
        ]);

        if ($validated['status'] !== $submission->status) {
            $submission->logAction('status_changed', "Status diubah dari {$submission->status} ke {$validated['status']}");
        }

        $submission->update([
            'reviewed_at' => now(),
            'reviewed_by' => Auth::id(),
        ]);

        return back()->with('success', 'Pengajuan berhasil diupdate!');
    }

    public function destroy(Submission $submission)
    {
        // Delete all files
        $files = [
            $submission->desain_depan_path,
            $submission->desain_belakang_path,
            $submission->data_penerima_path,
            $submission->surat_permohonan_path,
            $submission->surat_informasi_kegiatan_path,
            $submission->bukti_persetujuan_pimpinan_path,
            $submission->data_penerima_dengan_nomor_path,
        ];

        foreach ($files as $file) {
            if ($file && Storage::exists($file)) {
                Storage::delete($file);
            }
        }

        $submission->delete();

        return back()->with('success', 'Pengajuan berhasil dihapus!');
    }

    public function sendNotification(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'channel' => 'required|in:whatsapp,email,both',
        ]);

        // For now, just log the notification
        // In production, integrate with WhatsApp API and Email service
        
        $submission->logAction('notification_sent', "Notifikasi dikirim via {$validated['channel']}");

        return back()->with('success', 'Notifikasi berhasil dikirim!');
    }

    public function downloadAllFiles(Submission $submission)
    {
        $files = [
            'Desain Depan' => $submission->desain_depan_path,
            'Desain Belakang' => $submission->desain_belakang_path,
            'Data Penerima' => $submission->data_penerima_path,
            'Surat Permohonan' => $submission->surat_permohonan_path,
            'Surat Informasi' => $submission->surat_informasi_kegiatan_path,
            'Bukti Persetujuan' => $submission->bukti_persetujuan_pimpinan_path,
            'Data dengan Nomor' => $submission->data_penerima_dengan_nomor_path,
        ];

        $zipName = 'submission_' . $submission->form_number . '_' . date('YmdHis') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipName);

        // Create zip file
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            foreach ($files as $name => $file) {
                if ($file && Storage::exists($file)) {
                    $zip->addFile(Storage::path($file), $name . '_' . basename($file));
                }
            }
            $zip->close();

            return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
        }

        return back()->withErrors(['error' => 'Gagal membuat file zip!']);
    }
}
