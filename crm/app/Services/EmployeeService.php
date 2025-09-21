<?php

namespace App\Services;

use App\DTOs\Employee\CreateEmployeeDTO;
use App\Models\Company;
use App\Models\CompanyUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use mysql_xdevapi\Collection;

class EmployeeService
{
    function __construct(private readonly CompanyUser $model, private readonly EmailService $_emailService){}

    public function index($page = 1, $perpage = 10) : LengthAwarePaginator
    {
        $employees = Auth::user()->employees()->paginate($perpage);
        return $employees;
    }

    public function create(CreateEmployeeDTO $data) : Model
    {

        $record = $this->model->create([
            'company_id' => $data->company_id,
            'nome' => $data->name,
            'telefone' => $data->phone,
            'email' => $data->email,
        ]);

        $this->_emailService->sendNewEmployeeEmail($record, $record->company);

        return $record;
    }
}
