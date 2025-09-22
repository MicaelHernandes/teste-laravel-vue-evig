<?php

namespace App\DTOs\Employee;

class CreateEmployeeDTO
{
    public string $name;
    public string $phone;
    public string $email;
    public string $company_id;

    public function __construct(array $data)
    {
        $this->name = $data['name'] ?? null;
        $this->phone = $data['phone'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->company_id = $data['company_id'] ?? null;
    }
}
