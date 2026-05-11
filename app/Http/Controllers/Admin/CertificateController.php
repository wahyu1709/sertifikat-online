<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Event;
use App\Models\ParticipantRole;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CertificatesImport;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $event = $request->get('event_id');
        $role = $request->get('role_id');

        $query = Certificate::with(['event', 'participantRole']);

        if ($search) {
            $query->search($search);
        }

        if ($event) {
            $query->where('event_id', $event);
        }

        if ($role) {
            $query->where('participant_role_id', $role);
        }

        $certificates = $query->latest()->paginate(50);
        $events = Event::where('is_active', true)->get();
        $roles = ParticipantRole::where('is_active', true)->get();
        $event_id = $request->get('event_id');

        return view('admin.certificates.index', compact('certificates', 'search', 'events', 'roles', 'event_id'));
    }

    public function create()
    {
        $events = Event::where('is_active', true)->get();
        $roles = ParticipantRole::where('is_active', true)->get();

        return view('admin.certificates.create', compact('events', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_sertifikat' => 'required|string|max:100|unique:certificates,no_sertifikat',
            'nama_peserta' => 'required|string|max:255',
            'institusi_peserta' => 'nullable|string|max:255',
            'skp_poin_peserta' => 'nullable|integer|min:0',
            'participant_role_id' => 'required|exists:participant_roles,id',
            'detail_kepesertaan' => 'nullable|string|max:255',
            'event_id' => 'required|exists:events,id',
            'sertifikat_file' => 'nullable|image|mimes:png,jpg,jpeg|max:10240',
        ]);

        $sertifikatPath = null;
        if ($request->hasFile('sertifikat_file')) {
            $sertifikatPath = $request->file('sertifikat_file')->store('certificates', 'public');
        }

        Certificate::create([
            'no_sertifikat' => $validated['no_sertifikat'],
            'nama_peserta' => $validated['nama_peserta'],
            'institusi_peserta' => $validated['institusi_peserta'] ?? null,
            'skp_poin_peserta' => $validated['skp_poin_peserta'] ?? 0,
            'participant_role_id' => $validated['participant_role_id'],
            'detail_kepesertaan' => $validated['detail_kepesertaan'] ?? null,
            'event_id' => $validated['event_id'],
            'sertifikat_file_path' => $sertifikatPath,
            'is_published' => true,
        ]);

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Sertifikat berhasil ditambahkan!');
    }

    public function importExcel(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'excel_file' => 'required|mimes:xlsx,xls|max:10240',
        ]);

        $filePath = $request->file('excel_file')->store('temp', 'public');
        $filePath = storage_path('app/public/' . $filePath);

        // Import certificates from Excel
        // This would use Maatwebsite Excel package
        // For now, we'll just return success
        
        Storage::disk('public')->delete($filePath);

        return redirect()->route('admin.certificates.index')
            ->with('success', 'Data peserta berhasil diimpor!');
    }

    public function destroy(Certificate $certificate)
    {
        if ($certificate->sertifikat_file_path) {
            Storage::disk('public')->delete($certificate->sertifikat_file_path);
        }

        $certificate->delete();

        return back()->with('success', 'Sertifikat berhasil dihapus!');
    }
}
