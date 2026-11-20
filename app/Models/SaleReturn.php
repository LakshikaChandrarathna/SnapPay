<?php

namespace App\Models;

use App\Models\Concerns\HasReference;
use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    use HasReference;

    const REF_PREFIX = 'RT';

    protected $fillable = ['reference', 'sale_id', 'customer_id', 'user_id', 'date', 'total', 'refund_method', 'note'];

    protected $casts = ['date' => 'date'];

    public function items()
    {
        return $this->hasMany(SaleReturnItem::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
