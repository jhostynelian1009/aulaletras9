<?php

namespace App\Http\Controllers;

use App\Services\ReportExportService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reportService)
    {
        $user = Auth::user();
        $filters = $request->only(['academic_year_id', 'course_id', 'parallel_id', 'student_id']);

        $reportData = $reportService->generateReportData($user, $filters);

        return view('reports.index', compact('reportData', 'filters'));
    }

    public function exportPdf(Request $request, ReportExportService $exportService)
    {
        $user = Auth::user();
        $filters = $request->only(['academic_year_id', 'course_id', 'parallel_id', 'student_id']);

        return $exportService->exportPdf($user, $filters);
    }

    public function exportXlsx(Request $request, ReportExportService $exportService)
    {
        $user = Auth::user();
        $filters = $request->only(['academic_year_id', 'course_id', 'parallel_id', 'student_id']);

        return $exportService->exportXlsx($user, $filters);
    }
}
