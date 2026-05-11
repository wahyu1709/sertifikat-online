<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_upload_id',
        'nama_acara_singkat',
        'nama_acara_lengkap',
        'tanggal_acara',
        'lokasi_acara',
        'skp_acara',
        'informasi_lain',
        'bahasa',
        'muka_desain',
        'orientasi_kertas',
        'tipe_aksi',
        'template_depan_path',
        'template_belakang_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public static function generateFileUploadId(): string
    {
        return strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5));
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}
