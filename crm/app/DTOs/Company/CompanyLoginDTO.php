<?php

namespace App\DTOs\Company;

class CompanyLoginDTO
{
    public string $cnpj;
    public string $password;

    public function __construct(array $data)
    {
        $this->cnpj = $data['cnpj'] ?? null;
        $this->password = $data['password'] ?? null;
    }
}
