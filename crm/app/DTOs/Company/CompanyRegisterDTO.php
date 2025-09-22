<?php

namespace App\DTOs\Company;

class CompanyRegisterDTO
{
    public string $cnpj;
    public string $password;
    public string $razao_social;
    public string $nome_fantasia;

    public function __construct(array $data)
    {
        $this->cnpj = $data['cnpj'] ?? null;
        $this->password = $data['password'] ?? null;
        $this->razao_social = $data['razao_social'] ?? null;
        $this->nome_fantasia = $data['nome_fantasia'] ?? null;
    }
}
