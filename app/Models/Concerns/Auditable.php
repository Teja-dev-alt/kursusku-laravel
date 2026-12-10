<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/**
 * Pasang pada model yang aktivitasnya harus masuk Audit Log.
 * Event Eloquent created / updated / deleted memicu pencatatan otomatis.
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model) {
            AuditLog::record('CREATE', $model);
        });

        static::updated(function (Model $model) {
            $changed = array_keys(Arr::except($model->getChanges(), ['updated_at']));

            // Tidak ada perubahan nyata -> tidak perlu dicatat
            if ($changed !== []) {
                AuditLog::record('UPDATE', $model, $changed);
            }
        });

        static::deleted(function (Model $model) {
            AuditLog::record('DELETE', $model);
        });
    }

    /** Nama modul pada log, mis. "Course". */
    abstract public function auditModule(): string;

    /** Label singkat record, mis. "AJX-01 - Ajax Praktis". */
    abstract public function auditLabel(): string;

    /** Kalimat deskripsi aktivitas. Boleh di-override per model. */
    public function auditDescription(string $action): string
    {
        $verb = match ($action) {
            'CREATE' => 'Menambahkan',
            'UPDATE' => 'Memperbarui',
            default  => 'Menghapus',
        };

        return $verb.' '.$this->auditModule().' '.$this->auditLabel().'.';
    }
}
