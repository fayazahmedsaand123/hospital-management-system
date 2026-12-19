<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_code',
        'patient_name',
        'photo',
        'gender',
        'date_of_birth',
        'phone',
        'email',
        'address',
        'blood_group',
        'emergency_contact',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    protected $appends = ['portrait_url', 'initials'];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth
            ? Carbon::parse($this->date_of_birth)->age
            : null;
    }

    /**
     * Uploaded patient photo or a deterministic portrait fallback.
     */
    public function getPortraitUrlAttribute(): string
    {
        if ($this->photo && file_exists(public_path('uploads/patients/' . $this->photo))) {
            return asset('uploads/patients/' . $this->photo);
        }

        $gender = strtolower($this->gender ?? '');
        $folder = $gender === 'female' ? 'women' : 'men';
        $number = ((int) ($this->id ?? 0) * 17 + strlen($this->patient_name ?? '')) % 90 + 1;

        return "https://randomuser.me/api/portraits/{$folder}/{$number}.jpg";
    }

    public function getInitialsAttribute(): string
    {
        return \Illuminate\Support\Str::of($this->patient_name ?? '')
            ->explode(' ')
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($query) use ($term) {
            $query->where('patient_name', 'like', "%{$term}%")
                ->orWhere('patient_code', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%");
        });
    }

    public static function generatePatientCode(): string
    {
        $nextId = (int) static::max('id') + 1;

        return 'PAT-'.str_pad((string) $nextId, 5, '0', STR_PAD_LEFT);
    }
}
