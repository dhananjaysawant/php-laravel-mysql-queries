<?php

namespace App\Repositories;

use App\Models\Employee;

class EmployeeRepository
{
    public function getAll()
    {
        return Employee::all();
    }

    public function getWithProjects()
    {
        return Employee::with('projects')->get();
    }

    public function getByDepartment($dept)
    {
        return Employee::where('department', $dept)->get();
    }
}
