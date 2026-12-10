<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Catatan aktivitas Admin/Operator.
 * Diisi OTOMATIS oleh trait App\Models\Concerns\Auditable
 * (bukan dari controller), sehingga log muncul sebagai akibat aktivitas sistem.
 */
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    public const ACTIONS = ['CREATE', 'UPDATE', 'DELETE'];
    public const MODULES = ['Course', 'Participant', 'Enrollment'];

    protected $fillable = [
        'user_id', 'user_name', 'user_role',
        'action', 'module', 'record_id',
        'description', 'changes', 'ip_address',
    ];

    protected $casts = [
        'changes'    => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->user_role) {
            'admin'    => 'Admin',
            'operator' => 'Operator',
            default    => ucfirst((string) $this->user_role),
        };
    }

    /**
     * Simpan satu baris log. Hanya aktivitas staff (admin/operator)
     * yang sedang login yang dicatat; pendaftaran publik & seeder diabaikan.
     */
    public static function record(string $action, Model $model, array $changedFields = []): void
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->isStaff()) {
            return;
        }

        static::create([
            'user_id'     => $user->id,
            'user_name'   => $user->name,
            'user_role'   => $user->role,
            'action'      => $action,
            'module'      => $model->auditModule(),
            'record_id'   => $model->getKey(),
            'description' => $model->auditDescription($action),
            'changes'     => $changedFields !== [] ? array_values($changedFields) : null,
            'ip_address'  => request()?->ip(),
        ]);
    }
}
