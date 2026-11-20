<?php

namespace App\Models;

use App\Models\Concerns\HasPayments;
use App\Models\Concerns\HasReference;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasReference, HasPayments;

    const REF_PREFIX = 'PR';

    protected $fillable = [
        'reference', 'supplier_id', 'user_id', 'date', 'supplier_invoice', 'subtotal', 'discount',
        'shipping', 'total', 'paid', 'payment_status', 'status', 'note',
    ];

    protected $casts = ['date' => 'date'];

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
