<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HealthcareProfessional extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialty',
        'description',
        'email',
        'phone',
        'license_number',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the appointments for this healthcare professional.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Scope to get only active healthcare professionals.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
