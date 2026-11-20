<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'sku', 'barcode_symbology', 'category_id', 'brand_id', 'unit_id',
        'cost', 'price', 'quantity', 'alert_quantity', 'image', 'description', 'is_active',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'price' => 'decimal:2',
        'quantity' => 'decimal:2',
        'alert_quantity' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeLowStock($q)
    {
        return $q->whereColumn('quantity', '<=', 'alert_quantity');
    }

    public function getIsLowStockAttribute(): bool
    {
        return (float) $this->quantity <= (float) $this->alert_quantity;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
