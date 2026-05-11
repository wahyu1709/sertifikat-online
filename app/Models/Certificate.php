<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_sertifikat',
        'nama_peserta',
        'institusi_peserta',
        'skp_poin_peserta',
        'participant_role_id',
        'detail_kepesertaan',
        'event_id',
        'submission_id',
        'sertifikat_file_path',
        'qr_code_path',
        'is_published',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'skp_poin_peserta' => 'integer',
            'is_published' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    public function participantRole()
    {
        return $this->belongsTo(ParticipantRole::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeByEvent($query, $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('no_sertifikat', 'like', "%{$search}%")
              ->orWhere('nama_peserta', 'like', "%{$search}%")
              ->orWhere('institusi_peserta', 'like', "%{$search}%");
        });
    }

    public function generateQrCode()
    {
        $qrData = json_encode([
            'no_sertifikat' => $this->no_sertifikat,
            'nama_peserta' => $this->nama_peserta,
            'event' => $this->event->nama_acara_lengkap ?? null,
        ]);

        $qrPath = storage_path('app/public/qrcodes/' . $this->no_sertifikat . '.png');
        
        if (!file_exists(dirname($qrPath))) {
            mkdir(dirname($qrPath), 0755, true);
        }

        try {
            $qrCode = new \chillerlan\QRCode\QRCode(
                new \chillerlan\QRCode\QROptions([
                    'outputType' => 'png',
                    'scale' => 5,
                    'imageBase64' => false,
                ])
            );
            $qrCode->render($qrData, $qrPath);
            
            $this->update(['qr_code_path' => 'qrcodes/' . $this->no_sertifikat . '.png']);
        } catch (\Exception $e) {
            // QR generation failed, but certificate is still valid
            return false;
        }

        return true;
    }
}
