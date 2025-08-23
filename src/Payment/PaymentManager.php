<?php

namespace KevinKopf\FinikKgPaymentBundle\Payment;

use GuzzleHttp\Client;
use KevinKopf\FinikKgPaymentBundle\Exception\FailedToLoadPrivateKeyException;
use KevinKopf\FinikKgPaymentBundle\Exception\ForbiddenException;
use KevinKopf\FinikKgPaymentBundle\Exception\InvalidAmountException;
use KevinKopf\FinikKgPaymentBundle\Exception\InvalidSignatureException;
use KevinKopf\FinikKgPaymentBundle\Exception\InvalidTimestampException;
use KevinKopf\FinikKgPaymentBundle\Exception\SigningFailedException;
use KevinKopf\FinikKgPaymentBundle\Exception\UnknownErrorException;

class PaymentManager
{
    private Client $client;
    private string $host;

    public function __construct(
        string $baseUrl,
        private string $redirectUrl,
        private string $apiKey,
        private string $privateKey,
        private string $privateKeyPassphrase,
        private string $accountId,
        private string $merchantCode,
    )
    {
        $this->host = parse_url($baseUrl, PHP_URL_HOST);;
        $this->client = new Client([
            'base_uri' => $baseUrl,
            'timeout' => 3.0,
        ]);
    }

    public function authorize(Payment $payment): string
    {
        $requestData = [
            'httpMethod' => 'post',
            'path' => '/v1/payment',
            'headers' => [
                'Host' => $this->host,
                'x-api-key' => $this->apiKey,
                'x-api-timestamp' => time(),
            ],
            'body' => json_encode([
                'amount' => $payment->getAmount(),
                'CardType' => 'FINIK_QR',
                'PaymentId' => $payment->getPaymentId(),
                'RedirectUrl' => $this->redirectUrl,
                'Data' => [
                    'accountId' => $this->accountId,
                    'merchantCategoryCode' => $this->merchantCode,
                    'name_en' => 'your-qr-name',
                ]
            ]),
        ];
        $signingString = json_encode($requestData);
        $signature = '';
        $privateKeyResource = openssl_pkey_get_private($this->privateKey, $this->privateKeyPassphrase);
        if ($privateKeyResource === false) {
            throw new FailedToLoadPrivateKeyException();
        }
        if (!openssl_sign($signingString, $signature, $privateKeyResource, OPENSSL_ALGO_SHA256)) {
            throw new SigningFailedException();
        }
        $requestData['headers']['signature'] = base64_encode($signature);
        $requestData['headers']['content-type'] = 'application/json';

        $response = $this->client->post(
            uri: $requestData['path'],
            options: [
                'headers' => $requestData['headers'],
                'body' => $requestData['body'],
            ]
        );

        if ($response->getStatusCode() === 302) {
            return $response->getHeaderLine('Location');
        } else if ($response->getStatusCode() === 201) {
            $contents = json_decode($response->getBody()->getContents(), true);

            if ($contents['statusCode'] === 400 && $contents['ErrorMessage'] === 'A valid UNIX timestamp must be provided in the header') {
                throw new InvalidTimestampException();
            } else if ($contents['statusCode'] === 400 && $contents['ErrorMessage'] === 'An invalid amount is provided. Amount must be greater than 0.') {
                throw new InvalidAmountException();
            } else if ($contents['statusCode'] === 401) {
                throw new InvalidSignatureException();
            } else if ($contents['statusCode'] === 403) {
                throw new ForbiddenException();
            }
        }

        throw new UnknownErrorException();
    }
}
