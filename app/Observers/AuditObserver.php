<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Satu observer untuk semua model: setiap CREATE / UPDATE / DELETE
 * pada Course, Participant, Enrollment, dan User otomatis dicatat.
 * Event observer baru jalan SETELAH data berhasil disimpan / dihapus,
 * sehingga transaksi yang gagal tidak pernah tercatat.
 */
class AuditObserver
{
    // Kolom yang tidak boleh / tidak perlu dicatat
    private const IGNORED = [
        'password', 'remember_token', 'updated_at', 'created_at', 'last_login_at', 'id',
    ];

    public function created(Model $model): void
    {
        $this->log('CREATE', $model, [
            'attributes' => $this->clean($model->getAttributes()),
        ]);
    }

    public function updated(Model $model): void
    {
        $changes = $this->clean($model->getChanges());

        // Hanya perubahan yang tidak berarti (mis. last_login_at) -> tidak dicatat
        if ($changes === []) {
            return;
        }

        $this->log('UPDATE', $model, [
            'old' => array_intersect_key($model->getOriginal(), $changes),
            'new' => $changes,
        ]);
    }

    public function deleted(Model $model): void
    {
        $this->log('DELETE', $model, [
            'attributes' => $this->clean($model->getAttributes()),
        ]);
    }

    private function log(string $action, Model $model, array $properties): void
    {
        ActivityLog::record($action, $this->sentence($action, $model), $model, $properties);
    }

    private function sentence(string $action, Model $model): string
    {
        $verb = match ($action) {
            'CREATE' => 'Menambahkan',
            'UPDATE' => 'Memperbarui',
            default  => 'Menghapus',
        };

        return match (true) {
            $model instanceof Course      => "{$verb} Course {$model->code} - {$model->name}.",
            $model instanceof Participant => "{$verb} participant {$model->name}.",
            $model instanceof User        => "{$verb} akun {$model->name} (role {$model->role}).",
            $model instanceof Enrollment  => $this->enrollmentSentence($action, $model),
            default                       => "{$verb} data #{$model->getKey()}.",
        };
    }

    private function enrollmentSentence(string $action, Enrollment $enrollment): string
    {
        $who    = $enrollment->participant?->name ?? 'Participant #'.$enrollment->participant_id;
        $course = $enrollment->course?->name ?? 'Course #'.$enrollment->course_id;

        return match ($action) {
            'CREATE' => "Mendaftarkan {$who} ke Course {$course}.",
            'UPDATE' => "Memperbarui pendaftaran {$who} pada Course {$course}.",
            default  => "Menghapus pendaftaran {$who} dari Course {$course}.",
        };
    }

    private function clean(array $attributes): array
    {
        return array_diff_key($attributes, array_flip(self::IGNORED));
    }
}
