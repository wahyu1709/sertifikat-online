<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_upload_id',
        'form_number',
        'nama_pengusul',
        'email_pengusul',
        'no_hp_pengusul',
        'nama_kegiatan_lengkap',
        'lokasi_kegiatan',
        'tanggal_kegiatan',
        'nomor_skp_kegiatan',
        'poin_skp_kegiatan',
        'language_id',
        'muka_desain',
        'desain_depan_path',
        'desain_belakang_path',
        'data_penerima_path',
        'surat_permohonan_path',
        'surat_informasi_kegiatan_path',
        'event_id',
        'status',
        'tampil_frontend',
        'informasi',
        'acc_pimpinan',
        'bukti_persetujuan_pimpinan_path',
        'data_penerima_dengan_nomor_path',
        'created_by_ip',
        'created_by_device',
        'created_by_useragent',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'tampil_frontend' => 'boolean',
            'acc_pimpinan' => 'boolean',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public static function generateFileUploadId(): string
    {
        return strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5));
    }

    public static function generateFormNumber(): string
    {
        $year = now()->format('Y');  // 2026
        
        // Get last submission this year
        $lastSubmission = self::where('form_number', 'like', "FPS{$year}-%")
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastSubmission) {
            // Extract last 3 digits: "001" → 1
            $lastNumber = substr($lastSubmission->form_number, -3);
            $nextNumber = (int)$lastNumber + 1;
        } else {
            // First submission this year
            $nextNumber = 1;
        }
        
        // Format: 1 → "001", 100 → "100"
        $sequence = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        
        return "FPS{$year}-{$sequence}";
    }


    public function scopeBaru($query)
    {
        return $query->where('status', 'BARU');
    }

    public function scopePengecekanBerkas($query)
    {
        return $query->where('status', 'PENGECEKAN BERKAS');
    }

    public function scopePerluRevisi($query)
    {
        return $query->where('status', 'PERLU REVISI');
    }

    public function scopeProses($query)
    {
        return $query->where('status', 'PROSES');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'SELESAI');
    }

    public function scopeTampilFrontend($query)
    {
        return $query->where('tampil_frontend', true);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function logs()
    {
        return $this->hasMany(SubmissionLog::class);
    }

    public function logAction($action, $notes = null)
    {
        return $this->logs()->create([
            'action' => $action,
            'notes' => $notes,
            'ip_address' => request()->ip(),
        ]);
    }

    public function updateStatus($status, $notes = null)
    {
        $this->update(['status' => $status]);
        $this->logAction('status_changed', "Status diubah ke: $status");
        
        if ($status === 'BARU') {
            $this->update(['submitted_at' => now()]);
        } elseif ($status === 'SELESAI') {
            $this->update(['completed_at' => now()]);
        }
    }
}