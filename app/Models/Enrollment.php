<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use Auditable;

    protected $fillable = [
        'participant_id',
        'course_id',
        'status',
    ];

    // Pendaftaran ini dimiliki oleh satu peserta.
    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    // Pendaftaran ini terhubung dengan satu kursus.
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // ---- Audit Log ----
    public function auditModule(): string
    {
        return 'Enrollment';
    }

    public function auditLabel(): string
    {
        return $this->participantName().' - '.$this->courseName();
    }

    public function auditDescription(string $action): string
    {
        $peserta = $this->participantName();
        $kursus  = $this->courseName();

        return match ($action) {
            'CREATE' => "Mendaftarkan {$peserta} ke Course {$kursus}.",
            'UPDATE' => "Memperbarui pendaftaran {$peserta} pada Course {$kursus}.",
            default  => "Menghapus pendaftaran {$peserta} dari Course {$kursus}.",
        };
    }

    private function participantName(): string
    {
        return $this->participant?->name ?? 'Participant #'.$this->participant_id;
    }

    private function courseName(): string
    {
        return $this->course?->name ?? 'Course #'.$this->course_id;
    }
}
