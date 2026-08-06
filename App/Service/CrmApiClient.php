<?php
declare(strict_types=1);

namespace App\Service;

use App\DTO\LeadDTO;
use App\DTO\StatusFilterDTO;
use App\Exception\CrmApiException;

class CrmApiClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $token,
        private readonly int $timeoutSeconds = 10
    ) {}

    public function addLead(LeadDTO $lead): array
    {
        return $this->request('addlead', $lead->toArray());
    }

    public function getStatuses(StatusFilterDTO $filter): array
    {
        return $this->request('getstatuses', $filter->toArray());
    }

    private function request(string $endpoint, array $payload): array
    {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/');

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => $this->timeoutSeconds,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'token: ' . $this->token
            ]
        ]);

        $response = curl_exec($ch);
        $error    = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($error) {
            throw new CrmApiException("cURL Network Error: {$error}", 502);
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            throw new CrmApiException("CRM API returned HTTP status {$httpCode}", $httpCode);
        }

        $decoded = json_decode((string) $response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new CrmApiException("Invalid JSON response from CRM API", 502);
        }

        return $decoded;
    }
}
