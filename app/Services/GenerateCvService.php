<?php

namespace App\Services;

use App\Enums\ProgressStatus;
use App\Events\CvProgress;
use App\Helpers\CrfHelper;
use App\Models\BusinessUnit;
use App\Models\Crf;
use App\Models\Cv;
use App\Models\NavHeaderTable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class GenerateCvService extends NavConnection
{

    protected int $userId;

    public function setUser(int $user)
    {
        $this->userId = $user;
        return $this;
    }

    public function setMissingCheques(array $missingCheques)
    {
        $this->missingCheques = $missingCheques;
        return $this;
    }

    public function setDateFilter(object $date)
    {
        $this->dateFilter = $date;
        return $this;
    }

    private function generateKey($buName)
    {
        $year = isset($this->dateFilter->year) ? $this->dateFilter->year : '00';
        $month = isset($this->dateFilter->month) ? $this->dateFilter->month : '00';

        return $buName . '-' . $year . '-' . $month;
    }

    public function storeRecord(
        ?NavHeaderTable $navHeaderTable,
        ?string $navChequePaymentTable,
        int $buId,
        ?string $buName,
        ?string $serverHost
    ) {
        if (!$navHeaderTable) {
            return $this;
        }

        $key = $this->generateKey($buName);
        try {

            $start = 1;
            $duplicates = 0;
            $tableName = $navHeaderTable->name;
            $tableId = $navHeaderTable->id;

            $headerQuery = $this->headerConnection($tableName);
            $checkPaymentQuery = $this->checkPaymentConnection($navChequePaymentTable);

            $total = $headerQuery->count();



            if ($total === 0) {
                CvProgress::dispatch($this->userId, "No records found for {$buName}...", ProgressStatus::NoRecord, $tableName, 0, 0, 0, $key);
            }

            $crfs = Crf::query()
                ->get(['id', 'crf_no', 'cheque_amount', 'payee'])
                ->keyBy(fn($crf) => CrfHelper::normalizeDocNo($crf->crf_no));

            // $baLookup = BusinessUnit::findOrFail($buId)
            //     ->bankAccounts()
            //     ->pluck('id', 'code');
            $baLookup = null;
                
            $headerQuery->chunkById(500, function ($chunk) use (&$start, &$duplicates, $total, $tableName, $tableId, $checkPaymentQuery, $buId, $buName, $key, $crfs, $baLookup) {

                DB::beginTransaction();
                try {

                    $now = now();
                    $headers = collect();

                    $existingCvNo = Cv::where('nav_header_table_id', $tableId)
                        ->where('business_unit_id', $buId)
                        ->whereIn('cv_no', collect($chunk)->pluck('Check Voucher No_'))
                        ->pluck('cv_no')
                        ->flip(); // for faster lookup using isset()

                    foreach ($chunk as $item) {

                        $cvNo = $item->{'Check Voucher No_'};
                        if ($existingCvNo->has($cvNo)) {
                            CvProgress::dispatch(
                                $this->userId,
                                "{$cvNo} already exists, skipping ....",
                                ProgressStatus::Duplicate,
                                $tableName,
                                $start,
                                $total,
                                $duplicates,
                                $key
                            );
                            $duplicates++;
                            $start++;

                            continue;
                        }

                        CvProgress::dispatch(
                            $this->userId,
                            "Generating " . $buName . " in progress.. ",
                            ProgressStatus::Processing,
                            $tableName,
                            $start,
                            $total,
                            $duplicates,
                            $key
                        );

                        $start++;

                        $headers->push([
                            'cv_no' => $item->{'Check Voucher No_'},
                            'cv_date' => optional($item->{'CV Date'}, fn($d) => Date::parse($d)),
                            'remarks' => $item->{'Remarks'},
                        ]);
                    }

                    $cvNo = $headers->pluck('cv_no');

                    $existingCvNos = Cv::where('nav_header_table_id', $tableId)
                        ->whereIn('cv_no', $cvNo)
                        ->pluck('cv_no');

                    $newCvNos = $cvNo->diff($existingCvNos);

                    $newHeaders = $headers->filter(
                        fn($h) => $newCvNos->contains($h['cv_no'])
                    )->values();

                    $otherField = (clone $checkPaymentQuery)
                        ->whereIn('CV No_', $newCvNos)
                        ->get()
                        ->keyBy('CV No_');

                    $merged = $newHeaders->map(function ($header) use ($baLookup, $otherField, $tableId, $buId, $now, $crfs) {
                        $payment = $otherField->get($header['cv_no']);

                        // $baId = $baLookup->get($payment?->{'Bank Account No_'});

                        $crf = $crfs->get(CrfHelper::normalizeDocNo($header['cv_no']));

                        if (
                            $crf &&
                            (int) $crf->business_unit_id === (int) $buId &&
                            (float) $crf->cheque_amount === (float) ($payment?->{'Check Amount'} ?? 0)
                            // trim($crf->payee ?? '') === trim($payment?->{'Payee'} ?? '')
                        ) {
                            $crfId = $crf->id;
                        } else {
                            $crfId = null;
                        }

                        return [
                            ...$header,
                            'nav_header_table_id' => $tableId,
                            'business_unit_id' => $buId,
                            'causer_id' => $this->userId,
                            'crf_id' => $crfId,

                            'cheque_number' => $payment?->{'Check Number'},
                            'cheque_amount' => $payment?->{'Check Amount'},
                            // 'bank_account_id' => $baId,
                            'bank_account_no' => $payment?->{'Bank Account No_'},
                            'bank' => $payment?->{'Bank Name'},
                            'row_version' => $payment?->{'timestamp'},
                            'cheque_date' => $payment?->{'Check Date'}
                                ? Date::parse($payment->{'Check Date'})
                                : null,
                            'payee' => $payment?->{'Payee'},
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    });

                    DB::table('cvs')->insertOrIgnore($merged->toArray());

                    DB::commit();

                } catch (Throwable $e) {
                    DB::rollBack();
                    Log::error("Failed storing CV Header chunk: " . $e->getMessage());
                    throw $e;
                }
            }, 'Check Voucher No_');
        } catch (Throwable $e) {
            CvProgress::dispatch($this->userId, "No Connection for {$buName} (Server: {$serverHost})...", ProgressStatus::NoConnection, $tableName, 0, 0, 0, $key);
            // throw $e; // Keep this so Laravel marks the job as failed
        }

        return $this;
    }

    private function showDuplicates($headerMap, $cvNo)
    {
        $insertedCvNos = $headerMap->keys();
        $attemtedCvNos = $cvNo;

        $duplicates = $attemtedCvNos->diff($insertedCvNos);

        if ($duplicates->isNotEmpty()) {
            CvProgress::dispatch(
                $this->userId,
                "Duplicate CV Nos skipped: " . $duplicates->join(', '),
                ProgressStatus::Duplicate
            );

        }
    }
}