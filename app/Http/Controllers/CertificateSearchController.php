<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateSearchController extends Controller
{
    public function index()
    {
        return view('public.search.index');
    }

    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3|max:255',
        ]);

        $certificates = Certificate::published()
            ->search($request->query('query'))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('public.search.results', compact('certificates'));
    }

    public function show(Certificate $certificate)
    {
        if (!$certificate->is_published) {
            abort(404, 'Sertifikat tidak ditemukan atau belum dipublikasikan');
        }

        return view('public.search.show', compact('certificate'));
    }
}
