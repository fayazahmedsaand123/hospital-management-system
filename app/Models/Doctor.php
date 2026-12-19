<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'doctor_name',
        'photo',
        'specialization',
        'phone',
        'email',
        'qualification',
        'consultation_fee',
        'availability_status',
    ];

    protected $casts = [
        'consultation_fee' => 'decimal:2',
    ];

    protected $appends = ['portrait_url', 'initials'];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function upcomingAppointments(): HasMany
    {
        return $this->appointments()
            ->whereIn('status', ['Scheduled', 'Confirmed'])
            ->whereDate('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($query) use ($term) {
            $query->where('doctor_name', 'like', "%{$term}%")
                ->orWhere('specialization', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%");
        });
    }

    public function scopeAvailable($query)
    {
        return $query->where('availability_status', 'available');
    }

    /**
     * Deterministic portrait URL for the doctor (used in listings and profiles).
     */
    public function getPortraitUrlAttribute(): string
    {
        if ($this->photo && file_exists(public_path('uploads/doctors/' . $this->photo))) {
            return asset('uploads/doctors/' . $this->photo);
        }

        $femaleNames = ['sarah', 'ayesha', 'rabia', 'hina', 'sana', 'fatima', 'maryam', 'zainab', 'amina', 'nadia', 'emma', 'polly'];
        $clean = trim((string) preg_replace('/^dr\.?\s*/i', '', $this->doctor_name ?? ''));
        $first = strtolower(explode(' ', $clean)[0] ?? '');
        $isFemale = in_array($first, $femaleNames, true) || str_ends_with($first, 'a');
        $gender = $isFemale ? 'women' : 'men';
        $number = (strlen($this->doctor_name ?? '') * 7 + (int) ($this->id ?? 0) * 13) % 90 + 1;

        return "https://randomuser.me/api/portraits/{$gender}/{$number}.jpg";
    }

    public function getInitialsAttribute(): string
    {
        return \Illuminate\Support\Str::of($this->doctor_name ?? '')
            ->explode(' ')
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('');
    }
}
