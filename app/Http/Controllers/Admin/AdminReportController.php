<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Http\Requests\GenerateReportRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    /**
     * AdminReportController constructor.
     *
     * @param ReportService $reportService
     */
    public function __construct(
        private ReportService $reportService
    ) {}

    /**
     * Display the report generation form.
     */
    public function index()
    {
        return view('admin.reports.index');
    }

    /**
     * Generate a sales report for the specified date range.
     */
    public function generate(GenerateReportRequest $request)
    {
        try {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);

            $reportData = $this->reportService->generateSalesReport($startDate, $endDate);

            return view('admin.reports.show', compact('reportData'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to generate report: ' . $e->getMessage());
        }
    }

    /**
     * Export the report to PDF format.
     */
    public function exportPdf(Request $request)
    {
        try {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);

            $reportData = $this->reportService->generateSalesReport($startDate, $endDate);
            $filePath = $this->reportService->exportToPdf($reportData);

            return response()->download($filePath)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to export PDF: ' . $e->getMessage());
        }
    }

    /**
     * Export the report to Excel format.
     */
    public function exportExcel(Request $request)
    {
        try {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);

            $reportData = $this->reportService->generateSalesReport($startDate, $endDate);
            $filePath = $this->reportService->exportToExcel($reportData);

            return response()->download($filePath)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to export Excel: ' . $e->getMessage());
        }
    }
}
