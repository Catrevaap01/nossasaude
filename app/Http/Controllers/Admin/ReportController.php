<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Shift;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function workReport(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();
        
        $query = User::whereIn('role', ['doctor', 'nurse'])
            ->where('is_active', true)
            ->with(['shifts' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('start_time', [$startDate, $endDate])
                  ->where('status', 'completed');
            }]);

        if ($request->role_filter) {
            $query->where('role', $request->role_filter);
        }

        if ($request->department_filter) {
            $query->where('department', $request->department_filter);
        }

        $users = $query->get();

        $reportData = $users->map(function($user) {
            $totalHours = $user->shifts->sum(function($shift) {
                return $shift->end_time ? $shift->start_time->diffInHours($shift->end_time) : 0;
            });

            return [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'department' => $user->department,
                'total_hours' => $totalHours,
                'shift_count' => $user->shifts->count(),
                'professional_id' => $user->professional_id
            ];
        })->sortByDesc('total_hours');

        if ($request->export === 'pdf') {
            return $this->exportWorkReportPDF($reportData, $startDate, $endDate, $request);
        }

        return response()->json($reportData->values());
    }

    private function exportWorkReportPDF($data, $startDate, $endDate, $request)
    {
        $pdf = Pdf::loadView('admin.reports.work-report-pdf', [
            'data' => $data,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'filters' => $request->only(['role_filter', 'department_filter'])
        ]);

        return $pdf->download('relatorio-trabalho-' . now()->format('Y-m-d') . '.pdf');
    }
}
