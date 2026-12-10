<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Audit log aktivitas: siapa melakukan apa, pada modul mana, kapan, dan dari IP mana.
 */
class ActivityLog extends Model
{
    // action => kelas warna badge
    public const ACTIONS = [
        'CREATE'       => 'log-green',
        'UPDATE'       => 'log-blue',
        'DELETE'       => 'log-red',
        'LOGIN'        => 'log-soft',
        'LOGOUT'       => 'log-muted',
        'LOGIN_FAILED' => 'log-red',
        'PASSWORD'     => 'log-amber',
    ];

    public const MODULES = ['Course', 'Participant', 'Enrollment', 'User', 'Auth'];

    protected $fillable = [
        'user_id', 'user_name', 'user_role',
        'action', 'module', 'record_id',
        'description', 'properties', 'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mencatat satu aktivitas. Tidak pernah melempar error supaya
     * kegagalan pencatatan tidak merusak fitur utama.
     */
    public static function record(
        string $action,
        string $description,
        ?Model $subject = null,
        array $properties = [],
        ?User $actor = null,
        ?string $module = null,
    ): ?self {
        // Seeder / perintah artisan tidak dicatat (kecuali saat pengujian)
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return null;
        }

        try {
            $actor ??= auth()->user();

            return static::create([
                'user_id'     => $actor?->id,
                'user_name'   => $actor?->name ?? 'Visitor (publik)',
                'user_role'   => $actor?->role,
                'action'      => $action,
                'module'      => $module ?? ($subject ? class_basename($subject) : 'Auth'),
                'record_id'   => $subject?->getKey(),
                'description' => Str::limit($description, 250, '...'),
                'properties'  => $properties ?: null,
                'ip_address'  => request()?->ip(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Audit log gagal dicatat: '.$e->getMessage());

            return null;
        }
    }

    public function getActionClassAttribute(): string
    {
        return self::ACTIONS[$this->action] ?? 'log-soft';
    }

    /**
     * Ringkasan perubahan dalam bentuk baris teks untuk ditampilkan.
     *
     * @return array<int, string>
     */
    public function getChangeSummaryAttribute(): array
    {
        $p = $this->properties ?? [];
        $lines = [];

        if (isset($p['new'])) {
            foreach ($p['new'] as $key => $value) {
                $old = $p['old'][$key] ?? null;
                $lines[] = $key.': '.self::show($old).' → '.self::show($value);
            }
        } elseif (isset($p['attributes'])) {
            foreach ($p['attributes'] as $key => $value) {
                if ($value !== null && $value !== '') {
                    $lines[] = $key.': '.self::show($value);
                }
            }
        }

        return $lines;
    }

    private static function show(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        if (is_array($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return Str::limit((string) $value, 60);
    }

    /**
     * Filter: action, module, user, date (tanggal), q (teks bebas).
     */
    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when(! empty($f['action']), fn ($q) => $q->where('action', $f['action']))
            ->when(! empty($f['module']), fn ($q) => $q->where('module', $f['module']))
            ->when(! empty($f['user']), fn ($q) => $q->where('user_id', $f['user']))
            ->when(! empty($f['date']), fn ($q) => $q->whereDate('created_at', $f['date']))
            ->when(! empty($f['q']), function ($q) use ($f) {
                $q->where(function ($w) use ($f) {
                    $w->where('description', 'like', '%'.$f['q'].'%')
                      ->orWhere('user_name', 'like', '%'.$f['q'].'%');
                });
            });
    }
}
