<?php

use Illuminate\Support\Facades\Route;
use App\Repositories\ComplexQueryRepository;

Route::get('/employees/projects', function (ComplexQueryRepository $repo) {
    return response()->json($repo->employeesWithProjectCount());
});

Route::get('/employees/high-salary', function (ComplexQueryRepository $repo) {
    return response()->json($repo->highSalaryEmployees());
});
