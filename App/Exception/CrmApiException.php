<?php
declare(strict_types=1);

namespace App\Exception;

class CrmApiException extends \Exception
{
    private int $httpCode;

    public function __construct(string $message, int $httpCode = 500, ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->httpCode = $httpCode;
    }

    public function getHttpCode(): int
    {
        return $this->httpCode;
    }
}
