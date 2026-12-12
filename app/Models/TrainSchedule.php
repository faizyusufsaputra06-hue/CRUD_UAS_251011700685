<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'train_name',
        'image_path',
        'origin_station',
        'destination_station',
        'departure_time',
        'arrival_time',
        'fare',
    ];

    protected function casts(): array
    {
        return [
            'fare' => 'integer',
        ];
    }

    public static function lookupOfficialFare(?string $origin, ?string $destination): ?int
    {
        if (! $origin || ! $destination || $origin === $destination) {
            return null;
        }

        $fare = config("fares.{$origin}.{$destination}");

        return is_numeric($fare) && (int) $fare > 0 ? (int) $fare : null;
    }

    public function getEffectiveFareAttribute(): ?int
    {
        return $this->fare ?? self::lookupOfficialFare($this->origin_station, $this->destination_station);
    }

    public function getFormattedFareAttribute(): string
    {
        $fare = $this->effective_fare;

        return $fare !== null ? 'Rp'.number_format($fare, 0, ',', '.') : '-';
    }

    public function getImageUrlAttribute(): string
    {
        return str_starts_with($this->image_path, 'uploads/')
            ? asset('storage/'.$this->image_path)
            : asset('images/stations/'.$this->image_path);
    }
}
