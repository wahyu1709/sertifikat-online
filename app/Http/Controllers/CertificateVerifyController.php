<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateVerifyController extends Controller
{
    public function index()
    {
        return view('public.verify.index');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'certificate_number' => 'required|string|max:255',
        ]);

        $certificate = Certificate::where('no_sertifikat', $request->certificate_number)
            ->published()
            ->first();

        if (!$certificate) {
            return view('public.verify.result', [
                'valid' => false,
                'message' => 'Nomor sertifikat tidak ditemukan dalam database kami.',
            ]);
        }

        return view('public.verify.result', [
            'valid' => true,
            'message' => 'Sertifikat ini VALID dan telah diterbitkan oleh FIK UI.',
            'certificate' => $certificate,
        ]);
    }
}
