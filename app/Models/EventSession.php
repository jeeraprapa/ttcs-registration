<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventSession extends Model
{
    protected $fillable = ['event_key', 'local_date', 'local_start_time', 'timezone', 'venue', 'is_open', 'capacity', 'reserved_seats'];

    protected function casts(): array
    {
        return ['local_date' => 'date', 'is_open' => 'boolean', 'capacity' => 'integer', 'reserved_seats' => 'integer'];
    }

    public function hasStarted(): bool
    {
        return CarbonImmutable::parse($this->local_date->format('Y-m-d').' '.$this->local_start_time, $this->timezone)->lessThanOrEqualTo(now());
    }

    public function availabilityStatus(): string
    {
        return $this->hasStarted() ? 'Expired' : ($this->is_booked ? 'Booked' : ($this->is_open ? 'Available' : 'Closed'));
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}
