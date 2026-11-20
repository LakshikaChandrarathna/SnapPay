<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['payable_type', 'payable_id', 'user_id', 'date', 'amount', 'method', 'note'];

    protected $casts = ['date' => 'date'];

    public function payable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
