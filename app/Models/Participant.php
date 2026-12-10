<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Participant extends Model
{
    use Auditable;

    public const DEFAULT_AVATAR = 'assets/images/default-avatar.svg';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
    ];

    // Hapus file foto dari storage ketika peserta dihapus.
    protected static function booted(): void
    {
        static::deleting(function (Participant $participant) {
            $participant->deletePhotoFile();
        });
    }

    // Satu peserta dapat memiliki banyak pendaftaran.
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // URL foto; jika belum punya foto (atau file hilang) -> default avatar.
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return asset('storage/'.$this->photo);
        }

        return asset(self::DEFAULT_AVATAR);
    }

    public function getHasPhotoAttribute(): bool
    {
        return (bool) $this->photo && Storage::disk('public')->exists($this->photo);
    }

    public function getInitialsAttribute(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(fn ($word) => Str::upper(Str::substr($word, 0, 1)))
            ->implode('');
    }

    public function deletePhotoFile(): void
    {
        if ($this->photo) {
            Storage::disk('public')->delete($this->photo);
        }
    }

    // ---- Audit Log ----
    public function auditModule(): string
    {
        return 'Participant';
    }

    public function auditLabel(): string
    {
        return $this->name;
    }
}
