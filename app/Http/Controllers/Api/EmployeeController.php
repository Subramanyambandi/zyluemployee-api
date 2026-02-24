<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use Carbon\Carbon;
use App\Http\Controllers\Controller;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all()->map(function ($employee) {
            $years = Carbon::parse($employee->joining_date)
                ->diffInYears(now());

            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'joining_date' => $employee->joining_date,
                'is_active' => $employee->is_active,
                'years' => $years,
                'is_senior_active' => $years > 5 && $employee->is_active
            ];
        });

        return response()->json($employees);
    }
}