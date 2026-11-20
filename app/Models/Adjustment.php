<?php

namespace App\Models;

use App\Models\Concerns\HasReference;
use Illuminate\Database\Eloquent\Model;

class Adjustment extends Model
{
    use HasReference;

    const REF_PREFIX = 'AD';

    protected $fillable = ['reference', 'user_id', 'date', 'reason', 'note'];

    protected $casts = ['date' => 'date'];

    public function items()
    {
        return $this->hasMany(AdjustmentItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
