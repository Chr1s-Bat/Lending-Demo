<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debtor extends Model
{
    protected $fillable = ['last_name', 'first_name', 'address', 'phone_number'];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
