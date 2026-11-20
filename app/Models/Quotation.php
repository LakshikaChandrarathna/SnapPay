<?php

namespace App\Models;

use App\Models\Concerns\HasReference;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasReference;

    const REF_PREFIX = 'QT';

    protected $fillable = [
        'reference', 'customer_id', 'user_id', 'sale_id', 'date', 'valid_until', 'subtotal',
        'discount', 'tax_rate', 'tax', 'total', 'status', 'note',
    ];

    protected $casts = ['date' => 'date', 'valid_until' => 'date'];

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
