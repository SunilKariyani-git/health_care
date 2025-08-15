<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'healthcare_professional_id',
        'appointment_start_time',
        'appointment_end_time',
        'status',
        'notes',
        'cancellation_reason'
    ];

    protected $casts = [
        'appointment_start_time' => 'datetime',
        'appointment_end_time' => 'datetime',
    ];

    /**
     * Get the user that owns the appointment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the healthcare professional for this appointment.
     */
    public function healthcareProfessional(): BelongsTo
    {
        return $this->belongsTo(HealthcareProfessional::class);
    }

    /**
     * Scope to get only future appointments.
     */
    public function scopeFuture($query)
    {
        return $query->where('appointment_start_time', '>', now());
    }

    /**
     * Scope to get only past appointments.
     */
    public function scopePast($query)
    {
        return $query->where('appointment_start_time', '<', now());
    }

    /**
     * Check if appointment can be cancelled (24 hours before).
     */
    public function canBeCancelled(): bool
    {
        return $this->appointment_start_time->diffInHours(now()) >= 24;
    }

    /**
     * Check if appointment is in the future.
     */
    public function isFuture(): bool
    {
        return $this->appointment_start_time->isFuture();
    }

    /**
     * Check if appointment is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if appointment is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}
