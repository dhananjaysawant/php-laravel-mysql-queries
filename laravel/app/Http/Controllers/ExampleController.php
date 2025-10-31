<?php

namespace App\Http\Controllers;

use App\Repositories\ComplexQueryRepository;

class ExampleController extends Controller
{
    protected $repo;

    public function __construct(ComplexQueryRepository $repo)
    {
        $this->repo = $repo;
    }

    public function index()
    {
        return view('welcome', [
            'employees' => $this->repo->employeesWithProjectCount()
        ]);
    }
}
