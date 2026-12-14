<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class DarajaService
{
    public function stkPush(string $phoneNumber, float|int $amount, string $accountReference, string $description, ?string $callbackToken = null): array
    {
        $config = config('services.daraja');

        $missing = collect([
            'consumer_key' => 'DARAJA_CONSUMER_KEY',
            'consumer_secret' => 'DARAJA_CONSUMER_SECRET',
            'shortcode' => 'DARAJA_SHORTCODE',
            'passkey' => 'DARAJA_PASSKEY',
            'callback_url' => 'DARAJA_CALLBACK_URL',
        ])->filter(fn ($envName, $configKey) => empty($config[$configKey]))->values();

        if ($missing->isNotEmpty()) {
            throw new RuntimeException('Missing Daraja environment settings: ' . $missing->implode(', '));
        }

        $token = Http::withBasicAuth($config['consumer_key'], $config['consumer_secret'])
            ->acceptJson()
            ->get($config['base_url'] . '/oauth/v1/generate?grant_type=client_credentials')
            ->throw()
            ->json('access_token');

        if (!$token) {
            throw new RuntimeException('Daraja did not return an access token.');
        }

        $timestamp = now()->format('YmdHis');
        $password = base64_encode($config['shortcode'] . $config['passkey'] . $timestamp);

        $callbackUrl = $config['callback_url'];
        if ($callbackToken !== null) {
            $callbackUrl .= (str_contains($callbackUrl, '?') ? '&' : '?') . http_build_query(['token' => $callbackToken]);
        }

        return Http::withToken($token)
            ->acceptJson()
            ->post($config['base_url'] . '/mpesa/stkpush/v1/processrequest', [
                'BusinessShortCode' => $config['shortcode'],
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => max(1, (int) round($amount)),
                'PartyA' => $this->formatPhoneNumber($phoneNumber),
                'PartyB' => $config['shortcode'],
                'PhoneNumber' => $this->formatPhoneNumber($phoneNumber),
                'CallBackURL' => $callbackUrl,
                'AccountReference' => $accountReference,
                'TransactionDesc' => $description,
            ])
            ->throw()
            ->json();
    }

    private function formatPhoneNumber(string $phoneNumber): string
    {
        $phoneNumber = preg_replace('/\D+/', '', $phoneNumber);

        if (str_starts_with($phoneNumber, '0')) {
            return '254' . substr($phoneNumber, 1);
        }

        if (str_starts_with($phoneNumber, '7') || str_starts_with($phoneNumber, '1')) {
            return '254' . $phoneNumber;
        }

        return $phoneNumber;
    }
}
