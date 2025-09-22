<?php

namespace App\Http\Controllers;

use App\Services\CompanyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    function __construct(private readonly CompanyService $_service){}

    public function index()
    {
        $companyId = Auth::id();
        $status = $this->_service->getStatus($companyId);
        return inertia('Dashboard', compact('status'));
    }
}
