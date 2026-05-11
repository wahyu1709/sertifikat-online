<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Event;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SubmissionController extends Controller
{
    public function create()
    {
        $languages = Language::where('is_active', true)->get();
        $events = Event::where('is_active', true)->get();
        
        return view('public.submission.create', compact('languages', 'events'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_pengusul' => 'required|string|max:255',
                'email_pengusul' => 'required|email|max:255',
                'no_hp_pengusul' => 'required|string|max:20',
                'nama_kegiatan_lengkap' => 'required|string|max:500',
                'lokasi_kegiatan' => 'required|string|max:255',
                'tanggal_kegiatan' => 'required|date',
                'nomor_skp_kegiatan' => 'nullable|string|max:500',
                'poin_skp_kegiatan' => 'nullable|string|max:1000',
                'language_id' => 'required|exists:languages,id',
                'muka_desain' => 'required|in:1 Muka,2 Muka',
                'event_id' => 'nullable|exists:events,id',
                'desain_depan' => 'required|image|mimes:png,jpg,jpeg,psd|max:10240',
                'desain_belakang' => 'nullable|image|mimes:png,jpg,jpeg,psd|max:10240',
                'data_penerima' => 'required|mimes:xlsx,xls|max:10240',
                'surat_permohonan' => 'required|mimes:pdf|max:5120',
                'surat_informasi_kegiatan' => 'required|mimes:pdf|max:5120',
            ], [
                'nama_pengusul.required' => 'Nama pengusul wajib diisi',
                'email_pengusul.required' => 'Email wajib diisi',
                'email_pengusul.email' => 'Format email tidak valid',
                'no_hp_pengusul.required' => 'Nomor HP wajib diisi',
                'nama_kegiatan_lengkap.required' => 'Nama kegiatan wajib diisi',
                'lokasi_kegiatan.required' => 'Lokasi kegiatan wajib diisi',
                'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi',
                'language_id.required' => 'Bahasa sertifikat wajib dipilih',
                'muka_desain.required' => 'Muka desain wajib dipilih',
                'desain_depan.required' => 'Desain depan wajib diunggah',
                'desain_depan.image' => 'Desain harus berupa gambar',
                'desain_depan.mimes' => 'Desain harus format PNG, JPG, JPEG, atau PSD',
                'data_penerima.required' => 'Data penerima wajib diunggah',
                'data_penerima.mimes' => 'Data harus format Excel (XLSX/XLS)',
                'surat_permohonan.required' => 'Surat permohonan wajib diunggah',
                'surat_permohonan.mimes' => 'Surat permohonan harus format PDF',
                'surat_informasi_kegiatan.required' => 'Surat informasi kegiatan wajib diunggah',
                'surat_informasi_kegiatan.mimes' => 'Surat informasi harus format PDF',
            ]);

            Log::info('Submission started', ['email' => $validated['email_pengusul']]);

            DB::beginTransaction();
            
            // Generate unique IDs
            $fileUploadId = Submission::generateFileUploadId();
            $formNumber = Submission::generateFormNumber();

            // Store files
            $desainDepanPath = $request->file('desain_depan')->store('submissions/' . $fileUploadId, 'public');
            $dataPenerimaPath = $request->file('data_penerima')->store('submissions/' . $fileUploadId, 'public');
            $suratPermohonanPath = $request->file('surat_permohonan')->store('submissions/' . $fileUploadId, 'public');
            $suratInformasiPath = $request->file('surat_informasi_kegiatan')->store('submissions/' . $fileUploadId, 'public');
            
            $desainBelakangPath = null;
            if ($request->hasFile('desain_belakang')) {
                $desainBelakangPath = $request->file('desain_belakang')->store('submissions/' . $fileUploadId, 'public');
            }

            // Create submission
            $submission = Submission::create([
                'file_upload_id' => $fileUploadId,
                'form_number' => $formNumber,
                'nama_pengusul' => $validated['nama_pengusul'],
                'email_pengusul' => $validated['email_pengusul'],
                'no_hp_pengusul' => $validated['no_hp_pengusul'],
                'nama_kegiatan_lengkap' => $validated['nama_kegiatan_lengkap'],
                'lokasi_kegiatan' => $validated['lokasi_kegiatan'],
                'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
                'nomor_skp_kegiatan' => $validated['nomor_skp_kegiatan'] ?? null,
                'poin_skp_kegiatan' => $validated['poin_skp_kegiatan'] ?? 0,
                'language_id' => $validated['language_id'],
                'muka_desain' => $validated['muka_desain'],
                'event_id' => $validated['event_id'] ?? null,
                'desain_depan_path' => $desainDepanPath,
                'desain_belakang_path' => $desainBelakangPath,
                'data_penerima_path' => $dataPenerimaPath,
                'surat_permohonan_path' => $suratPermohonanPath,
                'surat_informasi_kegiatan_path' => $suratInformasiPath,
                'created_by_ip' => $request->ip(),
                'created_by_device' => $request->userAgent(),
            ]);

            // Log submission
            $submission->logAction('submitted');

            DB::commit();

            Log::info('Submission completed', ['id' => $submission->id, 'number' => $submission->form_number]);

            return redirect()->route('public.submission.success', $submission)
                ->with('success', 'Pengajuan sertifikat berhasil dikirim! Nomor pengajuan: ' . $submission->form_number);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error', ['errors' => $e->errors()]);
            throw $e;
        } catch (\Exception $e) {
            Log::error('Submission error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            
            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat mengirim pengajuan. Silakan coba lagi.'])
                ->withInput();
        }
    }

    public function success(Submission $submission)
    {
        return view('public.submission.success', compact('submission'));
    }
}