<?php

namespace App\Http\Controllers;

use App\Helpers\NumberHelper;
use App\Helpers\PaginatorHelper;
use App\Models\ChequeRangeCancelled;
use App\Models\ChequeRecord;
use App\Models\ChequeRegister;
use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ChequeStatusMonitoringController extends Controller
{

    public function index(Request $request)
    {
        $selectedFilter = $request->input('bank');
        
        $registers = ChequeRegister::with(['bankAccount', 'chequeRangeCancelleds'])
            ->when($selectedFilter, fn($q) => $q->where('id', $selectedFilter))
            ->get();

        // "000123" and "123" are the same cheque number
        $numKey = fn($v) => ltrim(trim((string) $v), '0') ?: '0';

        // "<bank_account_id>-<cheque number>" => record
        $records = ChequeRecord::whereIn('bank_account_id', $registers->pluck('bank_account_id')->unique())
            ->get()
            ->keyBy(fn($r) => $r->bank_account_id . '-' . $numKey($r->cheque_number));

        $numbers = [];

        foreach ($registers as $register) {
            $from = trim((string) $register->cheque_from);
            $to = trim((string) $register->cheque_to);
            $width = max(strlen($from), strlen($to));
            $account = $register->bankAccount;

            $cancelledByNumber = $register->chequeRangeCancelleds
                ->keyBy(fn($c) => (string) $c->old_cheque_number);

            for ($i = (int) $from; $i <= (int) $to; $i++) {
                $number = str_pad((string) $i, $width, '0', STR_PAD_LEFT);
                $record = $records->get($register->bank_account_id . '-' . $numKey($i));
                $cancelled = $cancelledByNumber->get($number);

                // Unique per register so two registers don't overwrite each other
                $rowKey = $register->id . '-' . $number;

                $numbers[$rowKey] = [
                    'id' => $rowKey,
                    'chequeRangeId' => $register->id,
                    'isCancelled' => $cancelled !== null,
                    'newChequeNumber' => $cancelled?->new_cheque_number,
                    'cancelReason' => $cancelled?->reason,
                    'bank' => $account->bank_name,
                    'account_no' => $account->account_no,
                    'cheque_number' => $number,
                    'is_used' => $record !== null,
                    'record' => $record
                        ? tap($record, fn($item) => $item->amount = NumberHelper::currency($item->amount))
                        : null,
                ];
            }
        }

        $data = collect($numbers)->values()
            ->sortBy([
                ['bank', 'asc'],
                ['account_no', 'asc'],
                ['cheque_number', 'asc'],
            ], SORT_REGULAR)
            ->values();

        $items = ChequeRegister::with('bankAccount')
            ->get()
            ->map(fn($r) => [
                'label' => "{$r->bankAccount->name} - {$r->bankAccount->account_no}",
                'value' => $r->id,
            ])
            ->values();

        return Inertia::render('chequeStatusRange', [
            'records' => PaginatorHelper::paginateCollection($data, 10),
            'items' => $items,
            'bank' => $selectedFilter,
        ]);
    }

    public function cancel(ChequeRegister $id, Request $request)
    {
        $validated = $request->validate([
            'new_cheque_number' => 'required|string',
            'old_cheque_number' => 'required|string',
            'reason' => 'required|string'
        ]);

        $isSuccess = $id->chequeRangeCancelled()->create([
            'new_cheque_number' => $validated['new_cheque_number'],
            'old_cheque_number' => $validated['old_cheque_number'],
            'reason' => $validated['reason'],
            'caused_by' => $request->user()->id
        ]);

        return redirect()->back()->with(['status' => $isSuccess, 'message' => $isSuccess ? 'Successfully saved!' : 'Something went wrong!']);
    }

    private static function banks()
    {
        return Cv::select('bank')
            ->distinct()
            ->orderBy('bank')
            ->pluck('bank')
            ->filter()
            ->map(fn($bank, $index) => ['value' => $index, 'label' => $bank])
            ->values();
    }

    private static function bankAccounts($bank)
    {
        return Cv::select('bank_account_no')
            ->where('bank', $bank)
            ->distinct()
            ->orderBy('bank_account_no')
            ->pluck('bank_account_no')
            ->filter()
            ->map(fn($bankAccount, $index) => ['value' => $index, 'label' => $bankAccount])
            ->values();
    }
}
