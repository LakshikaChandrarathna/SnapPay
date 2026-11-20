<?php

namespace App\Models\Concerns;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasPayments
{
    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable')->latest('date');
    }

    public function getDueAttribute(): float
    {
        return max(0, round((float) $this->total - (float) $this->paid, 2));
    }

    /** Recalculate paid amount + payment status from the payments table. */
    public function refreshPaymentStatus(): void
    {
        $paid = (float) $this->payments()->sum('amount');
        $this->paid = $paid;
        $this->payment_status = $paid <= 0 && (float) $this->total > 0
            ? 'due'
            : ($paid + 0.009 >= (float) $this->total ? 'paid' : 'partial');
        $this->save();
    }
}
