<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class BankAccountBankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $assignments = [
            [
                'bank_account_id' => 1, //B-000 Advances
                'business_unit_ids' => [3,4,5,6,7,8,9,12,15,29,32,34,44,45,46,47,48,49,50,51,52,53,54,55,56,57,58,59,66,67,68,70,71,72,73,75,76,77,78,79,80,81,82,83,84,85,86,87,89,90],
            ],
            [
                'bank_account_id' => 2, //B-001 Advances
                'business_unit_ids' => [1,14,35,63,69,88],
            ],
            [
                'bank_account_id' => 3,
                'business_unit_ids' => [2],
            ],
            [
                'bank_account_id' => 4,
                'business_unit_ids' => [2],
            ],
            [
                'bank_account_id' => 5,
                'business_unit_ids' => [3,4,7,49],
            ],
            [
                'bank_account_id' => 6,
                'business_unit_ids' => [3,7,8,49,50,54,75,81],
            ],
             [
                'bank_account_id' => 7,
                'business_unit_ids' => [4,5,64,65,74],
            ],
             [
                'bank_account_id' => 8,
                'business_unit_ids' => [5],
            ],
             [
                'bank_account_id' => 9,
                'business_unit_ids' => [6],
            ],
             [
                'bank_account_id' => 10,
                'business_unit_ids' => [6,47],
            ],
             [
                'bank_account_id' => 11,
                'business_unit_ids' => [6],
            ],
            [
                'bank_account_id' => 12,
                'business_unit_ids' => [6],
            ],
            [
                'bank_account_id' => 13,
                'business_unit_ids' => [7,56,59,80,83],
            ],
            [
                'bank_account_id' => 14,
                'business_unit_ids' => [8],
            ],
            [
                'bank_account_id' => 15,
                'business_unit_ids' => [9,44,45,46,47,48,51,52,53,58,59,71,76,78,79,80,82,83,84,85,86,87],
            ],
            [
                'bank_account_id' => 16,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 17,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 18,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 19,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 20,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 21,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 22,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 23,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 24,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 25,
                'business_unit_ids' => [11],
            ],
            [
                'bank_account_id' => 26,
                'business_unit_ids' => [12,66,67,68,70,72,73,89],
            ],
            [
                'bank_account_id' => 27,
                'business_unit_ids' => [13],
            ],
            [
                'bank_account_id' => 28,
                'business_unit_ids' => [13],
            ],
            [
                'bank_account_id' => 29,
                'business_unit_ids' => [13],
            ],
            [
                'bank_account_id' => 30,
                'business_unit_ids' => [13],
            ],
            [
                'bank_account_id' => 31,
                'business_unit_ids' => [13],
            ],
            [
                'bank_account_id' => 32,
                'business_unit_ids' => [13],
            ],
            [
                'bank_account_id' => 33,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 34,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 35,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 36,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 37,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 38,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 39,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 40,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 41,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 42,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 43,
                'business_unit_ids' => [15],
            ],
 [
                'bank_account_id' => 44,
                'business_unit_ids' => [15],
            ],
 [
                'bank_account_id' => 45,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 46,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 47,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 48,
                'business_unit_ids' => [15],
            ],
             [
                'bank_account_id' => 49,
                'business_unit_ids' => [15],
            ],
            [
                'bank_account_id' => 50,
                'business_unit_ids' => [16],
            ],
            [
                'bank_account_id' => 51,
                'business_unit_ids' => [16],
            ],
            [
                'bank_account_id' => 52,
                'business_unit_ids' => [16],
            ],
            [
                'bank_account_id' => 53,
                'business_unit_ids' => [16],
            ],
            [
                'bank_account_id' => 54,
                'business_unit_ids' => [16],
            ],
            [
                'bank_account_id' => 55,
                'business_unit_ids' => [16],
            ],
            [
                'bank_account_id' => 56,
                'business_unit_ids' => [16],
            ],
            [
                'bank_account_id' => 57,
                'business_unit_ids' => [17],
            ],
             [
                'bank_account_id' => 58,
                'business_unit_ids' => [17],
            ],
             [
                'bank_account_id' => 59,
                'business_unit_ids' => [17],
            ],
 [
                'bank_account_id' => 60,
                'business_unit_ids' => [17],
            ],
 [
                'bank_account_id' => 61,
                'business_unit_ids' => [17],
            ],
 [
                'bank_account_id' => 62,
                'business_unit_ids' => [17],
            ],
 [
                'bank_account_id' => 63,
                'business_unit_ids' => [18],
            ],
 [
                'bank_account_id' => 64,
                'business_unit_ids' => [18],
            ],
            [
                'bank_account_id' => 65,
                'business_unit_ids' => [19],
            ],
            [
                'bank_account_id' => 66,
                'business_unit_ids' => [19,20,21],
            ],
            [
                'bank_account_id' => 67,
                'business_unit_ids' => [20],
            ],
            [
                'bank_account_id' => 68,
                'business_unit_ids' => [20,26],
            ],
            [
                'bank_account_id' => 69,
                'business_unit_ids' => [21],
            ],
            [
                'bank_account_id' => 70,
                'business_unit_ids' => [21],
            ],
            [
                'bank_account_id' => 71,
                'business_unit_ids' => [22],
            ],
            [
                'bank_account_id' => 72,
                'business_unit_ids' => [22],
            ],
            [
                'bank_account_id' => 73,
                'business_unit_ids' => [22],
            ],
            [
                'bank_account_id' => 74,
                'business_unit_ids' => [23],
            ],
             [
                'bank_account_id' => 75,
                'business_unit_ids' => [23],
            ],
             [
                'bank_account_id' => 76,
                'business_unit_ids' => [24],
            ],
            [
                'bank_account_id' => 77,
                'business_unit_ids' => [24,38,39],
            ],
            [
                'bank_account_id' => 78,
                'business_unit_ids' => [24],
            ],
             [
                'bank_account_id' => 79,
                'business_unit_ids' => [25], 
            ],
             [
                'bank_account_id' => 80,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 81,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 82,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 83,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 84,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 85,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 86,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 87,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 88,
                'business_unit_ids' => [25], 
            ],
            [
                'bank_account_id' => 89,
                'business_unit_ids' => [25], 
            ],
            [
                'bank_account_id' => 90,
                'business_unit_ids' => [25], 
            ],
             [
                'bank_account_id' => 91,
                'business_unit_ids' => [25], 
            ],
             [
                'bank_account_id' => 92,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 93,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 94,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 95,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 96,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 97,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 98,
                'business_unit_ids' => [25], 
            ],
 [
                'bank_account_id' => 99,
                'business_unit_ids' => [26], 
            ],
             [
                'bank_account_id' => 100,
                'business_unit_ids' => [26], 
            ],
            [
                'bank_account_id' => 101,
                'business_unit_ids' => [27], 
            ],
             [
                'bank_account_id' => 102,
                'business_unit_ids' => [27], 
            ],
             [
                'bank_account_id' => 103,
                'business_unit_ids' => [27], 
            ],
             [
                'bank_account_id' => 104,
                'business_unit_ids' => [28], 
            ],
             [
                'bank_account_id' => 105,
                'business_unit_ids' => [29,90], 
            ],
             [
                'bank_account_id' => 106,
                'business_unit_ids' => [29], 
            ],
             [
                'bank_account_id' => 107,
                'business_unit_ids' => [30], 
            ],
             [
                'bank_account_id' => 108,
                'business_unit_ids' => [30], 
            ],
             [
                'bank_account_id' => 109,
                'business_unit_ids' => [30], 
            ],
             [
                'bank_account_id' => 110,
                'business_unit_ids' => [30], 
            ],
             [
                'bank_account_id' => 111,
                'business_unit_ids' => [31], 
            ],
             [
                'bank_account_id' => 112,
                'business_unit_ids' => [31], 
            ],
             [
                'bank_account_id' => 113,
                'business_unit_ids' => [31], 
            ],
             [
                'bank_account_id' => 114,
                'business_unit_ids' => [31], 
            ],
             [
                'bank_account_id' => 115,
                'business_unit_ids' => [31], 
            ],
             [
                'bank_account_id' => 116,
                'business_unit_ids' => [31], 
            ],
            [
                'bank_account_id' => 117,
                'business_unit_ids' => [32], 
            ],
            [
                'bank_account_id' => 118,
                'business_unit_ids' => [32], 
            ],
            [
                'bank_account_id' => 119,
                'business_unit_ids' => [32], 
            ],
            [
                'bank_account_id' => 120,
                'business_unit_ids' => [32], 
            ],
            [
                'bank_account_id' => 121,
                'business_unit_ids' => [32], 
            ],
            [
                'bank_account_id' => 122,
                'business_unit_ids' => [33], 
            ],
            [
                'bank_account_id' => 123,
                'business_unit_ids' => [33], 
            ],
            [
                'bank_account_id' => 124,
                'business_unit_ids' => [33], 
            ],
            [
                'bank_account_id' => 125,
                'business_unit_ids' => [33], 
            ],
            [
                'bank_account_id' => 126,
                'business_unit_ids' => [33], 
            ],
            [
                'bank_account_id' => 127,
                'business_unit_ids' => [34], 
            ],
            [
                'bank_account_id' => 128,
                'business_unit_ids' => [34], 
            ],
            [
                'bank_account_id' => 129,
                'business_unit_ids' => [34], 
            ],
            [
                'bank_account_id' => 130,
                'business_unit_ids' => [34], 
            ],
            [
                'bank_account_id' => 131,
                'business_unit_ids' => [35,88], 
            ],
            [
                'bank_account_id' => 132,
                'business_unit_ids' => [36], 
            ],
             [
                'bank_account_id' => 133,
                'business_unit_ids' => [36], 
            ],
             [
                'bank_account_id' => 134,
                'business_unit_ids' => [36,37], 
            ],
             [
                'bank_account_id' => 135,
                'business_unit_ids' => [36,37], 
            ],
             [
                'bank_account_id' => 136,
                'business_unit_ids' => [37], 
            ],
             [
                'bank_account_id' => 137,
                'business_unit_ids' => [37], 
            ],
             [
                'bank_account_id' => 138,
                'business_unit_ids' => [38], 
            ],
            [
                'bank_account_id' => 139,
                'business_unit_ids' => [39], 
            ],
            [
                'bank_account_id' => 140,
                'business_unit_ids' => [40], 
            ],
            [
                'bank_account_id' => 141,
                'business_unit_ids' => [40], 
            ],
            [
                'bank_account_id' => 142,
                'business_unit_ids' => [40], 
            ],
            [
                'bank_account_id' => 143,
                'business_unit_ids' => [40], 
            ],
[
                'bank_account_id' => 144,
                'business_unit_ids' => [40], 
            ],
[
                'bank_account_id' => 145,
                'business_unit_ids' => [40], 
            ],
[
                'bank_account_id' => 146,
                'business_unit_ids' => [40], 
            ],
[
                'bank_account_id' => 147,
                'business_unit_ids' => [40], 
            ],
[
                'bank_account_id' => 148,
                'business_unit_ids' => [40], 
            ],
[
                'bank_account_id' => 149,
                'business_unit_ids' => [40], 
            ],
[
                'bank_account_id' => 150,
                'business_unit_ids' => [40], 
            ],
            [
                'bank_account_id' => 151,
                'business_unit_ids' => [40], 
            ],
            [
                'bank_account_id' => 152,
                'business_unit_ids' => [40], 
            ],
            [
                'bank_account_id' => 153,
                'business_unit_ids' => [40], 
            ],
            [
                'bank_account_id' => 154,
                'business_unit_ids' => [40], 
            ],
            [
                'bank_account_id' => 155,
                'business_unit_ids' => [40], 
            ],
[
                'bank_account_id' => 156,
                'business_unit_ids' => [40], 
            ],
            [
                'bank_account_id' => 157,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 158,
                'business_unit_ids' => [41, 42,43], 
            ],
            [
                'bank_account_id' => 159,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 160,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 161,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 162,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 163,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 164,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 165,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 166,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 167,
                'business_unit_ids' => [41,42,43], 
            ],
            [
                'bank_account_id' => 168,
                'business_unit_ids' => [41,42], 
            ],
            [
                'bank_account_id' => 169,
                'business_unit_ids' => [50], 
            ],
            [
                'bank_account_id' => 170,
                'business_unit_ids' => [54], 
            ],
            [
                'bank_account_id' => 171,
                'business_unit_ids' => [55,56,57], 
            ],
            [
                'bank_account_id' => 172,
                'business_unit_ids' => [60], 
            ],
            [
                'bank_account_id' => 173,
                'business_unit_ids' => [60], 
            ],
            [
                'bank_account_id' => 174,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 175,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 176,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 177,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 178,
                'business_unit_ids' => [60], 
            ],
            [
                'bank_account_id' => 179,
                'business_unit_ids' => [60], 
            ],
            [
                'bank_account_id' => 180,
                'business_unit_ids' => [60], 
            ],
             [
                'bank_account_id' => 181,
                'business_unit_ids' => [60], 
            ],
 [
                'bank_account_id' => 182,
                'business_unit_ids' => [60], 
            ],
 [
                'bank_account_id' => 183,
                'business_unit_ids' => [60], 
            ],
 [
                'bank_account_id' => 184,
                'business_unit_ids' => [60], 
            ],
 [
                'bank_account_id' => 185,
                'business_unit_ids' => [60], 
            ],
 [
                'bank_account_id' => 186,
                'business_unit_ids' => [60], 
            ],
 [
                'bank_account_id' => 187,
                'business_unit_ids' => [60], 
            ],
 [
                'bank_account_id' => 188,
                'business_unit_ids' => [60], 
            ],
             [
                'bank_account_id' => 189,
                'business_unit_ids' => [60], 
            ],
             [
                'bank_account_id' => 190,
                'business_unit_ids' => [60], 
            ],
            [
                'bank_account_id' => 191,
                'business_unit_ids' => [60], 
            ],
            [
                'bank_account_id' => 192,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 193,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 194,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 195,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 196,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 197,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 198,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 199,
                'business_unit_ids' => [60], 
            ],
[
                'bank_account_id' => 200,
                'business_unit_ids' => [60], 
            ],
            [
                'bank_account_id' => 201,
                'business_unit_ids' => [60], 
            ],
            [
                'bank_account_id' => 202,
                'business_unit_ids' => [60], 
            ],
            [
                'bank_account_id' => 203,
                'business_unit_ids' => [61], 
            ],
            [
                'bank_account_id' => 204,
                'business_unit_ids' => [61,62], 
            ],
            [
                'bank_account_id' => 205,
                'business_unit_ids' => [61], 
            ],
            [
                'bank_account_id' => 206,
                'business_unit_ids' => [61,62], 
            ],
            [
                'bank_account_id' => 207,
                'business_unit_ids' => [61,62], 
            ],
            [
                'bank_account_id' => 208,
                'business_unit_ids' => [61,62], 
            ],
            [
                'bank_account_id' => 209,
                'business_unit_ids' => [61,62], 
            ],
            [
                'bank_account_id' => 210,
                'business_unit_ids' => [61,62], 
            ],
            [
                'bank_account_id' => 211,
                'business_unit_ids' => [61], 
            ],
            [
                'bank_account_id' => 212,
                'business_unit_ids' => [62], 
            ],
            [
                'bank_account_id' => 213,
                'business_unit_ids' => [62], 
            ],
            [
                'bank_account_id' => 214,
                'business_unit_ids' => [62], 
            ],
            [
                'bank_account_id' => 215,
                'business_unit_ids' => [63], 
            ],
            [
                'bank_account_id' => 216,
                'business_unit_ids' => [63], 
            ],
            [
                'bank_account_id' => 217,
                'business_unit_ids' => [64], 
            ],
             [
                'bank_account_id' => 218,
                'business_unit_ids' => [64], 
            ],
             [
                'bank_account_id' => 219,
                'business_unit_ids' => [64], 
            ],
[
                'bank_account_id' => 220,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 221,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 222,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 223,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 224,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 225,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 226,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 227,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 228,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 229,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 230,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 231,
                'business_unit_ids' => [64], 
            ],
            [
                'bank_account_id' => 232,
                'business_unit_ids' => [65], 
            ],
            [
                'bank_account_id' => 233,
                'business_unit_ids' => [65,74], 
            ],
            [
                'bank_account_id' => 234,
                'business_unit_ids' => [65], 
            ],
            [
                'bank_account_id' => 235,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 236,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 237,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 238,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 239,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 240,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 241,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 242,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 243,
                'business_unit_ids' => [65], 
            ],
            [
                'bank_account_id' => 244,
                'business_unit_ids' => [65], 
            ],
            [
                'bank_account_id' => 245,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 246,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 247,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 248,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 249,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 250,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 251,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 252,
                'business_unit_ids' => [65], 
            ],
            [
                'bank_account_id' => 253,
                'business_unit_ids' => [65], 
            ],
            [
                'bank_account_id' => 254,
                'business_unit_ids' => [65], 
            ],
            [
                'bank_account_id' => 255,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 256,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 257,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 258,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 259,
                'business_unit_ids' => [65], 
            ],
[
                'bank_account_id' => 260,
                'business_unit_ids' => [65], 
            ],
            [
                'bank_account_id' => 261,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 262,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 263,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 264,
                'business_unit_ids' => [74], 
            ],
[
                'bank_account_id' => 265,
                'business_unit_ids' => [74], 
            ],
[
                'bank_account_id' => 266,
                'business_unit_ids' => [74], 
            ],
[
                'bank_account_id' => 267,
                'business_unit_ids' => [74], 
            ],
[
                'bank_account_id' => 268,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 269,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 270,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 271,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 272,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 273,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 274,
                'business_unit_ids' => [74], 
            ],
[
                'bank_account_id' => 275,
                'business_unit_ids' => [74], 
            ],
[
                'bank_account_id' => 276,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 277,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 278,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 279,
                'business_unit_ids' => [74], 
            ],
            [
                'bank_account_id' => 280,
                'business_unit_ids' => [74], 
            ],
             [
                'bank_account_id' => 281,
                'business_unit_ids' => [74], 
            ],
             [
                'bank_account_id' => 282,
                'business_unit_ids' => [74], 
            ],
             [
                'bank_account_id' => 283,
                'business_unit_ids' => [74], 
            ],
             [
                'bank_account_id' => 284,
                'business_unit_ids' => [74], 
            ],
             [
                'bank_account_id' => 285,
                'business_unit_ids' => [75], 
            ],
             [
                'bank_account_id' => 286,
                'business_unit_ids' => [77], 
            ],
             [
                'bank_account_id' => 287,
                'business_unit_ids' => [77], 
            ],
             [
                'bank_account_id' => 288,
                'business_unit_ids' => [77], 
            ],
             [
                'bank_account_id' => 289,
                'business_unit_ids' => [77], 
            ],
             [
                'bank_account_id' => 290,
                'business_unit_ids' => [77], 
            ],
             [
                'bank_account_id' => 291,
                'business_unit_ids' => [77], 
            ],
             [
                'bank_account_id' => 292,
                'business_unit_ids' => [77], 
            ],
            [
                'bank_account_id' => 293,
                'business_unit_ids' => [80], 
            ],
             [
                'bank_account_id' => 294,
                'business_unit_ids' => [80], 
            ],
             [
                'bank_account_id' => 295,
                'business_unit_ids' => [81], 
            ],
            [
                'bank_account_id' => 296,
                'business_unit_ids' => [90], 
            ],
             [
                'bank_account_id' => 297,
                'business_unit_ids' => [90], 
            ],
             [
                'bank_account_id' => 298,
                'business_unit_ids' => [90], 
            ],
            
        ];

        foreach ($assignments as $assignment) {
            $bankAccount = BankAccount::find($assignment['bank_account_id']);

            if (!$bankAccount) {
                Log::info($assignment['bank_account_id']);
                continue;
            }

            $bankAccount->businessUnits()->syncWithoutDetaching(
                $assignment['business_unit_ids']
            );
        }
    }
}
