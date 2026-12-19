<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;

class HomeController extends Controller
{
    public function index()
    {
        $departments = Department::query()
            ->where('status', 'active')
            ->withCount('doctors')
            ->orderBy('department_name')
            ->take(6)
            ->get();

        $doctors = Doctor::query()
            ->with('department')
            ->orderBy('doctor_name')
            ->take(8)
            ->get();

        $stats = [
            'departments' => Department::where('status', 'active')->count(),
            'doctors' => Doctor::count(),
            'patients' => Patient::count(),
            'appointments' => Appointment::count(),
        ];

        return view('home', compact('departments', 'doctors', 'stats'));
    }
}
