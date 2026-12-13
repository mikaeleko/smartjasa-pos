<?php

namespace App\Services;

use Exception;
use GuzzleHttp\Client;
use App\Models\PaymentGateway;
use App\Models\Shop;

class PaypalService
{
    private function getAccessToken($config, $baseUrl)
    {
        try {
            $client = new Client();
            $response = $client->post($baseUrl . '/v1/oauth2/token', [
                'auth' => [$config->client_id, $config->client_secret],
                'form_params' => [
                    'grant_type' => 'client_credentials',
                ],
            ]);
            $data = json_decode($response->getBody()->getContents(), true);

            return $data['access_token'];
        } catch (Exception $e) {
            return false;
        }
    }

    public function paymentProcess($request, $config, $mode = 'test')
    {
        try {
            $baseUrl = $mode == 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';

            $accessToken = $this->getAccessToken($config, $baseUrl);
            $client = new Client();
            $token  = $request->token_id;

            $response = $client->get($baseUrl. "/v2/checkout/orders/{$token}", [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type'  => 'application/json',
                ],
            ]);
            $order = json_decode($response->getBody()->getContents(), true);
            $amount = $order['purchase_units'][0]['amount'] ?? [];

            return ($order['status'] ?? null) === 'COMPLETED'
                && ($amount['currency_code'] ?? null) === 'USD'
                && (int) round(($amount['value'] ?? 0) * 100) === (int) round($request->paid_amount * 100);
        } catch (Exception $e) {
            return false;
        }
    }
}
