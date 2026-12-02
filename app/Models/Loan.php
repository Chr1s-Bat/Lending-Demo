<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    protected $fillable = ['debtor_id', 'principal', 'type', 'terms', 'balance'];

    public function debtor(): BelongsTo
    {
        return $this->belongsTo(Debtor::class);
    }
}
