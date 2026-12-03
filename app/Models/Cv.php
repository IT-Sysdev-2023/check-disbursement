<?php

namespace App\Models;

use App\Models\Scopes\BusinessUnitAssignedScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;

use Illuminate\Database\Eloquent\Casts\Attribute;

#[ScopedBy([BusinessUnitAssignedScope::class])]
class Cv extends Model
{
    protected $guarded = [];


    protected function casts(): array
    {
        return [
            'cheque_date' => 'date',
            'cv_date' => 'date',
            'resolved_cheque_date' => 'date',
            'tagged_at' => 'datetime',
        ];

    }
    protected function bank(): Attribute
    {
        return new Attribute(
            get: fn() => $this->bankAccount?->bank?->name,
        );
    }
    protected function bankAccountNo(): Attribute
    {
        return new Attribute(
            get: fn() => $this->bankAccount?->account_no,
        );
    }
    // protected function chequeNumber(): Attribute
    // {
    //     return new Attribute(
    //         get: fn($value, $attributes) => $attributes['cheque_number'] ?: $attributes['resolved_cheque_number'],
    //     );
    // }

    protected function chequeNumber(): Attribute //temporary change ky mag error ssa resolved
    {
        return new Attribute(
            get: fn($value, $attributes) =>
                $attributes['cheque_number'] ?? $attributes['resolved_cheque_number'] ?? null,
        );
    }

    protected function getLocation(): Attribute
    {
        return new Attribute(
            get: fn() => $this->tagLocation?->location,
        );
    }
    protected function getCompany(): Attribute
    {
        return new Attribute(
            get: fn() => $this->businessUnit?->company?->name,
        );
    }

    public function scopeFilter(Builder $builder, array $filters)
    {
        return $builder->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->whereAny([
                    'cvs.cheque_amount',
                    'cvs.payee'
                ], 'LIKE', '%' . $search . '%')
                    ->orWhere(function ($q2) use ($search) {
                        $q2->where(function ($q3) use ($search) { // if check_number is not zero then filter
                            $q3->where('cvs.cheque_number', '!=', 0)
                                ->where('cvs.cheque_number', 'LIKE', "%{$search}%");
                        })
                            ->orWhere(function ($q3) use ($search) {
                                $q3->where('cvs.cheque_number', 0)
                                    ->where('cvs.resolved_cheque_number', 'LIKE', "%{$search}%");
                            });
                    });
            });
        })
            ->when(($filters['company'] ?? null) && $filters['company'] != 'all', function ($query) use ($filters) {
                $query->whereRelation('businessUnit.company', 'id', $filters['company']);
            })
            ->when(($filters['bu'] ?? null) && $filters['bu'] != 'all', function ($query) use ($filters) {
                if (is_numeric($filters['bu'])) {
                    $query->where('business_unit_id', $filters['bu']);
                } else {
                    $query->whereRelation('businessUnit', 'name', $filters['bu']);
                }
            })
            ->when($filters['date'] ?? null, function ($query, $date) {
                $query->whereBetween('cvs.cv_date', [$date['start'], $date['end']]);
            })
            ->when(($filters['bank'] ?? null) && $filters['bank'] != 'All', function ($query) use ($filters) {
                $query->where('bank', $filters['bank']);
            })
            ->when(($filters['bankAccount'] ?? null) && $filters['bankAccount'] != 'All', function ($query) use ($filters) {
                $query->where('bank_account_no', $filters['bankAccount']);
            });
    }

    public function scopeBaseColumns(Builder $builder)
    {
        return $builder->select(
            'cvs.id as cheque_id',
            'crf_id',
            DB::raw('
            COALESCE(
                    NULLIF(cvs.cheque_number, 0),
                    NULLIF(cvs.resolved_cheque_number, 0),
                    NULLIF(crfs.cheque_number, 0),
                    crfs.resolved_cheque_number
                ) as cheque_number
            '),
            'cvs.cheque_date',
            'companies.name as company_name',
            'business_units.name as bu_name',
            'cvs.cheque_amount as amount',
            'cvs.payee',
            'cvs.cv_no',
            'cvs.tagged_at',
            'tag_locations.location',
            DB::raw("'cv' as type"),
            'bank',
            'cvs.created_at',
            'cvs.cv_date',

            DB::raw("
                CASE
                     WHEN COALESCE(
                        NULLIF(cvs.cheque_number, 0),
                        NULLIF(cvs.resolved_cheque_number, 0),
                        NULLIF(crfs.cheque_number, 0),
                        crfs.resolved_cheque_number
                    ) IS NULL THEN 'Assign Cheque Number'
                    WHEN cvs.cheque_date IS NULL THEN 'Assign Cheque Date'
                     WHEN cvs.crf_id IS NOT NULL THEN 'Tagging'
                    WHEN cvs.tagged_at IS NOT NULL THEN 'For Signature'
                    ELSE 'Tagging'
                END as status_order
            ")
        )
            ->join('business_units', 'business_units.id', '=', 'cvs.business_unit_id')
            ->join('companies', 'companies.id', '=', 'business_units.company_id')
            ->leftJoin('tag_locations', 'tag_locations.id', '=', 'cvs.tag_location_id')
            ->leftJoin('crfs', 'crfs.id', '=', 'cvs.crf_id');
    }

    public function scopeScanRecords(Builder $builder)
    {
        return $builder
            ->join('borrowed_cheques', 'borrowed_cheques.checkable_id', '=', 'cvs.id')
            ->join('scanned_records', 'scanned_records.borrowed_cheque_id', '=', 'borrowed_cheques.id');
    }

    public function scopeLeftJoinScanRecords(Builder $builder)
    {
        return $builder
            ->join('borrowed_cheques', 'borrowed_cheques.checkable_id', '=', 'cvs.id')
            ->leftJoin('approvers', 'approvers.id', '=', 'borrowed_cheques.approver_id')
            ->where('borrowed_cheques.checkable_type', 'cv')
            ->whereNotNull('borrowed_cheques.approved_at')
            ->leftJoin('scanned_records', 'scanned_records.borrowed_cheque_id', '=', 'borrowed_cheques.id');
    }

    public function crf()
    {
        return $this->belongsTo(Crf::class);
    }

    public function businessUnit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function navHeaderTable()
    {
        return $this->belongsTo(NavHeaderTable::class);
    }


    public function tagLocation()
    {
        return $this->belongsTo(TagLocation::class);
    }

    public function chequeStatus()
    {
        return $this->morphOne(ChequeStatus::class, 'checkable');
    }
    public function borrowedCheque()
    {
        return $this->morphOne(BorrowedCheque::class, 'checkable');
    }
    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }
}
