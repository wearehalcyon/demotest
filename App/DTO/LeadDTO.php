<?php
declare(strict_types=1);

namespace App\DTO;

class LeadDTO
{
    public function __construct(
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly string $phone,
        public readonly string $email,
        public readonly string $ip,
        public readonly string $landingUrl,
        public readonly int $boxId = 28,
        public readonly int $offerId = 5,
        public readonly string $countryCode = 'GB',
        public readonly string $language = 'en',
        public readonly string $password = 'qwerty12'
    ) {}

    public static function fromArray(array $data, string $ip, string $landingUrl): self
    {
        $firstName = trim($data['firstName'] ?? '');
        $lastName  = trim($data['lastName'] ?? '');
        $phone     = trim($data['phone'] ?? '');
        $email     = trim($data['email'] ?? '');

        if ($firstName === '') {
            throw new \InvalidArgumentException('First name is required.');
        }

        if ($lastName === '') {
            throw new \InvalidArgumentException('Last name is required.');
        }

        if ($phone === '') {
            throw new \InvalidArgumentException('Phone number is required.');
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('A valid email address is required.');
        }

        return new self(
            firstName: $firstName,
            lastName: $lastName,
            phone: $phone,
            email: $email,
            ip: $ip,
            landingUrl: $landingUrl
        );
    }

    public function toArray(): array
    {
        return [
            'firstName'   => $this->firstName,
            'lastName'    => $this->lastName,
            'phone'       => $this->phone,
            'email'       => $this->email,
            'box_id'      => $this->boxId,
            'offer_id'    => $this->offerId,
            'countryCode' => $this->countryCode,
            'language'    => $this->language,
            'password'    => $this->password,
            'ip'          => $this->ip,
            'landingUrl'  => $this->landingUrl
        ];
    }
}
