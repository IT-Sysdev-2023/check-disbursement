<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BankAccount extends Model
{
    protected $guarded = [];
    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }
    public function businessUnits(): BelongsToMany
    {
        return $this->belongsToMany(
            BusinessUnit::class,
            'bank_account_business_units'
        );
    }
}
