<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'summary' => ['required', 'string', 'min:20'],
            'program_id' => ['required', 'integer', 'exists:programs,id'],
        ]);

        $report = new Report();

        $report->user_id = $request->user()->id;
        $report->title = $validated['title'];
        $report->summary = $validated['summary'];
        $report->program_id = $validated['program_id'];

        // Temporary: reason is required by the existing table.
        $report->reason = $validated['summary'];

        $report->status = 'pending';
        $report->save();

        return response()->json([
            'message' => 'Report submitted successfully.',
            'report' => $report,
        ], 201);
    }

    public function myReports(Request $request)
    {
        return Report::where('user_id', $request->user()->id)
            ->latest()
            ->get();
    }
}