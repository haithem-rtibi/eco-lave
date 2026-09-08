<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code',
        'type',
        'customer_name',
        'customer_phone',
        'customer_email',
        'wilaya',
        'delegation',
        'address',
        'order_notes',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'payment_method',
        'payment_receipt_path',
        'payment_status',
        'status',
        'digital_credentials',
        'admin_notes',
        'custom_fields',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'custom_fields' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function ($order) {
            if (empty($order->tracking_code)) {
                do {
                    $code = 'ORD-' . strtoupper(Str::random(8));
                } while (static::where('tracking_code', $code)->exists());

                $order->tracking_code = $code;
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isDigital(): bool
    {
        return $this->type === 'digital_subscription';
    }

    public function isPhysical(): bool
    {
        return $this->type === 'physical';
    }

    public function getCleanPhoneAttribute(): string
    {
        // Strip non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $this->customer_phone);

        // Prepend Tunisia country code (216) if 8 digits
        if (strlen($phone) === 8) {
            $phone = '216' . $phone;
        }

        return $phone;
    }

    /**
     * URL for Admin to contact customer on WhatsApp in 1 click
     */
    public function getWhatsAppChatUrlAttribute(): string
    {
        $phone = $this->clean_phone;
        $itemsText = $this->items->pluck('product_title')->join(', ');

        $message = "Bonjour {$this->customer_name},\n"
            . "Je vous contacte au sujet de votre commande *{$this->tracking_code}* ({$itemsText}) sur notre boutique.\n";

        if ($this->isDigital()) {
            if ($this->status === 'delivered' && !empty($this->digital_credentials)) {
                $message .= "\nVoici les informations de votre compte/abonnement:\n{$this->digital_credentials}\n\nMerci pour votre confiance !";
            } else {
                $message .= "\nNous préparons votre abonnement/compte. Avez-vous effectué le virement D17 ?";
            }
        } else {
            $message .= "\nNous préparons l'expédition vers votre adresse à {$this->delegation}, {$this->wilaya}.";
        }

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }

    public function getPaymentReceiptUrlAttribute(): ?string
    {
        if (empty($this->payment_receipt_path)) {
            return null;
        }

        if (Str::startsWith($this->payment_receipt_path, ['http://', 'https://'])) {
            return $this->payment_receipt_path;
        }

        return Storage::disk('public')->url($this->payment_receipt_path);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending_payment' => 'En attente de paiement',
            'processing' => 'En cours de traitement',
            'delivered' => 'Livré / Terminé',
            'cancelled' => 'Annulé',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending_payment' => 'warning',
            'processing' => 'info',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }
}
