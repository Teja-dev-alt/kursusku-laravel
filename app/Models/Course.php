<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    use Auditable;

    // Gambar bawaan bila cover / icon belum diunggah
    public const DEFAULT_COVER = 'assets/images/courses/default-cover.svg';
    public const DEFAULT_ICON  = 'assets/images/courses/default-icon.svg';

    protected $fillable = [
        'code',
        'name',
        'description',
        'cover_path',
        'icon_path',
        'video_path',
        'fee',
        'quota',
        'start_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'fee' => 'integer',
        'quota' => 'integer',
    ];

    // Satu kursus dapat memiliki banyak pendaftaran.
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // Satu kursus dapat diikuti banyak peserta.
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    // Sisa kursi = kuota - jumlah pendaftaran.
    public function remainingSeats(): int
    {
        return max(0, $this->quota - $this->enrollments()->count());
    }

    public function isFull(): bool
    {
        return $this->remainingSeats() <= 0;
    }

    /* ------------------------------------------------------------------
     | Audit Log
     ------------------------------------------------------------------ */
    public function auditModule(): string
    {
        return 'Course';
    }

    public function auditLabel(): string
    {
        return $this->code.' - '.$this->name;
    }

    /* ------------------------------------------------------------------
     | Media: cover, icon, video singkat
     ------------------------------------------------------------------ */

    // Hapus file lama dari storage ketika kursus dihapus.
    protected static function booted(): void
    {
        static::deleting(function (Course $course) {
            foreach (['cover_path', 'icon_path', 'video_path'] as $field) {
                $course->deleteMediaFile($field);
            }
        });
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->mediaUrl($this->cover_path) ?? asset(self::DEFAULT_COVER);
    }

    public function getIconUrlAttribute(): string
    {
        return $this->mediaUrl($this->icon_path) ?? asset(self::DEFAULT_ICON);
    }

    public function getVideoUrlAttribute(): ?string
    {
        return $this->mediaUrl($this->video_path);
    }

    public function getHasCoverAttribute(): bool
    {
        return $this->mediaUrl($this->cover_path) !== null;
    }

    public function getHasIconAttribute(): bool
    {
        return $this->mediaUrl($this->icon_path) !== null;
    }

    public function getHasVideoAttribute(): bool
    {
        return $this->mediaUrl($this->video_path) !== null;
    }

    // Hapus satu file media (file bawaan seeder di public/assets tidak disentuh).
    public function deleteMediaFile(string $field): void
    {
        $path = $this->{$field};

        if ($path && ! str_starts_with($path, 'assets/')) {
            Storage::disk('public')->delete($path);
        }
    }

    // "assets/..." = file bawaan di folder public; selain itu = disk "public".
    private function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'assets/')) {
            return file_exists(public_path($path)) ? asset($path) : null;
        }

        return Storage::disk('public')->exists($path)
            ? asset('storage/'.$path)
            : null;
    }
}
