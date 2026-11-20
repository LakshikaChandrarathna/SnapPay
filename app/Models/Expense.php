<?php

namespace App\Models;

use App\Models\Concerns\HasReference;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasReference;

    const REF_PREFIX = 'EX';

    protected $fillable = ['reference', 'expense_category_id', 'user_id', 'date', 'amount', 'payment_method', 'note'];

    protected $casts = ['date' => 'date'];

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
