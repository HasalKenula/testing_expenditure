<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FinanceRecord;
use App\Imports\FinanceImport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $query = FinanceRecord::query();

        // Filters
        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%' . $request->subject . '%');
        }

        if ($request->filled('head')) {
            $query->where('head', $request->head);
        }

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }

        if ($request->filled('program')) {
            $query->where('program', $request->program);
        }

        if ($request->filled('project')) {
            $query->where('project', $request->project);
        }

        if ($request->filled('object')) {
            $query->where('object', $request->object);
        }

        if ($request->filled('dr_cr')) {
            $query->where('dr_cr', $request->dr_cr);
        }

        // Dropdown data for filters
        $heads = FinanceRecord::whereNotNull('head')
            ->distinct()
            ->orderBy('head')
            ->pluck('head');

        $months = FinanceRecord::whereNotNull('month')
            ->distinct()
            ->orderBy('month')
            ->pluck('month');

        $programs = FinanceRecord::whereNotNull('program')
            ->distinct()
            ->orderBy('program')
            ->pluck('program');

        $projects = FinanceRecord::whereNotNull('project')
            ->distinct()
            ->orderBy('project')
            ->pluck('project');

        $objects = FinanceRecord::whereNotNull('object')
            ->distinct()
            ->orderBy('object')
            ->pluck('object');

        $drCrOptions = FinanceRecord::whereNotNull('dr_cr')
            ->distinct()
            ->orderBy('dr_cr')
            ->pluck('dr_cr');

        // Order by ID (auto-incrementing primary key)
        $records = $query
            ->orderBy('id', 'asc')
            ->paginate(50);

        // Calculate totals
        $totalCash = (clone $query)->sum('cash');
        $totalXe = (clone $query)->sum('xe');
        $totalCashXe = (clone $query)->sum('cash_xe');
        $totalRecords = (clone $query)->count();

        return view('finance.index', compact(
            'records',
            'heads',
            'months',
            'programs',
            'projects',
            'objects',
            'drCrOptions',
            'totalCash',
            'totalXe',
            'totalCashXe',
            'totalRecords',
            'request'
        ));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(
                new FinanceImport(),
                $request->file('file')
            );

            return back()->with('success', 'Finance file imported successfully. ' . $request->file('file')->getClientOriginalName() . ' has been processed.');

        } catch (\Exception $e) {
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function downloadPDF(Request $request)
    {
        $query = FinanceRecord::query();

        // Apply filters
        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%' . $request->subject . '%');
        }

        if ($request->filled('head')) {
            $query->where('head', $request->head);
        }

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }

        if ($request->filled('program')) {
            $query->where('program', $request->program);
        }

        if ($request->filled('project')) {
            $query->where('project', $request->project);
        }

        if ($request->filled('object')) {
            $query->where('object', $request->object);
        }

        if ($request->filled('dr_cr')) {
            $query->where('dr_cr', $request->dr_cr);
        }

        // Order by ID for PDF as well
        $records = $query
            ->orderBy('id', 'asc')
            ->get();

        // Calculate totals
        $totalCash = (clone $query)->sum('cash');
        $totalXe = (clone $query)->sum('xe');
        $totalCashXe = (clone $query)->sum('cash_xe');
        $totalRecords = (clone $query)->count();

        $pdf = Pdf::loadView('finance.pdf', compact(
            'records',
            'totalCash',
            'totalXe',
            'totalCashXe',
            'totalRecords'
        ));

        return $pdf->download('finance-report-' . date('Y-m-d-H-i-s') . '.pdf');
    }

    public function clearFilters()
    {
        return redirect()->route('finance.index');
    }

    public function destroy($id)
    {
        $record = FinanceRecord::findOrFail($id);
        $record->delete();

        return back()->with('success', 'Record deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:finance_records,id'
        ]);

        FinanceRecord::whereIn('id', $request->ids)->delete();

        return back()->with('success', 'Selected records deleted successfully.');
    }

    public function exportCSV(Request $request)
    {
        $query = FinanceRecord::query();

        // Apply filters
        if ($request->filled('subject')) {
            $query->where('subject', 'like', '%' . $request->subject . '%');
        }

        if ($request->filled('head')) {
            $query->where('head', $request->head);
        }

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }

        $records = $query->orderBy('id', 'asc')->get();

        $filename = 'finance-export-' . date('Y-m-d') . '.csv';
        $handle = fopen('php://output', 'w');

        // Add CSV headers
        fputcsv($handle, [
            'ID', 'Subject', 'Head', 'Month', 'S.No', 'DR/CR Code', 'Head Code',
            'Program', 'Project', 'Sub Project', 'Object', 'Item', 'Funding',
            'DR/CR', 'Cash+XE', 'Head Account', 'Imprest Acc No', 'Cash', 'XE',
            'Created At', 'Updated At'
        ]);

        // Add data rows
        foreach ($records as $record) {
            fputcsv($handle, [
                $record->id,
                $record->subject,
                $record->head,
                $record->month,
                $record->s_no,
                $record->dr_cr_code,
                $record->head_code,
                $record->program,
                $record->project,
                $record->sub_project,
                $record->object,
                $record->item,
                $record->funding,
                $record->dr_cr,
                $record->cash_xe,
                $record->head_account,
                $record->imprest_acc_no,
                $record->cash,
                $record->xe,
                $record->created_at,
                $record->updated_at
            ]);
        }

        fclose($handle);

        return response()->stream(
            function() use ($records, $filename) {
                $handle = fopen('php://output', 'w');
                
                // Add CSV headers
                fputcsv($handle, [
                    'ID', 'Subject', 'Head', 'Month', 'S.No', 'DR/CR Code', 'Head Code',
                    'Program', 'Project', 'Sub Project', 'Object', 'Item', 'Funding',
                    'DR/CR', 'Cash+XE', 'Head Account', 'Imprest Acc No', 'Cash', 'XE',
                    'Created At', 'Updated At'
                ]);

                // Add data rows
                foreach ($records as $record) {
                    fputcsv($handle, [
                        $record->id,
                        $record->subject,
                        $record->head,
                        $record->month,
                        $record->s_no,
                        $record->dr_cr_code,
                        $record->head_code,
                        $record->program,
                        $record->project,
                        $record->sub_project,
                        $record->object,
                        $record->item,
                        $record->funding,
                        $record->dr_cr,
                        $record->cash_xe,
                        $record->head_account,
                        $record->imprest_acc_no,
                        $record->cash,
                        $record->xe,
                        $record->created_at,
                        $record->updated_at
                    ]);
                }
                
                fclose($handle);
            },
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }
}