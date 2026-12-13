<?php

namespace Database\Seeders;

use App\Models\PaymentGateway;
use Illuminate\Database\Seeder;

class PaymentGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentGateway::truncate();

        $gateways = [
            'stripe'    => ['Stripe',    ['secret_key' => 'xxx', 'published_key' => 'xxx']],
            'paypal'    => ['PayPal',    ['client_id' => 'xxx', 'client_secret' => 'xxx']],
            'razorpay'  => ['Razorpay',  ['key' => 'xxx', 'secret' => 'xxx']],
            'paystack'  => ['Paystack',  ['public_key' => 'xxx', 'secret_key' => 'xxx', 'machant_email' => '']],
            'orangepay' => ['OrangePay', ['client_id' => 'xxx', 'client_secret' => 'xxx', 'merchant_code' => 'xxx']],
            'payfast'   => ['PayFast',   ['merchant_id' => 'xxx', 'merchant_key' => 'xxx']],
        ];

        $paymentMethods = [];

        foreach ($gateways as $name => [$title, $config]) {
            $paymentMethods[] = [
                'title'     => $title,
                'name'      => $name,
                'config'    => json_encode($config),
                'mode'      => 'test',
                'alias'     => $name,
                'is_active' => true,
            ];
        }

        PaymentGateway::insert($paymentMethods);
    }
}