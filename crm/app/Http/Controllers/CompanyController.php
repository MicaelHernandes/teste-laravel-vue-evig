<?php

namespace App\Http\Controllers;

use App\DTOs\Company\CompanyLoginDTO;
use App\DTOs\Company\CompanyRegisterDTO;
use App\Exceptions\InvalidCredentialsException;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Services\CompanyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CompanyController extends Controller
{
    function __construct(private readonly CompanyService $_service){}

    /**
     * Store a newly created resource in storage.
     */
    public function store(AuthRegisterRequest $request): RedirectResponse
    {
        try
        {
            Log::channel('auth')->info('New company registration request: ', $request->all());
            $dto = new CompanyRegisterDTO($request->array());
            $this->_service->create($dto);
            Log::channel('auth')->info('Company registration completed successfully: ', $request->all());
            return to_route('login', ['auth' => 'true']);
        }
        catch (\Throwable $th)
        {
            Log::channel('auth')->error('Error during company registration: '.$th->getMessage());
            return back()->withErrors($th->getMessage());
        }
    }

    public function login(AuthLoginRequest $request): RedirectResponse
    {
        try
        {
            Log::channel('auth')->info('New company login request: ', $request->all());
            $dto = new CompanyLoginDTO($request->array());
            $this->_service->login($dto);
            Log::channel('auth')->info('Company login completed successfully: ', $request->all());
            return to_route('dashboard');
        }
        catch (\Throwable $th)
        {
            Log::channel('auth')->error('Error during company login: '.$th->getMessage());
            return back()->withErrors($th->getMessage());
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        return to_route('login');
    }
}
