<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;

class EmployeeController extends Controller
{
    public function index()
    {
        // Eager load the department to prevent N+1 queries. Paginate limits to 15 per page.
        $employees = User::with('department')->paginate(15);

        // Return a collection of resources (Laravel automatically handles pagination meta data)
        return EmployeeResource::collection($employees);
    }

    public function store(StoreEmployeeRequest $request): EmployeeResource
    {
        $employee = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'joining_date' => $request->joining_date,
        ]);

        $employee->assignRole($request->role);

        // Return a single resource wrapper
        return new EmployeeResource($employee);
    }

    // Route Model Binding automatically fetches the User where ID = $employee
    public function show(User $employee): EmployeeResource
    {
        $employee->load('department'); // Lazy eager loading
        return new EmployeeResource($employee);
    }

    public function update(UpdateEmployeeRequest $request, User $employee): EmployeeResource
    {
        $employee->update($request->validated());

        if ($request->has('role')) {
            $employee->syncRoles([$request->role]); // Overwrites existing roles with the new one
        }

        return new EmployeeResource($employee);
    }

    public function destroy(User $employee): JsonResponse
    {
        $employee->delete(); // This performs a Soft Delete because of our trait in the User model

        return response()->json(['message' => 'Employee deleted successfully'], 200);
    }
}
