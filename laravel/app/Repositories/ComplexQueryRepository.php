<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class ComplexQueryRepository
{
    public function employeesWithProjectCount()
    {
        return DB::table('employees as e')
            ->select('e.id', 'e.name', DB::raw('COUNT(p.id) as total_projects'))
            ->leftJoin('projects as p', 'e.id', '=', 'p.employee_id')
            ->groupBy('e.id', 'e.name')
            ->having('total_projects', '>', 2)
            ->orderByDesc('total_projects')
            ->get();
    }

    public function highSalaryEmployees()
    {
        return DB::table('employees')
            ->where('salary', '>', DB::raw('(SELECT AVG(salary) FROM employees)'))
            ->get();
    }
}
