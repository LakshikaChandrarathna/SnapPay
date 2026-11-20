<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Validation\ValidationException;

/**
 * Every stock movement goes through here so quantity changes stay consistent.
 */
class StockService
{
    public static function add(?int $productId, float $qty): void
    {
        if ($productId && $qty != 0) {
            Product::whereKey($productId)->increment('quantity', $qty);
        }
    }

    /**
     * Reduce stock. Throws a validation error if not enough stock
     * (unless "allow negative stock" is enabled in settings, or $force is true).
     */
    public static function remove(?int $productId, float $qty, bool $force = false): void
    {
        if (! $productId || $qty == 0) {
            return;
        }

        $product = Product::lockForUpdate()->find($productId);
        if (! $product) {
            return;
        }

        if (! $force && setting('allow_negative_stock') != '1' && (float) $product->quantity + 0.0001 < $qty) {
            throw ValidationException::withMessages([
                'items' => "Not enough stock for \"{$product->name}\". Available: " . qty($product->quantity) . ', requested: ' . qty($qty),
            ]);
        }

        $product->decrement('quantity', $qty);
    }
}
