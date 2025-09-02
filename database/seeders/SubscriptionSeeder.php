<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subscription;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

         $data = [
        [
            'transaction_id' => 'TransId685e38308c460210329938',
            'amount' => 387.63,
            'payment_type' => 'NETBANKING',
            'transaction_status' => 'COMPLETED',
        ],
        [
            'transaction_id' => 'TransId682c1b7996c2e700861737',
            'amount' => 2608.98,
            'payment_type' => 'NETBANKING',
            'transaction_status' => 'COMPLETED',
        ],


        [
        'transaction_id' => 'TransId001',
        'amount' => 387.63,
        'payment_type' => 'NETBANKING',
        'transaction_status' => 'COMPLETED',
    ],
    [
        'transaction_id' => 'TransId002',
        'amount' => 1456.22,
        'payment_type' => 'UPI',
        'transaction_status' => 'FAILED',
    ],
    [
        'transaction_id' => 'TransId003',
        'amount' => 720.00,
        'payment_type' => 'CREDITCARD',
        'transaction_status' => 'COMPLETED',
    ],
    [
        'transaction_id' => 'TransId004',
        'amount' => 1000.00,
        'payment_type' => 'NETBANKING',
        'transaction_status' => 'PENDING',
    ],
    [
        'transaction_id' => 'TransId005',
        'amount' => 1191.56,
        'payment_type' => 'NETBANKING',
        'transaction_status' => 'COMPLETED',
    ],
    [
        'transaction_id' => 'TransId006',
        'amount' => 880.75,
        'payment_type' => 'UPI',
        'transaction_status' => 'COMPLETED',
    ],
    [
        'transaction_id' => 'TransId007',
        'amount' => 45.00,
        'payment_type' => 'DEBITCARD',
        'transaction_status' => 'FAILED',
    ],
    [
        'transaction_id' => 'TransId008',
        'amount' => 1999.99,
        'payment_type' => 'NETBANKING',
        'transaction_status' => 'COMPLETED',
    ],
    [
        'transaction_id' => 'TransId009',
        'amount' => 1.18,
        'payment_type' => 'NETBANKING',
        'transaction_status' => 'COMPLETED',
    ],
    [
        'transaction_id' => 'TransId010',
        'amount' => 675.00,
        'payment_type' => 'UPI',
        'transaction_status' => 'PENDING',
    ],
    [
        'transaction_id' => 'TransId011',
        'amount' => 1300.50,
        'payment_type' => 'NETBANKING',
        'transaction_status' => 'COMPLETED',
    ],
    [
        'transaction_id' => 'TransId012',
        'amount' => 145.00,
        'payment_type' => 'CREDITCARD',
        'transaction_status' => 'FAILED',
    ],


    ];

      foreach ($data as $item) {
        Subscription::create($item);
    }

    }
}
