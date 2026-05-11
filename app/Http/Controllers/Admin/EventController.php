<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status', 'all');

        $query = Event::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_acara_singkat', 'like', "%{$search}%")
                  ->orWhere('nama_acara_lengkap', 'like', "%{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('is_active', $status === 'active');
        }

        $events = $query->latest()->paginate(20);

        return view('admin.events.index', compact('events', 'search', 'status'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_acara_singkat' => 'required|string|max:255',
            'nama_acara_lengkap' => 'required|string|max:500',
            'tanggal_acara' => 'required|date',
            'lokasi_acara' => 'required|string|max:255',
            'skp_acara' => 'nullable|string|max:100',
            'informasi_lain' => 'nullable|string',
            'bahasa' => 'required|in:Indonesia,English',
            'muka_desain' => 'required|in:1 Muka,2 Muka',
            'orientasi_kertas' => 'required|in:Landscape,Portrait',
            'tipe_aksi' => 'required|in:Generate,Upload',
            'template_depan' => 'required|image|mimes:png,jpg,jpeg|max:10240',
            'template_belakang' => 'nullable|image|mimes:png,jpg,jpeg|max:10240',
        ]);

        $fileUploadId = Event::generateFileUploadId();

        $templateDepanPath = $request->file('template_depan')->store('templates', 'public');
        $templateBelakangPath = null;
        if ($request->hasFile('template_belakang')) {
            $templateBelakangPath = $request->file('template_belakang')->store('templates', 'public');
        }

        Event::create([
            'file_upload_id' => $fileUploadId,
            'nama_acara_singkat' => $validated['nama_acara_singkat'],
            'nama_acara_lengkap' => $validated['nama_acara_lengkap'],
            'tanggal_acara' => $validated['tanggal_acara'],
            'lokasi_acara' => $validated['lokasi_acara'],
            'skp_acara' => $validated['skp_acara'] ?? null,
            'informasi_lain' => $validated['informasi_lain'] ?? null,
            'bahasa' => $validated['bahasa'],
            'muka_desain' => $validated['muka_desain'],
            'orientasi_kertas' => $validated['orientasi_kertas'],
            'tipe_aksi' => $validated['tipe_aksi'],
            'template_depan_path' => $templateDepanPath,
            'template_belakang_path' => $templateBelakangPath,
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Acara berhasil ditambahkan!');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'nama_acara_singkat' => 'required|string|max:255',
            'nama_acara_lengkap' => 'required|string|max:500',
            'tanggal_acara' => 'required|date',
            'lokasi_acara' => 'required|string|max:255',
            'skp_acara' => 'nullable|string|max:100',
            'informasi_lain' => 'nullable|string',
            'bahasa' => 'required|in:Indonesia,English',
            'muka_desain' => 'required|in:1 Muka,2 Muka',
            'orientasi_kertas' => 'required|in:Landscape,Portrait',
            'tipe_aksi' => 'required|in:Generate,Upload',
            'template_depan' => 'nullable|image|mimes:png,jpg,jpeg|max:10240',
            'template_belakang' => 'nullable|image|mimes:png,jpg,jpeg|max:10240',
        ]);

        $templateDepanPath = $event->template_depan_path;
        if ($request->hasFile('template_depan')) {
            if ($event->template_depan_path) {
                Storage::disk('public')->delete($event->template_depan_path);
            }
            $templateDepanPath = $request->file('template_depan')->store('templates', 'public');
        }

        $templateBelakangPath = $event->template_belakang_path;
        if ($request->hasFile('template_belakang')) {
            if ($event->template_belakang_path) {
                Storage::disk('public')->delete($event->template_belakang_path);
            }
            $templateBelakangPath = $request->file('template_belakang')->store('templates', 'public');
        }

        $event->update([
            'nama_acara_singkat' => $validated['nama_acara_singkat'],
            'nama_acara_lengkap' => $validated['nama_acara_lengkap'],
            'tanggal_acara' => $validated['tanggal_acara'],
            'lokasi_acara' => $validated['lokasi_acara'],
            'skp_acara' => $validated['skp_acara'] ?? null,
            'informasi_lain' => $validated['informasi_lain'] ?? null,
            'bahasa' => $validated['bahasa'],
            'muka_desain' => $validated['muka_desain'],
            'orientasi_kertas' => $validated['orientasi_kertas'],
            'tipe_aksi' => $validated['tipe_aksi'],
            'template_depan_path' => $templateDepanPath,
            'template_belakang_path' => $templateBelakangPath,
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Acara berhasil diupdate!');
    }

    public function destroy(Event $event)
    {
        if ($event->template_depan_path) {
            Storage::disk('public')->delete($event->template_depan_path);
        }
        if ($event->template_belakang_path) {
            Storage::disk('public')->delete($event->template_belakang_path);
        }

        $event->delete();

        return back()->with('success', 'Acara berhasil dihapus!');
    }
}
