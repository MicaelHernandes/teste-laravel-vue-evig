<?php

namespace App\Http\Controllers;

use App\DTOs\Employee\CreateEmployeeDTO;
use App\Http\Requests\EmployeeCreateRequest;
use App\Services\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class EmployeeController extends Controller
{
    function __construct(protected EmployeeService $_service)
    {

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = $this->_service->index();
        return Inertia::render('Employee/Index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeCreateRequest $request)
    {
        try
        {
            $dto = new CreateEmployeeDTO(array_merge($request->array(), ['company_id' => Auth::id()]));
            $this->_service->create($dto);
            return back()->with('success', 'Employee created successfully');
        }catch (\Throwable $th)
        {
            return back()->withErrors($th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
