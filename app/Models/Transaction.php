<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'total',
        'bayar',
        'kembalian',
        'payment_method',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (empty($transaction->invoice_number)) {
                $transaction->invoice_number = $transaction->generateInvoiceNumber();
            }
        });
    }

    /**
     * Generate invoice number
     */
    public function generateInvoiceNumber()
    {
        $date = now()->format('Ymd');
        $lastTransaction = self::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();
        
        $number = $lastTransaction ? (int) substr($lastTransaction->invoice_number, -4) + 1 : 1;
        
        return 'INV-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the user that owns the transaction
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all items for this transaction
     */
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
