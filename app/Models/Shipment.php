<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_number',
        'status',
        'carrier',
        'cost',
        'weight',
        'length',
        'width',
        'height',
        'description',
        'sender_name',
        'sender_address',
        'sender_city',
        'sender_state',
        'sender_zip',
        'sender_country',
        'recipient_name',
        'recipient_address',
        'recipient_city',
        'recipient_state',
        'recipient_zip',
        'recipient_country',
        'estimated_delivery_date',
        'actual_delivery_date',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'estimated_delivery_date' => 'date',
            'actual_delivery_date' => 'date',
            'cost' => 'decimal:2',
            'weight' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Shipment $shipment): void {
            if (empty($shipment->tracking_number)) {
                $shipment->tracking_number = 'SHP-' . strtoupper(Str::random(8));
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function events(): HasMany
    {
        return $this->hasMany(ShipmentEvent::class)->orderByDesc('occurred_at');
    }

    public static function statuses(): array
    {
        return ['pending', 'in_transit', 'delivered', 'cancelled'];
    }
}
