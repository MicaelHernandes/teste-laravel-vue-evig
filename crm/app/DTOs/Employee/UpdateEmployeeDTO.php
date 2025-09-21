<?php

namespace App\DTOs\Employee;

class UpdateEmployeeDTO
{
    public function __construct(
        public string $name,
        public string $phone,
        public string$email,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            phone: $data['phone'],
            email: $data['email'],
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
        ];
    }
}
