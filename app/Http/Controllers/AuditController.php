<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditForm;
use App\Models\HazardReport;

class AuditController extends Controller
{
    public function index()
    {
        $audits = AuditForm::with('hazard')->latest()->get();
        return view('audit.index', compact('audits'));
    }

    public function create()
    {
        $hazards = HazardReport::all();
        return view('audit.create', compact('hazards'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hazard_id' => 'required|exists:hazard_report,hazard_id',
            'criteria_code' => 'nullable|string|max:50',
            'finding_description' => 'nullable|string',
            'gap_finding' => 'nullable|string',
            'root_cause' => 'nullable|string',
            'related_hazard' => 'nullable|string',
            'action_plan' => 'nullable|string',
            'process_owner' => 'nullable|string|max:100',
            'due_date' => 'nullable|date',
            'status' => 'required|in:Draft,Open,In Progress,Closed',
            'remarks' => 'nullable|string',
        ]);

        AuditForm::create($request->all());

        return redirect()->route('audit.index')->with('success', 'Data audit berhasil disimpan.');
    }
}
