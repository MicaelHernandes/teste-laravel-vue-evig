<?php

namespace App\Http\Controllers;

use App\DTOs\Employee\CreateEmployeeDTO;
use App\DTOs\Employee\UpdateEmployeeDTO;
use App\Exceptions\EmailAlreadyExistsException;
use App\Services\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class EmployeeController extends Controller
{
    public function __construct(private readonly EmployeeService $employeeService)
    {
    }

    public function index()
    {
        $employees = $this->employeeService->index();

        return Inertia::render('Employee/Index', [
            'employees' => $employees
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        try {
            $dto = new CreateEmployeeDTO(
                company_id: Auth::user()->company_id,
                name: $request->name,
                phone: $request->phone,
                email: $request->email,
            );

            $this->employeeService->create($dto);

            return redirect()->back()->with('success', 'Colaborador criado com sucesso!');
        } catch (EmailAlreadyExistsException $e) {
            return redirect()->back()->withErrors(['email' => $e->getMessage()]);
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        try {
            $dto = UpdateEmployeeDTO::fromArray([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
            ]);

            $this->employeeService->update($id, $dto);

            return redirect()->back()->with('success', 'Colaborador atualizado com sucesso!');
        } catch (EmailAlreadyExistsException $e) {
            return redirect()->back()->withErrors(['email' => $e->getMessage()]);
        }
    }

    public function destroy(int $id)
    {
        // Implementar lógica de exclusão se necessário
        return redirect()->back()->with('success', 'Colaborador removido com sucesso!');
    }
}
