<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReportReviewController extends Controller
{
    public function index(): JsonResponse
    {
        $reports = Report::all();

        return response()->json([
            'reports' => $reports
        ], 200);
    }

    public function review(
        Request $request,
        Report $report
    ): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $report->status = $validated['status'];
        $report->save();

        return response()->json([
            'message' => 'Report reviewed successfully',
            'report' => $report
        ], 200);
    }

    public function destroy(Report $report): JsonResponse
    {
        $report->delete();

        return response()->json([
            'message' => 'Report deleted successfully'
        ], 200);
    }
}