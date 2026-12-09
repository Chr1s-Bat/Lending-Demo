<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentAllocation extends Model
{
    protected $fillable = ['collection_id', 'installment_id', 'amount_allocated', 'remaining_balance'];

    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(Installment::class);
    }
}