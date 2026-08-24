<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'customer_name', 'customer_phone', 'customer_city',
        'customer_address', 'customer_notes', 'total_amount', 'status',
        'whatsapp_notified_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'whatsapp_notified_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'En attente de paiement',
            'awaiting_validation' => 'Preuve en attente de validation',
            'confirmed' => 'Confirmée',
            'rejected' => 'Paiement rejeté',
            'shipped' => 'Expédiée',
            'delivered' => 'Livrée',
            'cancelled' => 'Annulée',
            default => $this->status,
        };
    }

    public static function generateOrderNumber(): string
    {
        return 'CMD-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
    }
}