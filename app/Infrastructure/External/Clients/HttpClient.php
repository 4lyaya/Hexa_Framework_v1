<?php

declare(strict_types=1);

namespace Hexa\App\Infrastructure\External\Clients;

/**
 * HttpClient — thin cURL wrapper for calling external APIs.
 *
 * Usage:
 *   $client = new HttpClient('https://api.stripe.com');
 *   $response = $client->post('/v1/charges', $data, ['Authorization: Bearer sk_xxx']);
 */
final class HttpClient
{
    public function __construct(
        private readonly string $baseUrl = '',
        private readonly int    $timeout = 30,
    ) {}

    public function get(string $path, array $headers = []): array
    {
        return $this->request('GET', $path, [], $headers);
    }

    public function post(string $path, array $body = [], array $headers = []): array
    {
        return $this->request('POST', $path, $body, $headers);
    }

    private function request(string $method, string $path, array $body, array $headers): array
    {
        $url = $this->baseUrl . $path;
        $ch  = curl_init($url);

        $defaultHeaders = ['Content-Type: application/json', 'Accept: application/json'];
        $allHeaders = array_merge($defaultHeaders, $headers);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_HTTPHEADER     => $allHeaders,
            CURLOPT_CUSTOMREQUEST  => $method,
        ]);

        if ($method !== 'GET' && !empty($body)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }

        $raw  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($err) {
            throw new \RuntimeException("HTTP request to [{$url}] failed: {$err}");
        }

        return [
            'status' => $code,
            'body'   => json_decode($raw, true) ?? [],
            'raw'    => $raw,
        ];
    }
}
