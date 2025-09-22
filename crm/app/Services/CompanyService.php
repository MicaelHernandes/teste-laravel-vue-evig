<?php

namespace App\Services;

use App\DTOs\Company\CompanyLoginDTO;
use App\DTOs\Company\CompanyRegisterDTO;
use App\Exceptions\InvalidCredentialsException;
use App\Models\Company;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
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

    public function login(CompanyLoginDTO $data): void
    {
        if(!Auth::attempt(['cnpj' => $data->cnpj, 'password' => $data->password]))
        {
            throw new InvalidCredentialsException('Credenciais inválidas!');
        }
    }

    public function getStatus(int $companyId): array
    {
        $company = $this->model->findOrFail($companyId);

        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        $active = $company->employees()->count();
        $createdThisMonth = $company->employees()
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->withTrashed()
            ->count();
        $deleted = $company->employees()
            ->onlyTrashed()
            ->count();

        return [
            'active_employees' => $active,
            'created_this_month' => $createdThisMonth,
            'deleted_employees' => $deleted,
        ];
    }
}
