<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;

class SubmissionStatusController extends Controller
{
    /**
     * Halaman status tracking (public)
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status', 'all');

        // Hanya tampilkan yang tampil_frontend = true
        $query = Submission::where('tampil_frontend', true)
            ->with(['event', 'language']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('form_number', 'like', "%{$search}%")
                  ->orWhere('nama_pengusul', 'like', "%{$search}%")
                  ->orWhere('nama_kegiatan_lengkap', 'like', "%{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $submissions = $query->latest()->paginate(20);

        return view('public.status.index', compact('submissions', 'search', 'status'));
    }

    /**
     * Check status by email (optional - untuk user yang mau cari punya sendiri)
     */
    public function check(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $submissions = Submission::where('email_pengusul', $request->email)
            ->where('tampil_frontend', true)
            ->with(['event', 'language'])
            ->latest()
            ->paginate(20);

        return view('public.status.results', compact('submissions'));
    }
}
