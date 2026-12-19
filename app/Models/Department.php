<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_name',
        'image',
        'description',
        'status',
    ];

    protected $appends = ['image_url', 'icon_class'];

    private const ICON_MAP = [
        'emergency' => 'bi-truck-front-fill',
        'pediatric' => 'bi-emoji-smile-fill',
        'cardio' => 'bi-heart-pulse-fill',
        'neuro' => 'bi-lightning-charge-fill',
        'ortho' => 'bi-bandaid-fill',
        'derma' => 'bi-droplet-fill',
        'gyn' => 'bi-gender-female',
        'ent' => 'bi-ear-fill',
        'eye' => 'bi-eye-fill',
        'ophth' => 'bi-eye-fill',
        'general' => 'bi-hospital-fill',
        'medicine' => 'bi-capsule-pill',
        'surgery' => 'bi-scissors',
        'dental' => 'bi-emoji-smile',
        'lab' => 'bi-clipboard2-pulse-fill',
        'radio' => 'bi-radioactive',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image && file_exists(public_path('uploads/departments/' . $this->image))) {
            return asset('uploads/departments/' . $this->image);
        }

        return null;
    }

    public function getIconClassAttribute(): string
    {
        $key = strtolower($this->department_name ?? '');
        foreach (self::ICON_MAP as $needle => $icon) {
            if (str_contains($key, $needle)) {
                return $icon;
            }
        }

        return 'bi-heart-pulse-fill';
    }

    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class);
    }

    /**
     * Appointments of every doctor in this department.
     * Department has no direct foreign key, so it goes through doctors.
     */
    public function appointments(): HasManyThrough
    {
        return $this->hasManyThrough(Appointment::class, Doctor::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($query) use ($term) {
            $query->where('department_name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }
}
