<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdjustmentItem extends Model
{
    protected $fillable = ['adjustment_id', 'product_id', 'product_name', 'type', 'quantity'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
