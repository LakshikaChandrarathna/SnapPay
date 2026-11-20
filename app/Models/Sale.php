<?php

namespace App\Models;

use App\Models\Concerns\HasPayments;
use App\Models\Concerns\HasReference;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasReference, HasPayments;

    const REF_PREFIX = 'SL';

    protected $fillable = [
        'reference', 'customer_id', 'user_id', 'date', 'subtotal', 'discount', 'tax_rate', 'tax',
        'total', 'paid', 'tendered', 'payment_method', 'payment_status', 'status', 'note',
    ];

    protected $casts = ['date' => 'datetime'];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function returns()
    {
        return $this->hasMany(SaleReturn::class);
    }

    public function scopeCompleted($q)
    {
        return $q->where('status', 'completed');
    }

    public function getChangeAttribute(): float
    {
        return max(0, round((float) $this->tendered - (float) $this->total, 2));
    }
}
