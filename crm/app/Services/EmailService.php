<?php

namespace App\Services;

use App\Mail\NewRegisterEmployeeMail;
use App\Models\Company;
use App\Models\CompanyUser;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendNewEmployeeEmail(CompanyUser $employee, Company $company)
    {
        Mail::to($employee->email)->send(new NewRegisterEmployeeMail($employee, $company));
    }
}
