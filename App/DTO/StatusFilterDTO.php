<?php
declare(strict_types=1);

namespace App\DTO;

class StatusFilterDTO
{
    public function __construct(
        public readonly string $dateFrom,
        public readonly string $dateTo,
        public readonly int $page = 0,
        public readonly int $limit = 100
    ) {}

    public static function fromArray(array $data): self
    {
        $dateFromInput = $data['date_from'] ?? date('Y-m-d', strtotime('-30 days'));
        $dateToInput   = $data['date_to']   ?? date('Y-m-d');

        // Append time if not provided
        $dateFrom = str_contains($dateFromInput, ':') ? $dateFromInput : $dateFromInput . ' 00:00:00';
        $dateTo   = str_contains($dateToInput, ':')   ? $dateToInput   : $dateToInput . ' 23:59:59';

        $page  = max(0, (int)($data['page'] ?? 0));
        $limit = min(500, max(1, (int)($data['limit'] ?? 100)));

        return new self(
            dateFrom: $dateFrom,
            dateTo: $dateTo,
            page: $page,
            limit: $limit
        );
    }

    public function toArray(): array
    {
        return [
            'date_from' => $this->dateFrom,
            'date_to'   => $this->dateTo,
            'page'      => $this->page,
            'limit'     => $this->limit
        ];
    }
}
