<?php

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\BankAccount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BankAccount::insert([
             [
                'bank_id' => 1,
                // 'business_unit_id' => 3,
                'code' => 'B-000',
                'name' => 'Advances to/from HO',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 1,
                // 'business_unit_id' => 1,
                'code' => 'B-001',
                'name' => 'Advances to/fr AGC HO',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 2,
                'code' => 'B-001',
                'name' => 'PNB-ICM',
                'address' => '',
                'account_no' => '305370003043',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 2,
                'code' => 'B-002',
                'name' => 'METROBANK-ALTURAS',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
           
            [
                'bank_id' => 5,
                // 'business_unit_id' => 3,
                'code' => 'B-001',
                'name' => 'PNB',
                'address' => 'Tagbilaran City',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 3,
                'code' => 'B-002',
                'name' => 'PNB - MFI DP',
                'address' => '',
                'account_no' => '305370001928',
                'created_at' => now(),
                'updated_at' => now()
            ],

            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 4, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 4, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 4, // BU
                'code' => 'B-002',
                'name' => 'UCPB',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 5, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [ //8
                'bank_id' => 5,
                // 'business_unit_id' => 5, // BU
                'code' => 'B-001',
                'name' => 'PNB-MAIN (ASC-305870006513)',
                'address' => 'AMALL BANK',
                'account_no' => '305870006513',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 9,
            //     'business_unit_id' => 5, // BU
            //     'code' => 'B-002',
            //     'name' => 'UCPB',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 6, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 6, // BU
                'code' => 'B-001',
                'name' => 'LBP',
                'address' => '',
                'account_no' => '612110204',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 10,
                // 'business_unit_id' => 6, // BU
                'code' => 'B-002',
                'name' => 'UNION BANK',
                'address' => '',
                'account_no' => '000440013343',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 6, // BU
                'code' => 'B-003',
                'name' => 'Philippine National Bank (PNB)',
                'address' => '',
                'account_no' => '305870007086',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 6, // BU
                'code' => 'B-004',
                'name' => 'PNB - MFI DP',
                'address' => '',
                'account_no' => '305370001928',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 7, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 7, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB',
            //     'address' => 'Tagbilaran City',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 7, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 7, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 7, // BU
                'code' => 'B-003',
                'name' => 'BPI',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 8, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => 'Cebu City',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 8, // BU
                'code' => 'B-001',
                'name' => 'PNB (305870007097)',
                'address' => 'Tagbilaran City',
                'account_no' => '305870007097',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 8, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 9, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 9, // BU
                'code' => 'B-001',
                'name' => 'PNB - MFI DP',
                'address' => '',
                'account_no' => '305370001928',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-001',
                'name' => 'BPI TGN C/A 1205-1126-06',
                'address' => 'Tagbilaran City',
                'account_no' => '1205-1126-06',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-002',
                'name' => 'PNB 305370002952',
                'address' => '',
                'account_no' => '305370002952',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-003',
                'name' => 'PNB 305370002963-MPDI',
                'address' => '',
                'account_no' => '305370002963',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-004',
                'name' => 'SECURITY BANK',
                'address' => '',
                'account_no' => '0000051794775',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-005',
                'name' => 'BPI',
                'address' => '',
                'account_no' => '9471-0018-45',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-006',
                'name' => 'PNB 2952-SUSPENSE',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-007',
                'name' => 'PNB 2963-SUSPENSE',
                'address' => '',
                'account_no' => '305370002963',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-008',
                'name' => 'SECURITY BANK -SUSPENSE',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-009',
                'name' => 'BPI-SUSPENSE',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 11, // BU
                'code' => 'B-010',
                'name' => 'PNB-UBAY',
                'address' => '',
                'account_no' => '306270003582',
                'created_at' => now(),
                'updated_at' => now()
            ],
            
            
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 12, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => 'Cebu City',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 12, // BU
                'code' => 'B-001',
                'name' => 'LBP - PM',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 13, // BU
                'code' => 'B-001',
                'name' => 'LBP',
                'address' => 'Tagbilaran City',
                'account_no' => '3522-1000-39',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 13, // BU
                'code' => 'B-002',
                'name' => 'BPI',
                'address' => '',
                'account_no' => '9471000393',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 13, // BU
                'code' => 'B-003',
                'name' => 'METROBANK-CEBU',
                'address' => '',
                'account_no' => '308-7-308-50903-2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 13, // BU
                'code' => 'B-004',
                'name' => 'METROBANK-TAGB',
                'address' => '',
                'account_no' => '123-7-123-52744-1',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 13, // BU
                'code' => 'B-005',
                'name' => 'LBP-SUSPENSE',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 13, // BU
                'code' => 'B-006',
                'name' => 'METROBANK TAGB-SUSPENSE',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 14, // BU
            //     'code' => 'B-001',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 15, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-001',
                'name' => 'UCPB(203050009087)/LBP(5882-1101-51)',
                'address' => 'Sales & Other Receipts',
                'account_no' => '5882-1101-51',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-002',
                'name' => 'UCPB(203050009099)/LBP(5882-1101-78)',
                'address' => 'Disbursements',
                'account_no' => '5882-1101-78',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-003',
                'name' => 'PNB - ACT Leasing',
                'address' => 'Leasing',
                'account_no' => '305970006462',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-004',
                'name' => 'PNB',
                'address' => 'Payroll',
                'account_no' => '305970006440',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-005',
                'name' => 'BPI',
                'address' => 'Commercial Cards',
                'account_no' => '9471001675',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-006',
                'name' => 'PNB',
                'address' => 'Commercial Cards',
                'account_no' => '305970006417',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-007',
                'name' => 'BDO',
                'address' => 'Commercial Cards',
                'account_no' => '002958012813',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-008',
                'name' => 'FCB',
                'address' => 'Commercial Cards',
                'account_no' => '02201120031414',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-009',
                'name' => 'METRO BANK',
                'address' => 'Commercial Cards',
                'account_no' => '1237123524035',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-010',
                'name' => 'METRO BANK-PAYMAYA',
                'address' => '',
                'account_no' => '3087308509083',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-011',
                'name' => 'SECURITY BANK - MINISO',
                'address' => '',
                'account_no' => '0000043192783',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-012',
                'name' => 'BDO - MINISO',
                'address' => '',
                'account_no' => '002958014581',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-013',
                'name' => 'MBTC-ALTA CITTA',
                'address' => '',
                'account_no' => '1237123527506',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 11,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-014',
                'name' => 'CHINA BANK',
                'address' => '',
                'account_no' => '629600000298',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-015',
                'name' => 'LANDBANK (5882111590)',
                'address' => '',
                'account_no' => '5882-111-590',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-016',
                'name' => 'LBP (0611-210-540)',
                'address' => '',
                'account_no' => '0611-210-540',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 12,
                // 'business_unit_id' => 15, // BU
                'code' => 'B-017',
                'name' => 'AUB (ASIA UNITED BANK)',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 16, // BU
                'code' => 'B-001',
                'name' => 'FCB',
                'address' => 'Tagbilaran City',
                'account_no' => '02202010247045',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 16, // BU
                'code' => 'B-002',
                'name' => 'BPI - ICM Branch',
                'address' => '',
                'account_no' => '9471-0016-67',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 16, // BU
                'code' => 'B-003',
                'name' => 'PNB',
                'address' => '',
                'account_no' => '305970006721',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 16, // BU
                'code' => 'B-004',
                'name' => 'METRO BANK - PAYMAYA - OLD',
                'address' => '',
                'account_no' => '3087308509067',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 16, // BU
                'code' => 'B-005',
                'name' => 'METRO BANK - PAYMAYA',
                'address' => '',
                'account_no' => '1237123527530',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 16, // BU
                'code' => 'B-006',
                'name' => 'PNB-305970007946',
                'address' => 'ALTURAS MALL BRANCH',
                'account_no' => '305970007946',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 16, // BU
                'code' => 'B-010',
                'name' => 'FCB - Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 17, // BU
                'code' => 'B-001',
                'name' => 'Land Bank of the Philippines',
                'address' => 'Tagbilaran City',
                'account_no' => '0612114757',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 17, // BU
                'code' => 'B-002',
                'name' => 'Banco de Oro',
                'address' => '',
                'account_no' => '002958012767',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 17, // BU
                'code' => 'B-003',
                'name' => 'METRO BANK',
                'address' => '',
                'account_no' => '7308509024',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 17, // BU
                'code' => 'B-004',
                'name' => 'METROBANK - TAGB.',
                'address' => '',
                'account_no' => '123527522',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 17, // BU
                'code' => 'B-005',
                'name' => 'BPI - ICM',
                'address' => '',
                'account_no' => '9471001985',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 17, // BU
                'code' => 'B-006',
                'name' => 'PNB - ICM',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 18, // BU
                'code' => 'B-001',
                'name' => 'SECURITY BANK',
                'address' => '',
                'account_no' => '0000043192630',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 12,
                // 'business_unit_id' => 18, // BU
                'code' => 'B-002',
                'name' => 'AUB',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 19, // BU
                'code' => 'B-001',
                'name' => 'PNB',
                'address' => '',
                'account_no' => '3058-70000999',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 19, // BU
                'code' => 'B-002',
                'name' => 'METROBANK',
                'address' => '',
                'account_no' => '123-3-12363635-0',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 20, // BU
                'code' => 'B-001',
                'name' => 'PNB - Tagbilaran',
                'address' => 'Tagbilaran City',
                'account_no' => '305870000922',
                'created_at' => now(),
                'updated_at' => now()
            ], 
            //CONTINUE HERE
            
            // [
            //     'bank_id' => 4,
            //     'business_unit_id' => 20, // BU
            //     'code' => 'B-002',
            //     'name' => 'METROBANK',
            //     'address' => '',
            //     'account_no' => '123-3-12363635-0',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 20, // BU
                'code' => 'B-003',
                'name' => 'PNB (BIR)',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 21, // BU
                'code' => 'B-001',
                'name' => 'PNB-Panglao',
                'address' => '',
                'account_no' => '306370000977',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 4,
            //     'business_unit_id' => 21, // BU
            //     'code' => 'B-002',
            //     'name' => 'METROBANK',
            //     'address' => '',
            //     'account_no' => '123-3-12363635-0',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 21, // BU
                'code' => 'B-003',
                'name' => 'PNB 305310240105',
                'address' => '',
                'account_no' => '305310240105',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 22, // BU
                'code' => 'B-001',
                'name' => 'LBP - Tagbilaran',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 22, // BU
                'code' => 'B-002',
                'name' => 'METROBANK',
                'address' => '',
                'account_no' => '1237123518299',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 22, // BU
                'code' => 'B-003',
                'name' => 'LBP-BIR',
                'address' => '',
                'account_no' => '0611212364',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 23, // BU
                'code' => 'B-001',
                'name' => 'PNB - Ubay',
                'address' => '',
                'account_no' => '306270000848',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 23, // BU
                'code' => 'B-002',
                'name' => 'METROBANK',
                'address' => '',
                'account_no' => '651-3-65107261-2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 24, // BU
                'code' => 'B-001',
                'name' => 'PNB-Tubigon',
                'address' => '',
                'account_no' => '306170005613',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 24, // BU
                'code' => 'B-002',
                'name' => 'METROBANK',
                'address' => '',
                'account_no' => '1237123518272',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 24, // BU
                'code' => 'B-003',
                'name' => 'LANDBANK',
                'address' => '',
                'account_no' => '5881-0161-78',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-001',
                'name' => 'BPI',
                'address' => 'Tagbilaran City',
                'account_no' => '009471-0003-77',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-002',
                'name' => 'UCPB',
                'address' => '',
                'account_no' => '00305-001314-8',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-003',
                'name' => 'BPI (009471-0003-18)',
                'address' => '',
                'account_no' => '009471-0003-18',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-004',
                'name' => 'PNB UBAY',
                'address' => '',
                'account_no' => '306270002301',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-005',
                'name' => 'PNB TAGBILARAN',
                'address' => '',
                'account_no' => '3058-0070000539',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-006',
                'name' => 'BPI (947-10001-99)',
                'address' => '',
                'account_no' => '947-10001-99',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-007',
                'name' => 'LBP',
                'address' => '',
                'account_no' => '4302103106',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-008',
                'name' => 'SECURITY BANK',
                'address' => '',
                'account_no' => '0000043192403',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-010',
                'name' => 'BPI-Suspense',
                'address' => '',
                'account_no' => '009471-0003-77',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-011',
                'name' => 'UCPB-Suspense',
                'address' => '',
                'account_no' => '00305-001314-8',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-012',
                'name' => 'PNB UBAY-Suspense',
                'address' => '',
                'account_no' => '583091100013',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-013',
                'name' => 'BPI (947-10001-99)-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-014',
                'name' => 'FCB-CARMEN',
                'address' => '',
                'account_no' => '00901050000908',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-015',
                'name' => 'FCB-CATIBGIAN',
                'address' => '',
                'account_no' => '01001050000170',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-016',
                'name' => 'FCB-SAGBAYAN',
                'address' => '',
                'account_no' => '03101050000254',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-017',
                'name' => 'FCB-PILAR',
                'address' => '',
                'account_no' => '02701050000188',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-018',
                'name' => 'FCB-GUINDULMAN',
                'address' => '',
                'account_no' => '01701050000854',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-019',
                'name' => 'FCB-GETAFE',
                'address' => '',
                'account_no' => '01601050000390',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-020',
                'name' => 'SECURITY BANK-Suspense',
                'address' => '',
                'account_no' => '0000043192403',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 25, // BU
                'code' => 'B-021',
                'name' => 'LBP TAGBILARAN',
                'address' => '',
                'account_no' => '0611212119',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 26, // BU
                'code' => 'B-001',
                'name' => 'PNB',
                'address' => 'Tagbilaran City',
                'account_no' => '305370000657',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 26, // BU
                'code' => 'B-002',
                'name' => 'METROBANK',
                'address' => '',
                'account_no' => '123-3-12363409-9',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 26, // BU
            //     'code' => 'B-003',
            //     'name' => 'PNB (BIR)',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 27, // BU
                'code' => 'B-001',
                'name' => 'PNB',
                'address' => '',
                'account_no' => '305870007064',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 27, // BU
                'code' => 'B-002',
                'name' => 'METROBANK',
                'address' => '',
                'account_no' => '1233123634099',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 27, // BU
                'code' => 'B-003',
                'name' => 'PNB -BIR',
                'address' => '',
                'account_no' => '305310240093',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 28, // BU
                'code' => 'B-001',
                'name' => 'PNB(3053-70003010)',
                'address' => 'Tagbilaran City',
                'account_no' => '3053-70003010',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 29, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 13,
                // 'business_unit_id' => 29, // BU
                'code' => 'B-001',
                'name' => 'Revolving Fund',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 29, // BU
                'code' => 'B-002',
                'name' => 'PNB UBAY',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 30, // BU
                'code' => 'B-001',
                'name' => 'UCPB',
                'address' => 'Tagbilaran City',
                'account_no' => '203050009105',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 30, // BU
                'code' => 'B-002',
                'name' => 'PNB',
                'address' => '',
                'account_no' => '305870004522',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 30, // BU
                'code' => 'B-003',
                'name' => 'SECURITY BANK',
                'address' => '',
                'account_no' => '0000051794913',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 30, // BU
                'code' => 'B-004',
                'name' => 'PNB',
                'address' => '',
                'account_no' => '3058-70007255',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 31, // BU
                'code' => 'B-001',
                'name' => 'BPI',
                'address' => 'Tagbilaran City',
                'account_no' => '009471-0001-99',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 31, // BU
                'code' => 'B-002',
                'name' => 'PNB TAGBILARAN',
                'address' => 'PNB TAGBILARAN',
                'account_no' => '305370002985',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 31, // BU
                'code' => 'B-003',
                'name' => 'PNB UBAY',
                'address' => '',
                'account_no' => '306270002705',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 31, // BU
                'code' => 'B-004',
                'name' => 'METROBANK',
                'address' => '',
                'account_no' => '1237123522911',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 12,
                // 'business_unit_id' => 31, // BU
                'code' => 'B-005',
                'name' => 'ASIA UNITED BANK',
                'address' => '',
                'account_no' => '212-01-000-107-3',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 31, // BU
                'code' => 'B-010',
                'name' => 'BPI-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 32, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 32, // BU
                'code' => 'B-001',
                'name' => 'PNB (3053-70004572)',
                'address' => 'Sales & Disbursement',
                'account_no' => '3053-70004572',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 32, // BU
                'code' => 'B-002',
                'name' => 'PNB (3053-70004583)',
                'address' => 'PayMaya Account',
                'account_no' => '3053-70004583',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 32, // BU
                'code' => 'B-003',
                'name' => 'PNB',
                'address' => 'Payroll Account',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 32, // BU
                'code' => 'B-004',
                'name' => 'BDO (2958015227)',
                'address' => 'Commercial Cards',
                'account_no' => '2958015227',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 32, // BU
                'code' => 'B-005',
                'name' => 'PNB (3053-70004505)',
                'address' => '',
                'account_no' => '3053-70004505',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 33, // BU
                'code' => 'B-001',
                'name' => 'UCPB(3050012028-D)/LANDBANK(588-2110-143)',
                'address' => 'Tagbilaran City',
                'account_no' => '3050012028-D',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 33, // BU
                'code' => 'B-002',
                'name' => 'BPI',
                'address' => '',
                'account_no' => '1205-1125-17',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 33, // BU
                'code' => 'B-003',
                'name' => 'FCB',
                'address' => '',
                'account_no' => '02202013868362',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 33, // BU
                'code' => 'B-004',
                'name' => 'PNB - MAYA',
                'address' => '',
                'account_no' => '3053-1021-0663',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 33, // BU
                'code' => 'B-005',
                'name' => 'LANDBANK',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 34, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/frm AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 34, // BU
                'code' => 'B-001',
                'name' => 'PNB-ICM Branch',
                'address' => '',
                'account_no' => '234240700087',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 34, // BU
                'code' => 'B-002',
                'name' => 'PNB MAIN (305870006524)',
                'address' => '',
                'account_no' => '305870006524',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 34, // BU
                'code' => 'B-003',
                'name' => 'PNB (305370004796)',
                'address' => '',
                'account_no' => '305370004796',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 34, // BU
                'code' => 'B-004',
                'name' => 'PNB TGN#234-240-7000-11(AGC NEW CORP.ACCT)',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 35, // BU
            //     'code' => 'B-001',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 35, // BU
                'code' => 'B-002',
                'name' => 'PNB-MAIN (305870006513)',
                'address' => 'AMALL BANK',
                'account_no' => '305870006513',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 36, // BU
                'code' => 'B-001',
                'name' => 'PNB(3059-70006439)',
                'address' => 'Tagbilaran City',
                'account_no' => '3059-70006439',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 36, // BU
                'code' => 'B-002',
                'name' => 'BANCO DE ORO',
                'address' => '',
                'account_no' => '295-801-2848',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 36, // BU
                'code' => 'B-003',
                'name' => 'METROBANK-CEBU',
                'address' => '',
                'account_no' => '308-7-308-50912-1',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 36, // BU
                'code' => 'B-004',
                'name' => 'METROBANK-TAGB',
                'address' => '',
                'account_no' => '123-7-123-52746-8',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 37, // BU
                'code' => 'B-001',
                'name' => 'PNB(3053-70001962)',
                'address' => 'Tagbilaran City',
                'account_no' => '3053-70001962',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 37, // BU
                'code' => 'B-002',
                'name' => 'BANCO DE ORO',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 4,
            //     'business_unit_id' => 37, // BU
            //     'code' => 'B-003',
            //     'name' => 'METROBANK-CEBU',
            //     'address' => '',
            //     'account_no' => '308-7-308-50912-1',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 4,
            //     'business_unit_id' => 37, // BU
            //     'code' => 'B-004',
            //     'name' => 'METROBANK-TAGB',
            //     'address' => '',
            //     'account_no' => '123-7-123-52746-8',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 38, // BU
                'code' => 'B-001',
                'name' => 'PNB-Tubigon',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 4,
            //     'business_unit_id' => 38, // BU
            //     'code' => 'B-002',
            //     'name' => 'METROBANK',
            //     'address' => '',
            //     'account_no' => '1237123518272',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 39, // BU
                'code' => 'B-001',
                'name' => 'PNB-UBAY',
                'address' => '',
                'account_no' => '306270000950',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 4,
            //     'business_unit_id' => 39, // BU
            //     'code' => 'B-002',
            //     'name' => 'METROBANK',
            //     'address' => '',
            //     'account_no' => '1237123518272',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-001',
                'name' => 'UCPB',
                'address' => '',
                'account_no' => '305-001314-8',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-002',
                'name' => 'PNB (3058-7000-4252)',
                'address' => '',
                'account_no' => '3058-7000-4252',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-003',
                'name' => 'BPI (94710003-18)',
                'address' => '',
                'account_no' => '94710003-18',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-004',
                'name' => 'LBP',
                'address' => '',
                'account_no' => '2232-1000-98',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-005',
                'name' => 'BPI (9471-0003-77)',
                'address' => '',
                'account_no' => '9471-0003-77',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-006',
                'name' => 'BPI (9471-0006-79)',
                'address' => '',
                'account_no' => '9471-0006-79',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-007',
                'name' => 'FCB',
                'address' => '',
                'account_no' => '19010500068-0',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-008',
                'name' => 'PNB Tubigon',
                'address' => '',
                'account_no' => '417130700024',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-009',
                'name' => 'PNB-Ubay(3062-70002042)',
                'address' => '',
                'account_no' => '3062-7000-2042',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-010',
                'name' => 'METROBANK',
                'address' => '',
                'account_no' => '7127-71200-5633',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-011',
                'name' => 'PNB MAIN (305870006535-CDC/UDC/WDG)',
                'address' => '',
                'account_no' => '305870006535',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 11,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-012',
                'name' => 'CHINA BANK',
                'address' => '',
                'account_no' => '629600001480',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-020',
                'name' => 'PNB (417130700016)-Suspense',
                'address' => '',
                'account_no' => '417130700016',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-021',
                'name' => 'BPI (94710003-18)-Suspense',
                'address' => '',
                'account_no' => '94710003-18',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-022',
                'name' => 'FCB-Suspense',
                'address' => '',
                'account_no' => '19010500068-0',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-023',
                'name' => 'PNB - Ubay-Suspense',
                'address' => '',
                'account_no' => '417130700032',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 40, // BU
                'code' => 'B-024',
                'name' => 'METROBANK-Suspense',
                'address' => '',
                'account_no' => '7127-71200-5633',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 14,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-001',
                'name' => 'SL VARIANCE',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-002',
                'name' => 'BDO PESO',
                'address' => '',
                'account_no' => '295-004-767-6',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-003',
                'name' => 'BPI DOLLAR',
                'address' => '',
                'account_no' => '009474-0076',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-004',
                'name' => 'BPI EURO',
                'address' => '',
                'account_no' => '001204-0286-95',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-005',
                'name' => 'PNB EURO',
                'address' => '',
                'account_no' => '4757-1700-0023',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-006',
                'name' => 'UCPB PESO/LANDBANK',
                'address' => '',
                'account_no' => '0030-5119-6408',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-007',
                'name' => 'PNB PESO',
                'address' => '',
                'account_no' => '4757-1700-0031',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-008',
                'name' => 'PNB DOLLAR',
                'address' => '',
                'account_no' => '4757-1700-0015',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-009',
                'name' => 'FCB PESO',
                'address' => '',
                'account_no' => '039-0201-03625-7',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-010',
                'name' => 'LBP-BIR',
                'address' => '',
                'account_no' => '1030-5001-1570',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-011',
                'name' => 'FCB-PESO ATM PAYROLL',
                'address' => '',
                'account_no' => '039-0201-008102-2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 41, // BU
                'code' => 'B-012',
                'name' => 'BPI-PESO',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 14,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-001',
            //     'name' => 'SL VARIANCE',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 6,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-002',
            //     'name' => 'BDO PESO',
            //     'address' => '',
            //     'account_no' => '295-004-767-6',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-003',
            //     'name' => 'BPI DOLLAR',
            //     'address' => '',
            //     'account_no' => '009474-0076',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-004',
            //     'name' => 'BPI EURO',
            //     'address' => '',
            //     'account_no' => '001204-0286-95',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-005',
            //     'name' => 'PNB EURO',
            //     'address' => '',
            //     'account_no' => '4757-1700-0023',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 9,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-006',
            //     'name' => 'UCPB PESO/LANDBANK',
            //     'address' => '',
            //     'account_no' => '0030-5119-6408',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-007',
            //     'name' => 'PNB PESO',
            //     'address' => '',
            //     'account_no' => '4757-1700-0031',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-008',
            //     'name' => 'PNB DOLLAR',
            //     'address' => '',
            //     'account_no' => '4757-1700-0015',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 7,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-009',
            //     'name' => 'FCB PESO',
            //     'address' => '',
            //     'account_no' => '039-0201-03625-7',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 2,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-010',
            //     'name' => 'LBP-BIR',
            //     'address' => '',
            //     'account_no' => '1030-5001-1570',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 7,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-011',
            //     'name' => 'FCB-PESO ATM PAYROLL',
            //     'address' => '',
            //     'account_no' => '039-0201-008102-2',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 42, // BU
            //     'code' => 'B-012',
            //     'name' => 'BPI-PESO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 14,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-001',
            //     'name' => 'SL VARIANCE',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 6,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-002',
            //     'name' => 'BDO PESO',
            //     'address' => '',
            //     'account_no' => '295-004-767-6',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-003',
            //     'name' => 'BPI DOLLAR',
            //     'address' => '',
            //     'account_no' => '009474-0076',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-004',
            //     'name' => 'BPI EURO',
            //     'address' => '',
            //     'account_no' => '001204-0286-95',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-005',
            //     'name' => 'PNB EURO',
            //     'address' => '',
            //     'account_no' => '4757-1700-0023',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 9,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-006',
            //     'name' => 'UCPB PESO',
            //     'address' => '',
            //     'account_no' => '0030-5119-6408',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-007',
            //     'name' => 'PNB PESO',
            //     'address' => '',
            //     'account_no' => '4757-1700-0031',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-008',
            //     'name' => 'PNB DOLLAR',
            //     'address' => '',
            //     'account_no' => '4757-1700-0015',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 7,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-009',
            //     'name' => 'FCB PESO',
            //     'address' => '',
            //     'account_no' => '039-0201-03625-7',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 9,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-010',
            //     'name' => 'UCPB-BIR',
            //     'address' => '',
            //     'account_no' => '1030-5001-1570',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 7,
            //     'business_unit_id' => 43, // BU
            //     'code' => 'B-011',
            //     'name' => 'FCB-PESO ATM PAYROLL',
            //     'address' => '',
            //     'account_no' => '039-0201-008102-2',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 44, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 44, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 45, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 45, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 46, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 46, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 47, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 47, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 10,
            //     'business_unit_id' => 47, // BU
            //     'code' => 'B-002',
            //     'name' => 'UNION BANK',
            //     'address' => '',
            //     'account_no' => '000440013343',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 48, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 48, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 49, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 49, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 49, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 50, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 50, // BU
                'code' => 'B-001',
                'name' => 'BANCO DE ORO',
                'address' => '',
                'account_no' => '2958-00427-6',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 50, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 51, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 51, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 52, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 52, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 53, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 53, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 54, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 54, // BU
                'code' => 'B-001',
                'name' => 'PNB(305370001939)',
                'address' => '',
                'account_no' => '305370001939',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 54, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 55, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 55, // BU
                'code' => 'B-001',
                'name' => 'PNB - MFI DP',
                'address' => '',
                'account_no' => '305370001928/30537000961',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 56, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 56, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928/30537000961',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 56, // BU
            //     'code' => 'B-003',
            //     'name' => 'BPI',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            //  [
            //     'bank_id' => 1,
            //     'business_unit_id' => 57, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 57, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928/30537000961',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            //  [
            //     'bank_id' => 1,
            //     'business_unit_id' => 58, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 58, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            //  [
            //     'bank_id' => 1,
            //     'business_unit_id' => 59, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 59, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 59, // BU
            //     'code' => 'B-003',
            //     'name' => 'BPI',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-001',
                'name' => 'UCPB(305-001311-2)/LBP(5882-1102-32)',
                'address' => 'CPG Ave. Tagbilaran City',
                'account_no' => '5882-1102-32',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-002',
                'name' => 'UCPB - AGC H.O.',
                'address' => 'CPG Ave. Tagbilaran City',
                'account_no' => '305-000629-6',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-003',
                'name' => 'FCB -Tagbilaran Branch',
                'address' => 'CPG Ave. Tagbilaran City',
                'account_no' => '022-0105-002901-2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 15,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-004',
                'name' => 'CITIBANK - Tagbilaran Branch',
                'address' => 'CPG Ave. Tagbilaran City',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-005',
                'name' => 'Security Bank',
                'address' => 'CPG Ave. Tagbilaran City',
                'account_no' => '0581-018749-001',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-006',
                'name' => 'PNB',
                'address' => '',
                'account_no' => '234240700011',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-007',
                'name' => 'Metro Bank - Tagbilaran Branch',
                'address' => '',
                'account_no' => '007-123-51545-1',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-008',
                'name' => 'PNB (305870004241)',
                'address' => 'ALTURAS SUPERMARKET CORP. MAIN STORE',
                'account_no' => '305870004241',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-009',
                'name' => 'BPI',
                'address' => '',
                'account_no' => '1201013379',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-010',
                'name' => 'Security Bank -Tagbilaran',
                'address' => '',
                'account_no' => '0581-018749-002',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-011',
                'name' => 'BDO',
                'address' => '',
                'account_no' => '002958005086',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 16,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-012',
                'name' => 'PHILIPPINE BANK OF COMMUNICATIONS',
                'address' => '',
                'account_no' => '280-10-000600-9',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 16,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-013',
                'name' => 'BPI -Euro',
                'address' => '',
                'account_no' => '94774014913',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-014',
                'name' => 'PNB (305870003183)',
                'address' => '',
                'account_no' => '305870003183',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-015',
                'name' => 'PNB ALTURAS MALL - LEASING',
                'address' => '3059-TAGBILARAN-ALTURAS MALL',
                'account_no' => '305970005922',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-016',
                'name' => 'PNB - ECPay',
                'address' => '',
                'account_no' => '305370003098',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-017',
                'name' => 'LAND BANK',
                'address' => '',
                'account_no' => '0612-1239-85',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-018',
                'name' => 'METRO BANK-PAYMAYA',
                'address' => '',
                'account_no' => '3087308509040',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-019',
                'name' => 'METRO BANK-PAYMAYA(MED PLUS)',
                'address' => '',
                'account_no' => '3087308509059',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 9,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-020',
                'name' => 'UCPB - Tagbilaran Branch-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-021',
                'name' => 'PNB (417124300010)-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-022',
                'name' => 'MBTC-Tagb Main Branch',
                'address' => '',
                'account_no' => '1237123527476',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-023',
                'name' => 'PNB -Payroll',
                'address' => '',
                'account_no' => '305-310225883',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-024',
                'name' => 'PNB - Main - 305870006513',
                'address' => 'ALTURAS SUPERMARKET CORP. MAIN STORE',
                'account_no' => '305870006513',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-025',
                'name' => 'SECURITY BANK',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-026',
                'name' => 'ALTURAS SUPERMARKET CORPORATION',
                'address' => '',
                'account_no' => '305360144406',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-027',
                'name' => 'LBP',
                'address' => '',
                'account_no' => '0612129010',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 11,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-028',
                'name' => 'CHINABANK',
                'address' => '',
                'account_no' => '629605000652',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-029',
                'name' => 'PNB',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-030',
                'name' => 'SECURITY BANK',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 11,
                // 'business_unit_id' => 60, // BU
                'code' => 'B-031',
                'name' => 'CHINABANK',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 61, // BU
                'code' => 'B-001',
                'name' => 'PNB-TAGB BRANCH(FR ACCT)',
                'address' => '',
                'account_no' => '3058-7000-3206',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 61, // BU
                'code' => 'B-002',
                'name' => 'PNB- ICM BRANCH',
                'address' => '',
                'account_no' => '495488600051',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 61, // BU
                'code' => 'B-003',
                'name' => 'PNB-ICM BRANCH(COMM CARDS)',
                'address' => '',
                'account_no' => '30537001861',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 61, // BU
                'code' => 'B-004',
                'name' => 'BDO-TAGB. BRANCH(COMM CARDS)',
                'address' => '',
                'account_no' => '002958010969',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 61, // BU
                'code' => 'B-005',
                'name' => 'BPI-ICM TAGB BRANCH(COMM CARDS)',
                'address' => '',
                'account_no' => '009471-0007-84',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 61, // BU
                'code' => 'B-006',
                'name' => 'FCB-CITY SQAURE BRANCH(COMM CARDS)',
                'address' => '',
                'account_no' => '002-0112-002968-6',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 61, // BU
                'code' => 'B-007',
                'name' => 'PNB-ICM BRANCH(MAYA BUSINESS)',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 61, // BU
                'code' => 'B-008',
                'name' => 'PNB ICM - FR TUB - 305370004639',
                'address' => '',
                'account_no' => '305370004639',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 61, // BU
                'code' => 'B-009',
                'name' => 'SECURITY BANK (comcard)',
                'address' => '',
                'account_no' => '000-051795-552',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 62, // BU
                'code' => 'B-000',
                'name' => 'ASC TUBIGON PNB BANK',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 62, // BU
                'code' => 'B-001',
                'name' => 'PNB-TAGB BRANCH(FR ACCT)',
                'address' => '',
                'account_no' => '305870003206',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 62, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB- ICM BRANCH',
            //     'address' => '',
            //     'account_no' => '495488600051',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 62, // BU
                'code' => 'B-003',
                'name' => 'PNB-ICM BRANCH(COMM CARDS)',
                'address' => '',
                'account_no' => '4954-8860-0043',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 6,
            //     'business_unit_id' => 62, // BU
            //     'code' => 'B-004',
            //     'name' => 'BDO-TAGB. BRANCH(COMM CARDS)',
            //     'address' => '',
            //     'account_no' => '002958010969',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 62, // BU
            //     'code' => 'B-005',
            //     'name' => 'BPI-ICM TAGB BRANCH(COMM CARDS)',
            //     'address' => '',
            //     'account_no' => '009471-0007-84',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 7,
            //     'business_unit_id' => 62, // BU
            //     'code' => 'B-006',
            //     'name' => 'FCB-CITY SQAURE BRANCH(COMM CARDS)',
            //     'address' => '',
            //     'account_no' => '002-0112-002968-6',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 62, // BU
            //     'code' => 'B-007',
            //     'name' => 'PNB-ICM BRANCH(MAYA BUSINESS)',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 62, // BU
            //     'code' => 'B-008',
            //     'name' => 'PNB ICM - FR TUB - 305370004639',
            //     'address' => '',
            //     'account_no' => '305370004639',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 63, // BU
            //     'code' => 'B-001',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 63, // BU
                'code' => 'B-005',
                'name' => 'PNB - (305370004516)',
                'address' => '',
                'account_no' => '305370004516',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 63, // BU
                'code' => 'B-006',
                'name' => 'PNB (HF 305370001850)',
                'address' => '',
                'account_no' => '305370001850',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-001',
                'name' => 'PNB -ICM Branch',
                'address' => '',
                'account_no' => '3053-7000-1850',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 9,
            //     'business_unit_id' => 64, // BU
            //     'code' => 'B-002',
            //     'name' => 'UCPB - AGC Bank Acct.',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-003',
                'name' => 'BPI - ICM Branch',
                'address' => '',
                'account_no' => '009471-0012-33',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-004',
                'name' => 'BDO - TAGB. Branch',
                'address' => '',
                'account_no' => '2958006627',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-005',
                'name' => 'FCB-City Square branch',
                'address' => '',
                'account_no' => '022-0112-002966-2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-006',
                'name' => 'PNB-Tagb. Branch (Global Payments)',
                'address' => '',
                'account_no' => '3058-7000-4319',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-007',
                'name' => 'PNB-Tagb. Branch (Promo Fund)',
                'address' => '',
                'account_no' => '305870004320',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-008',
                'name' => 'PNB -ICM Branch(TD)',
                'address' => '',
                'account_no' => '4954886400018',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-009',
                'name' => 'PNB -TAGB MAIN Branch(TD)',
                'address' => '',
                'account_no' => '495488640029',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-010',
                'name' => 'PNB -ICM Branch(dollar Account)',
                'address' => '',
                'account_no' => '3053-6000-0519',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-011',
                'name' => 'PNB-ICM (PAYMAYA)',
                'address' => '',
                'account_no' => '305370004279',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-013',
                'name' => 'PNB (AGC NEW CORP.ACCT)',
                'address' => '',
                'account_no' => 'TGN#234-240-7000-11',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-014',
                'name' => 'PNB - ICM',
                'address' => 'FRWS/HFWS/HFDC',
                'account_no' => '305370004516',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-015',
                'name' => 'PNB - Main Branch',
                'address' => 'Promo Fund Acct',
                'account_no' => '3053-7000-4808',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-016',
                'name' => 'SECURITY BANK (comcard)',
                'address' => '',
                'account_no' => '000-051795-472',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 11,
                // 'business_unit_id' => 64, // BU
                'code' => 'B-017',
                'name' => 'CHINA BANK CORP.',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-001',
                'name' => 'ICM - Banco de Oro',
                'address' => '',
                'account_no' => '295-800335-0',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 9,
            //     'business_unit_id' => 65, // BU
            //     'code' => 'B-002',
            //     'name' => 'UCPB - AGC Bank Acct.',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-003',
                'name' => 'BPI-Tagbilaran Branch',
                'address' => '',
                'account_no' => '1200-0000-52',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-004',
                'name' => 'BPI (Western Union) Peso Account',
                'address' => '',
                'account_no' => '1200-0001-17',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-005',
                'name' => 'BPI (Western Union) Dollar Account',
                'address' => '',
                'account_no' => '1204-0184-36',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-006',
                'name' => 'BPI Forex - EURO',
                'address' => '',
                'account_no' => '1204-0281-64',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-007',
                'name' => 'LBP - Island City Leasing',
                'address' => '',
                'account_no' => '3522-1000-63',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-008',
                'name' => 'BPI (Western Union) PESO Account',
                'address' => '',
                'account_no' => '1200-0001-17',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-009',
                'name' => 'BPI (Western Union) DOLLAR Account',
                'address' => '',
                'account_no' => '1204-0184-36',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-010',
                'name' => 'Landbank-Forex-DOLLAR',
                'address' => '',
                'account_no' => '5884-0113-39',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-011',
                'name' => 'BPI (from ASC)',
                'address' => '',
                'account_no' => '1201-0089-95',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-012',
                'name' => 'BPI - ICM Branch',
                'address' => '',
                'account_no' => '9471-0001-56',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-013',
                'name' => 'BDO (Banco de Oro)',
                'address' => '',
                'account_no' => '295-800335-0',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 17,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-014',
                'name' => 'EQUITABLE-PCI - EURO',
                'address' => 'CEBU CITY',
                'account_no' => '8170-00002-2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-015',
                'name' => 'FCB - ASC - ISLAND CITY',
                'address' => 'TAGBILARAN CITY',
                'account_no' => '02201050029022',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-016',
                'name' => 'PNB-ASC - WU PESO',
                'address' => 'ICM, DAMPAS DISTRICT, TAGBILARAN CITY',
                'account_no' => '482-580-300023',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-017',
                'name' => 'PNB - ASC - WU DOLLAR',
                'address' => 'ICM DAMPAS DISTRICT, TAGBILARAN CITY',
                'account_no' => '305860131306',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-018',
                'name' => 'PNB-ICM Branch',
                'address' => 'Island City Mall, Dampas Dist.Tagbilaran',
                'account_no' => '48-76120-000-16',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-019',
                'name' => 'Metro Bank (ASC-ICM)',
                'address' => 'Cogon St., Tagbilaran City',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-020',
                'name' => 'SECURITY BANK',
                'address' => '',
                'account_no' => '0581047046001',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-021',
                'name' => 'PNB - SM',
                'address' => '',
                'account_no' => '305870003835',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-022',
                'name' => 'BPI ICM (9471-0016-59)',
                'address' => '',
                'account_no' => '9471-0016-59',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-023',
                'name' => 'METROBANK - Paymaya',
                'address' => '',
                'account_no' => '308-7-30850901-6',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-024',
                'name' => 'MBTC - Tagb. Main Branch',
                'address' => '',
                'account_no' => '1237123527514',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-025',
                'name' => 'BPI - WU Dollar Account',
                'address' => '',
                'account_no' => '009474-0283-02',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-026',
                'name' => 'BPI - ICM (9471001985)',
                'address' => '',
                'account_no' => '9471001985',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-027',
                'name' => 'BDO ICM - 002958015863',
                'address' => '',
                'account_no' => '002958015863',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-028',
                'name' => 'SB (0000051795181) - QR PAY',
                'address' => '',
                'account_no' => '0000051795181',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-029',
                'name' => 'SB (0000034516446) - TASK US',
                'address' => '',
                'account_no' => '0000034516446',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 65, // BU
                'code' => 'B-030',
                'name' => 'BPI - ICM Branch-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 66, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 2,
            //     'business_unit_id' => 66, // BU
            //     'code' => 'B-001',
            //     'name' => 'LBP - PM',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 67, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 2,
            //     'business_unit_id' => 67, // BU
            //     'code' => 'B-001',
            //     'name' => 'LBP - PM',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 68, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 2,
            //     'business_unit_id' => 68, // BU
            //     'code' => 'B-001',
            //     'name' => 'LBP - PM',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 69, // BU
            //     'code' => 'B-001',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 70, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 2,
            //     'business_unit_id' => 70, // BU
            //     'code' => 'B-001',
            //     'name' => 'LBP - PM',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 71, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 2,
            //     'business_unit_id' => 71, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 72, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 2,
            //     'business_unit_id' => 72, // BU
            //     'code' => 'B-001',
            //     'name' => 'LBP - PM',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 73, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 2,
            //     'business_unit_id' => 73, // BU
            //     'code' => 'B-001',
            //     'name' => 'LBP - PM',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            
            [
                'bank_id' => 17,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-001',
                'name' => 'Equitable PCI Bank',
                'address' => '',
                'account_no' => '1105-00767-8',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 9,
            //     'business_unit_id' => 74, // BU
            //     'code' => 'B-002',
            //     'name' => 'UCPB - AGC Bank Acct.',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 74, // BU
            //     'code' => 'B-003',
            //     'name' => 'BPI-Tagbilaran Branch',
            //     'address' => '',
            //     'account_no' => '1200-0000-52',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-004',
                'name' => 'Land Bank of the Philippines',
                'address' => '',
                'account_no' => '0612-0011-11',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-005',
                'name' => 'BDO - BANKO DE ORO (CEBU)',
                'address' => '',
                'account_no' => '002958003741',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-006',
                'name' => 'LBP - MFI',
                'address' => '',
                'account_no' => '000612-1102-04',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-007',
                'name' => 'METRO BANK',
                'address' => '',
                'account_no' => '007-123-50770-0',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-008',
                'name' => 'SECURITY BANK',
                'address' => '',
                'account_no' => '0581-018750-001',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-009',
                'name' => 'FIRST CONSOLIDATED BANK',
                'address' => 'MFI - PLAZA MARCELA',
                'account_no' => '02201050029002',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-010',
                'name' => 'BPI',
                'address' => '',
                'account_no' => '1201-0133-52',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-011',
                'name' => 'BDO - PLAZA MARCELA ACCT.',
                'address' => '',
                'account_no' => '2958-00507-8',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-012',
                'name' => 'LBP (0611223986)',
                'address' => '',
                'account_no' => '0611223986',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-013',
                'name' => 'PNB',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-014',
                'name' => 'PNB (3053-7000-1962)',
                'address' => '',
                'account_no' => '3053-7000-1962',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-015',
                'name' => 'SECURITY BANK(0000-517-957-34)',
                'address' => '',
                'account_no' => '0000-517-957-34',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-016',
                'name' => 'PNB - MFI PLAZA MARCELA',
                'address' => 'MARCELA FARMS INC - PLAZA MARCELA',
                'account_no' => '305370004875',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-020',
                'name' => 'LBP - Land Bank of the Philippines-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-021',
                'name' => 'METROBANK-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 8,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-022',
                'name' => 'SECURITY-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 7,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-023',
                'name' => 'FCB-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-024',
                'name' => 'BPI - Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-025',
                'name' => 'BDO-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 2,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-026',
                'name' => 'LBP(0611223986)-Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-027',
                'name' => 'PNB - Suspense',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-028',
                'name' => 'METROBANK - Paymaya',
                'address' => '',
                'account_no' => '308-7-308-50907-5',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 74, // BU
                'code' => 'B-029',
                'name' => 'METROBANK TAGB. - PAYMAYA',
                'address' => '',
                'account_no' => '123-7-12352745-0',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 75, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 75, // BU
                'code' => 'B-001',
                'name' => 'MIC COMPOUND RF',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 75, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],

            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 76, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 76, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 77, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 77, // BU
                'code' => 'B-001',
                'name' => 'PNB PESO',
                'address' => '',
                'account_no' => '3058-7000-4353',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 77, // BU
                'code' => 'B-002',
                'name' => 'PNB DOLLAR',
                'address' => '',
                'account_no' => '419-491-5000-36',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 77, // BU
                'code' => 'B-003',
                'name' => 'PNB EURO',
                'address' => '',
                'account_no' => '419-491-5000-10',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 77, // BU
                'code' => 'B-004',
                'name' => 'BPI DOLLAR',
                'address' => '',
                'account_no' => '9474-0094-05',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 77, // BU
                'code' => 'B-005',
                'name' => 'BPI EURO',
                'address' => '',
                'account_no' => '1204-0286-79',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 77, // BU
                'code' => 'B-006',
                'name' => 'PNB - MFI DP',
                'address' => '',
                'account_no' => '305370001928',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 3,
                // 'business_unit_id' => 77, // BU
                'code' => 'B-007',
                'name' => 'Bank Of The Philippine Islands (BPI)',
                'address' => 'Marcela Farms, Inc.',
                'account_no' => '1205112606',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 78, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 78, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 79, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 79, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 80, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 80, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB Tagb.(305370001928)',
            //     'address' => 'Tagbilaran City',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 6,
                // 'business_unit_id' => 80, // BU
                'code' => 'B-002',
                'name' => 'BDO-C/O MIC',
                'address' => '',
                'account_no' => '',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 80, // BU
            //     'code' => 'B-003',
            //     'name' => 'BPI',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 80, // BU
                'code' => 'B-004',
                'name' => 'PNB - Ubay 2',
                'address' => '',
                'account_no' => '306270000961',
                'created_at' => now(),
                'updated_at' => now()
            ],

            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 81, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 81, // BU
                'code' => 'B-001',
                'name' => 'PNB (306270002952)',
                'address' => 'Tagbilaran City',
                'account_no' => '306270002952',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 81, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 82, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 82, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 83, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 83, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 3,
            //     'business_unit_id' => 83, // BU
            //     'code' => 'B-003',
            //     'name' => 'BPI',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 84, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 84, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 85, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 85, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 86, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 86, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 87, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 87, // BU
            //     'code' => 'B-001',
            //     'name' => 'PNB - MFI DP',
            //     'address' => '',
            //     'account_no' => '305370001928',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 88, // BU
            //     'code' => 'B-001',
            //     'name' => 'Advances to/fr AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 5,
            //     'business_unit_id' => 88, // BU
            //     'code' => 'B-002',
            //     'name' => 'PNB-MAIN (ASC-305870006513)',
            //     'address' => '',
            //     'account_no' => '305870006513',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 89, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 2,
            //     'business_unit_id' => 89, // BU
            //     'code' => 'B-001',
            //     'name' => 'LBP - PM',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 1,
            //     'business_unit_id' => 90, // BU
            //     'code' => 'B-000',
            //     'name' => 'Advances to/from AGC HO',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'bank_id' => 13,
            //     'business_unit_id' => 90, // BU
            //     'code' => 'B-001',
            //     'name' => 'Revolving Fund',
            //     'address' => '',
            //     'account_no' => '',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 90, // BU
                'code' => 'B-002',
                'name' => 'PNB(Ricemill Account)',
                'address' => 'ICM Tagb Branch',
                'account_no' => '3053-7000-1951',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 4,
                // 'business_unit_id' => 90, // BU
                'code' => 'B-003',
                'name' => 'METROBANK TAGBILARAN',
                'address' => '',
                'account_no' => '1237123527387',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'bank_id' => 5,
                // 'business_unit_id' => 90, // BU
                'code' => 'B-004',
                'name' => 'Philippine National Bank',
                'address' => 'Ubay, Branch',
                'account_no' => '3062 7000 4268',
                'created_at' => now(),
                'updated_at' => now()
            ],

            // 'Advances to HO', 'acronym' => 'AH',                //1 
            // 'Landbank', 'acronym' => 'LBP',                          //2 LBP
            // 'Bank of the Philippine Island', 'acronym' => 'BPI',  //3 BPI
            // 'Metrobank', 'acronym' => 'MB',                      //4 MB
            // 'Philippine National Bank', 'acronym' => 'PNB',      //5 PNB
            // 'Banko De Oro', 'acronym' => 'BDO',                  //6 BDO
            // 'First Consolidated Bank', 'acronym' => 'FCB',           //7 FCB
            // 'Security Bank', 'acronym' => 'SBC',                      //8 SBC
            // 'United Coconut Planters Bank', 'acronym' => 'UCPB',     //9 UCPB
            // 'Union Bank', 'acronym' => 'UB',                          //10 UB
            // 'Chinabank', 'acronym' => 'CB',                          // 11 CB
            // 'Asia United Bank', 'acronym' => 'AUB',                  // 12 AUB
            // 'Revolving Fund', 'acronym' => 'RF',                  // 13 Revolving Fund
            // 'SL VARIANCE', 'acronym' => 'SLV',                          // 14  Variance
            // 'Citibank', 'acronym' => 'Citi',                          // 15 Citibank
            // ' Philippine Bank of Communications', 'acronym' => 'PBCOM',                          // 16  PBCOM
            // 'Equitable- PCI', 'acronym' => 'EPCI',                             // 17  EQUITABLE-PCI
        ]);
    }
}
