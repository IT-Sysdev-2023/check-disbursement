<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Bank::insert([
            ['name' => 'Advances to HO', 'acronym' => 'AH', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now() , 'id' => 1], //1 
            ['name' => 'Landbank', 'acronym' => 'LBP', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 2], //2 LBP
            ['name' => 'Bank of the Philippine Island', 'acronym' => 'BPI', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 3], //3 BPI
            ['name' => 'Metrobank', 'acronym' => 'MB', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now() , 'id' => 4], //4 MB
            ['name' => 'Philippine National Bank', 'acronym' => 'PNB', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 5], //5 PNB
            ['name' => 'Banko De Oro', 'acronym' => 'BDO', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 6], //6 BDO
            ['name' => 'First Consolidated Bank', 'acronym' => 'FCB', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 7], //7 FCB
            ['name' => 'Security Bank', 'acronym' => 'SBC', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 8], //8 SBC
            ['name' => 'United Coconut Planters Bank', 'acronym' => 'UCPB', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 9], //9 UCPB
            ['name' => 'Union Bank', 'acronym' => 'UB', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 10], //10 UB
            ['name' => 'Chinabank', 'acronym' => 'CB', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 11], // 11 CB
            ['name' => 'Asia United Bank', 'acronym' => 'AUB', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 12], // 12 AUB
            ['name' => 'Revolving Fund', 'acronym' => 'RF', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 13], // 13 Revolving Fund
            ['name' => 'SL Variance', 'acronym' => 'SLV', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 14], // 14  Variance
            ['name' => 'Citibank', 'acronym' => 'Citi', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 15], // 15  Citibank
            ['name' => 'Philippine Bank of Communication', 'acronym' => 'PBCOM', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 16], // 16  PBCOM
            ['name' => 'Equitable PCI Bank', 'acronym' => 'EPCI', 'caused_by' => 1, 'created_at' => now(), 'updated_at' => now(), 'id' => 17], // 17  EQUITABLE-PCI
        ]);
    }
}
