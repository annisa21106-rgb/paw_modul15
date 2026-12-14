<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;

class HomeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Home';

        $positions = Position::withCount('employees')->orderBy('id')->get();
        $labels = $positions->pluck('name');
        $counts = $positions->pluck('employees_count');

        $age20_29 = Employee::whereBetween('age', [20, 29])->count();
        $age30_39 = Employee::whereBetween('age', [30, 39])->count();
        $age40_50 = Employee::whereBetween('age', [40, 50])->count();

        $ageGroups = [
            'labels' => ['20–29 Tahun', '30–39 Tahun', '40–50 Tahun'],
            'data'   => [$age20_29, $age30_39, $age40_50],
        ];

        return view('home', compact('pageTitle', 'labels', 'counts', 'ageGroups'));
    }
}
