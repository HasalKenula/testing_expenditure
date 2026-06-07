<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonthlyFincance;
use App\Imports\MonthlyFincanceImport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class MonthlyFincanceController extends Controller
{
    public function index(Request $request)
    {
        $query = MonthlyFincance::query();

        // Search Filters
        $this->applyFilters($query, $request);

        // Dropdown Data
        $dropdowns = [
            'subjects'     => MonthlyFincance::distinct()->pluck('subject'),
            'oneHeads'     => MonthlyFincance::distinct()->pluck('one_head'),
            'months'       => MonthlyFincance::distinct()->pluck('month'),
            'twoHeads'     => MonthlyFincance::distinct()->pluck('two_head'),
            'programs'     => MonthlyFincance::distinct()->pluck('program'),
            'projects'     => MonthlyFincance::distinct()->pluck('project'),
            'objects'      => MonthlyFincance::distinct()->pluck('object'),
            'threeHeads'   => MonthlyFincance::distinct()->pluck('three_head'),
        ];

        // Sorting
        $allowedSorts = [
            'id',
            'subject',
            'month',
            'program',
            'project',
            'cash',
            'xe',
            'cash_xe'
        ];

        $orderBy = $request->get('order_by', 'id');

        if (!in_array($orderBy, $allowedSorts)) {
            $orderBy = 'id';
        }

        $orderDir = $request->get('order_dir', 'asc');

        $records = $query
            ->orderBy($orderBy, $orderDir)
            ->paginate(50)
            ->withQueryString();

        // Totals
        $totalCash   = (clone $query)->sum('cash');
        $totalXe     = (clone $query)->sum('xe');
        $totalCashXe = (clone $query)->sum('cash_xe');

        return view(
            'monthly_fincance.index',
            array_merge(
                $dropdowns,
                compact(
                    'records',
                    'totalCash',
                    'totalXe',
                    'totalCashXe'
                )
            )
        );
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {

            Excel::import(
                new MonthlyFincanceImport,
                $request->file('file')
            );

            return back()->with(
                'success',
                'Monthly Finance data imported successfully.'
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    public function downloadPDF(Request $request)
    {
        $query = MonthlyFincance::query();

        $this->applyFilters($query, $request);

        $records = $query->get();

        $totalCash   = $query->sum('cash');
        $totalXe     = $query->sum('xe');
        $totalCashXe = $query->sum('cash_xe');

        $pdf = Pdf::loadView(
            'monthly_fincance.pdf',
            compact(
                'records',
                'totalCash',
                'totalXe',
                'totalCashXe'
            )
        );

        return $pdf->download(
            'monthly-finance-report.pdf'
        );
    }

    public function clearFilters()
    {
        return redirect()
            ->route('monthly_fincance.index');
    }

    /**
     * Apply all filters.
     */
    private function applyFilters($query, Request $request)
    {
        $filters = [
            'subject',
            'one_head',
            'month',
            'two_head',
            'program',
            'project',
            'object',
            'three_head',
            'dr_cr'
        ];

        foreach ($filters as $field) {

            if ($request->filled($field)) {

                if ($field === 'subject') {

                    $query->where(
                        $field,
                        'like',
                        '%' . $request->$field . '%'
                    );

                } else {

                    $query->where(
                        $field,
                        $request->$field
                    );
                }
            }
        }

        if ($request->filled('min_amount')) {
            $query->where(
                'cash_xe',
                '>=',
                $request->min_amount
            );
        }

        if ($request->filled('max_amount')) {
            $query->where(
                'cash_xe',
                '<=',
                $request->max_amount
            );
        }

        return $query;
    }
}