<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BusinessUnit extends Model
{
    protected $guarded = [];

    public static function businessUnits(int|string $company)
    {
        return self::query()
            ->when($company !== 'all', fn($q) => $q->whereHas(
                'company',
                fn($q) =>
                    $q->where('id', $company)
            ))
            ->orderBy('name')
            ->pluck('name', 'id')
            ->map(fn($label, $value) => compact('label', 'value'))
            ->values()
            ->prepend([
                'label' => 'All',
                'value' => 'all',
            ]);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function navDatabase()
    {
        return $this->hasOne(NavDatabase::class);
    }

    public function bankAccounts(): BelongsToMany
    {
        return $this->belongsToMany(
            BankAccount::class,
            'bank_account_business_units'
        );
    }
}
