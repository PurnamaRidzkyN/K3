<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HazardReport;
use App\Models\Employee;

class HazardController extends Controller
{
    // Tampilkan daftar hazard (index)
    public function index()
    {
        $hazards = HazardReport::with('employee')->orderBy('report_date', 'desc')->get();
        return view('hazard.index', compact('hazards'));
    }

    // Tampilkan form create
    public function create()
    {
        // perlu daftar karyawan agar employee_id tidak null
        $employees = Employee::orderBy('name')->get();
        return view('hazard.create', compact('employees'));
    }

    // Simpan ke database
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,employee_id',
            'hazard_title' => 'required|string|max:200',
            'probability_accident' => 'nullable|string',
            'risk_level' => 'required|in:Acceptable,Tolerable,Unacceptable',
            'recommendation' => 'nullable|string',
        ]);

        HazardReport::create([
            'employee_id' => $request->employee_id,
            'hazard_title' => $request->hazard_title,
            'hazard_description' => $request->hazard_description ?? null,
            'probability_accident' => $request->probability_accident ?? null,
            'risk_level' => $request->risk_level,
            'recommendation' => $request->recommendation ?? null,
            'report_date' => now(),
        ]);

        return redirect()->route('hazard.index')->with('success', 'Laporan hazard tersimpan.');
    }
}
