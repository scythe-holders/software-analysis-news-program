<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\JsonResponse;

class PublicNewsController extends Controller
{
    public function index(): JsonResponse
    {
        $reports = Report::query()
            ->where('status', 'approved')
            ->select([
                'id',
                'title',
                'summary',
                'program_id',
                'created_at',
            ])
            ->orderByDesc('created_at')
            ->get();

        return response()->json($reports);
    }
}