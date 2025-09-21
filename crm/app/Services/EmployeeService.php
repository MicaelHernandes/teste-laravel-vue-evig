<?php

namespace App\Services;

use App\DTOs\Employee\CreateEmployeeDTO;
use App\DTOs\Employee\UpdateEmployeeDTO;
use App\Exceptions\EmailAlreadyExistsException;
use App\Models\Company;
use App\Models\CompanyUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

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
        $emailExists = $this->model->where('email', $data->email)
            ->where('company_id', $data->company_id)
            ->exists();

        if ($emailExists) {
            throw new EmailAlreadyExistsException("Email informado ja esta sendo utilizado por outro colaborador!");
        }

        $record = $this->model->create([
            'company_id' => $data->company_id,
            'nome' => $data->name,
            'telefone' => $data->phone,
            'email' => $data->email,
        ]);

        $this->_emailService->sendNewEmployeeEmail($record, $record->company);

        return $record;
    }

    public function update(int $id, UpdateEmployeeDTO $data) : Model
    {
        $record = $this->model->findOrFail($id);

        $emailAlreadyExists = $this->model
            ->where('email', $data->email)
            ->where('id', '!=', $id)
            ->exists();

        if ($emailAlreadyExists) {
            throw new EmailAlreadyExistsException("Email informado ja esta sendo utilizado por outro colaborador!");
        }

        $record->update([
            'nome' => $data->name,
            'telefone' => $data->phone,
            'email' => $data->email,
        ]);

        return $record;
    }

    public function delete(int $id) : void
    {
        $employee = Auth::user()->employees()->findOrFail($id);
        $employee->delete();
    }
}
