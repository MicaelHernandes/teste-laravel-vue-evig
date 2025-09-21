<?php

namespace App\Services;

use App\DTOs\Company\CompanyRegisterDTO;
use App\Models\Company;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CompanyService
{
    function __construct(private readonly Company $model){}

    public function create(CompanyRegisterDTO $data): Model
    {
        $record = $this->model->create([
            'cnpj' => $data->cnpj,
            'password' => $data->password,
            'razao_social' => $data->razao_social,
            'nome_fantasia' => $data->nome_fantasia,
        ]);
        return $record;
    }
}
