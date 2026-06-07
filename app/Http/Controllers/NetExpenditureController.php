<?php

namespace App\Http\Controllers;

use App\Models\BudgetRecord;
use App\Models\FinanceRecord;
use App\Models\SupplementaryRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NetExpenditureController extends Controller
{
    public function index(Request $request)
    {
        // Get unique filter values from budget_records
        $heads = BudgetRecord::whereNotNull('head')
            ->distinct()
            ->orderBy('head')
            ->pluck('head');

        $programs = BudgetRecord::whereNotNull('program')
            ->distinct()
            ->orderBy('program')
            ->pluck('program');

        $projects = BudgetRecord::whereNotNull('project')
            ->distinct()
            ->orderBy('project')
            ->pluck('project');

        // Get months for filter (1-12)
        $months = range(1, 12);

        // Get years from supplementary_records only
        $years = SupplementaryRecord::whereNotNull('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        // Initialize query for budget records
        $query = BudgetRecord::query();

        // Apply budget filters
        if ($request->filled('head')) {
            $query->where('head', $request->head);
        }

        if ($request->filled('program')) {
            $query->where('program', $request->program);
        }

        if ($request->filled('project')) {
            $query->where('project', $request->project);
        }

        // Get distinct objects, subprojects with their allocations
        $records = $query->select(
            'object',
            'subproj',
            'objname',
            DB::raw('SUM(amount) as allocation')
        )
            ->whereNotNull('object')
            ->groupBy('object', 'subproj', 'objname')
            ->orderBy('object')
            ->orderBy('subproj')
            ->get();

        // Calculate total allocation
        $totalAllocation = $query->sum('amount');

        // Initialize supplementary data
        $supplementaryData = [];
        $totalFR66P = 0;
        $totalFR66M = 0;
        $totalSupplementary = 0;
        $totalNetAllocation = 0;

        // Initialize debit data (for selected month only)
        $debitData = [];
        $totalDebit = 0;

        // Initialize other department debit data (for selected month only)
        $otherDeptDebitData = [];
        $totalOtherDeptDebit = 0;

        // Initialize surcharges data (for selected month only)
        $surchargesData = [];
        $totalSurcharges = 0;

        // Initialize other department surcharges data (for selected month only)
        $otherDeptSurchargesData = [];
        $totalOtherDeptSurcharges = 0;

        // Initialize cumulative data (from month 1 to selected month)
        $cumulativeDebitData = [];
        $cumulativeOtherDeptDebitData = [];
        $cumulativeSurchargesData = [];
        $cumulativeOtherDeptSurchargesData = [];
        $totalCumulativeDebit = 0;
        $totalCumulativeOtherDeptDebit = 0;
        $totalCumulativeSurcharges = 0;
        $totalCumulativeOtherDeptSurcharges = 0;
        $totalCumulativeExpenditure = 0;

        // Initialize net expenditure (selected month only)
        $totalNetExpenditure = 0;

        // Initialize total balance
        $totalBalance = 0;

        // Initialize default values for records
        foreach ($records as $record) {
            $record->fr66p = 0;
            $record->fr66m = 0;
            $record->supplementary = 0;
            $record->net_allocation = $record->allocation;
            $record->debit = 0;
            $record->other_dept_debit = 0;
            $record->surcharges = 0;
            $record->other_dept_surcharges = 0;
            $record->net_expenditure = 0;
            $record->cumulative_expenditure = 0;
            $record->balance = 0;
        }

        // If month is selected, calculate supplementary data and debit
        if ($request->filled('month')) {
            $selectedMonth = $request->month;
            $selectedHead = $request->head;

            // ========== SUPPLEMENTARY DATA CALCULATION ==========
            $suppQuery = SupplementaryRecord::query();

            if ($request->filled('head')) {
                $suppQuery->where('head', $request->head);
            }
            if ($request->filled('program')) {
                $suppQuery->where('program', $request->program);
            }
            if ($request->filled('project')) {
                $suppQuery->where('project', $request->project);
            }
            if ($request->filled('year')) {
                $suppQuery->where('year', $request->year);
            }

            $supplementaries = $suppQuery->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->select(
                    'object',
                    'subproject',
                    DB::raw('SUM(fr66p) as total_fr66p'),
                    DB::raw('SUM(fr66m) as total_fr66m'),
                    DB::raw('SUM(supplementary_amount) as total_supplementary')
                )
                ->groupBy('object', 'subproject')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->subproject ?? '');
                });

            $supplementaryData = $supplementaries;

            $totalFR66P = SupplementaryRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $q->where('program', $request->program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $q->where('project', $request->project);
                })
                ->when($request->filled('year'), function ($q) use ($request) {
                    $q->where('year', $request->year);
                })
                ->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->sum('fr66p');

            $totalFR66M = SupplementaryRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $q->where('program', $request->program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $q->where('project', $request->project);
                })
                ->when($request->filled('year'), function ($q) use ($request) {
                    $q->where('year', $request->year);
                })
                ->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->sum('fr66m');

            $totalSupplementary = SupplementaryRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $q->where('program', $request->program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $q->where('project', $request->project);
                })
                ->when($request->filled('year'), function ($q) use ($request) {
                    $q->where('year', $request->year);
                })
                ->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->sum('supplementary_amount');

            // ========== SELECTED MONTH ONLY DATA ==========

            // Debit Data (Same Department Only) - Selected Month
            $financeQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $financeQuery->where('head_code', $request->head);
                $financeQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $financeQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $financeQuery->where('project', $project);
            }

            $financeQuery->where('month', '=', $selectedMonth);
            $financeQuery->where('dr_cr_code', '1000');
            $financeQuery->where('dr_cr', 'DR');

            $debits = $financeQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $debitData = $debits;

            $totalDebit = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '1000')
                ->where('dr_cr', 'DR')
                ->sum('cash_xe');

            // Other Department Debit - Selected Month
            $otherDeptQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $otherDeptQuery->where('head_code', $request->head);
                $otherDeptQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $otherDeptQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $otherDeptQuery->where('project', $project);
            }

            $otherDeptQuery->where('month', '=', $selectedMonth);
            $otherDeptQuery->where('dr_cr_code', '1000');
            $otherDeptQuery->where('dr_cr', 'DR');

            $otherDeptDebits = $otherDeptQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_other_dept_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $otherDeptDebitData = $otherDeptDebits;

            $totalOtherDeptDebit = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', '!=', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '1000')
                ->where('dr_cr', 'DR')
                ->sum('cash_xe');

            // Surcharges (Same Department) - Selected Month
            $surchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $surchargesQuery->where('head_code', $request->head);
                $surchargesQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $surchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $surchargesQuery->where('project', $project);
            }

            $surchargesQuery->where('month', '=', $selectedMonth);
            $surchargesQuery->where('dr_cr_code', '2000');
            $surchargesQuery->where('dr_cr', 'CR');

            $surcharges = $surchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $surchargesData = $surcharges;

            $totalSurcharges = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '2000')
                ->where('dr_cr', 'CR')
                ->sum('cash_xe');

            // Other Department Surcharges - Selected Month
            $otherDeptSurchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $otherDeptSurchargesQuery->where('head_code', $request->head);
                $otherDeptSurchargesQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $otherDeptSurchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $otherDeptSurchargesQuery->where('project', $project);
            }

            $otherDeptSurchargesQuery->where('month', '=', $selectedMonth);
            $otherDeptSurchargesQuery->where('dr_cr_code', '2000');
            $otherDeptSurchargesQuery->where('dr_cr', 'CR');

            $otherDeptSurcharges = $otherDeptSurchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_other_dept_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $otherDeptSurchargesData = $otherDeptSurcharges;

            $totalOtherDeptSurcharges = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', '!=', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '2000')
                ->where('dr_cr', 'CR')
                ->sum('cash_xe');

            // ========== CUMULATIVE DATA (Month 1 to Selected Month) ==========

            // Cumulative Debit Data
            $cumulativeDebitQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeDebitQuery->where('head_code', $request->head);
                $cumulativeDebitQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeDebitQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeDebitQuery->where('project', $project);
            }

            $cumulativeDebitQuery->where('month', '<=', $selectedMonth);
            $cumulativeDebitQuery->where('dr_cr_code', '1000');
            $cumulativeDebitQuery->where('dr_cr', 'DR');

            $cumulativeDebits = $cumulativeDebitQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeDebitData = $cumulativeDebits;
            $totalCumulativeDebit = $cumulativeDebitQuery->sum('cash_xe');

            // Cumulative Other Department Debit Data
            $cumulativeOtherDeptQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeOtherDeptQuery->where('head_code', $request->head);
                $cumulativeOtherDeptQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptQuery->where('project', $project);
            }

            $cumulativeOtherDeptQuery->where('month', '<=', $selectedMonth);
            $cumulativeOtherDeptQuery->where('dr_cr_code', '1000');
            $cumulativeOtherDeptQuery->where('dr_cr', 'DR');

            $cumulativeOtherDeptDebits = $cumulativeOtherDeptQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_other_dept_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeOtherDeptDebitData = $cumulativeOtherDeptDebits;
            $totalCumulativeOtherDeptDebit = $cumulativeOtherDeptQuery->sum('cash_xe');

            // Cumulative Surcharges Data
            $cumulativeSurchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeSurchargesQuery->where('head_code', $request->head);
                $cumulativeSurchargesQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeSurchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeSurchargesQuery->where('project', $project);
            }

            $cumulativeSurchargesQuery->where('month', '<=', $selectedMonth);
            $cumulativeSurchargesQuery->where('dr_cr_code', '2000');
            $cumulativeSurchargesQuery->where('dr_cr', 'CR');

            $cumulativeSurcharges = $cumulativeSurchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeSurchargesData = $cumulativeSurcharges;
            $totalCumulativeSurcharges = $cumulativeSurchargesQuery->sum('cash_xe');

            // Cumulative Other Department Surcharges Data
            $cumulativeOtherDeptSurchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeOtherDeptSurchargesQuery->where('head_code', $request->head);
                $cumulativeOtherDeptSurchargesQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptSurchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptSurchargesQuery->where('project', $project);
            }

            $cumulativeOtherDeptSurchargesQuery->where('month', '<=', $selectedMonth);
            $cumulativeOtherDeptSurchargesQuery->where('dr_cr_code', '2000');
            $cumulativeOtherDeptSurchargesQuery->where('dr_cr', 'CR');

            $cumulativeOtherDeptSurcharges = $cumulativeOtherDeptSurchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_other_dept_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeOtherDeptSurchargesData = $cumulativeOtherDeptSurcharges;
            $totalCumulativeOtherDeptSurcharges = $cumulativeOtherDeptSurchargesQuery->sum('cash_xe');

            // Calculate totals
            $totalNetExpenditure = $totalDebit + $totalOtherDeptDebit - $totalSurcharges - $totalOtherDeptSurcharges;
            $totalCumulativeExpenditure = $totalCumulativeDebit + $totalCumulativeOtherDeptDebit - $totalCumulativeSurcharges - $totalCumulativeOtherDeptSurcharges;

            // Calculate values for each record
            foreach ($records as $record) {
                $budgetSubprojOriginal = $record->subproj ?? '0';
                $budgetSubprojPad3 = str_pad($budgetSubprojOriginal, 3, '0', STR_PAD_LEFT);
                $budgetSubprojPad2 = str_pad($budgetSubprojOriginal, 2, '0', STR_PAD_LEFT);

                $possibleKeys = [
                    $record->object.'_'.$budgetSubprojPad3,
                    $record->object.'_'.$budgetSubprojOriginal,
                    $record->object.'_'.$budgetSubprojPad2,
                ];

                $originalKey = $record->object.'_'.$budgetSubprojOriginal;
                $fr66p = isset($supplementaryData[$originalKey]) ? $supplementaryData[$originalKey]->total_fr66p : 0;
                $fr66m = isset($supplementaryData[$originalKey]) ? $supplementaryData[$originalKey]->total_fr66m : 0;
                $supplementary = isset($supplementaryData[$originalKey]) ? $supplementaryData[$originalKey]->total_supplementary : 0;

                // Selected Month Values
                $debit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($debitData[$key])) {
                        $debit = $debitData[$key]->total_debit;
                        break;
                    }
                }

                $otherDeptDebit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($otherDeptDebitData[$key])) {
                        $otherDeptDebit = $otherDeptDebitData[$key]->total_other_dept_debit;
                        break;
                    }
                }

                $surcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($surchargesData[$key])) {
                        $surcharges = $surchargesData[$key]->total_surcharges;
                        break;
                    }
                }

                $otherDeptSurcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($otherDeptSurchargesData[$key])) {
                        $otherDeptSurcharges = $otherDeptSurchargesData[$key]->total_other_dept_surcharges;
                        break;
                    }
                }

                // Cumulative Values
                $cumulativeDebit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeDebitData[$key])) {
                        $cumulativeDebit = $cumulativeDebitData[$key]->total_cumulative_debit;
                        break;
                    }
                }

                $cumulativeOtherDeptDebit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeOtherDeptDebitData[$key])) {
                        $cumulativeOtherDeptDebit = $cumulativeOtherDeptDebitData[$key]->total_cumulative_other_dept_debit;
                        break;
                    }
                }

                $cumulativeSurcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeSurchargesData[$key])) {
                        $cumulativeSurcharges = $cumulativeSurchargesData[$key]->total_cumulative_surcharges;
                        break;
                    }
                }

                $cumulativeOtherDeptSurcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeOtherDeptSurchargesData[$key])) {
                        $cumulativeOtherDeptSurcharges = $cumulativeOtherDeptSurchargesData[$key]->total_cumulative_other_dept_surcharges;
                        break;
                    }
                }

                // Calculate Expenditures
                $netExpenditure = $debit + $otherDeptDebit - $surcharges - $otherDeptSurcharges;
                $cumulativeExpenditure = $cumulativeDebit + $cumulativeOtherDeptDebit - $cumulativeSurcharges - $cumulativeOtherDeptSurcharges;

                // Calculate Net Allocation
                $netAllocation = $record->allocation + $fr66p - $fr66m + $supplementary;

                // Calculate Balance = Net Allocation - Cumulative Expenditure
                $balance = $netAllocation - $cumulativeExpenditure;

                $record->fr66p = $fr66p;
                $record->fr66m = $fr66m;
                $record->supplementary = $supplementary;
                $record->debit = $debit;
                $record->other_dept_debit = $otherDeptDebit;
                $record->surcharges = $surcharges;
                $record->other_dept_surcharges = $otherDeptSurcharges;
                $record->net_expenditure = $netExpenditure;
                $record->cumulative_expenditure = $cumulativeExpenditure;
                $record->net_allocation = $netAllocation;
                $record->balance = $balance;
            }

            $totalNetAllocation = $totalAllocation + $totalFR66P - $totalFR66M + $totalSupplementary;
            $totalBalance = $totalNetAllocation - $totalCumulativeExpenditure;
        }

        return view('net-expenditure.index', compact(
            'heads',
            'programs',
            'projects',
            'months',
            'years',
            'records',
            'totalAllocation',
            'totalFR66P',
            'totalFR66M',
            'totalSupplementary',
            'totalNetAllocation',
            'totalDebit',
            'totalOtherDeptDebit',
            'totalSurcharges',
            'totalOtherDeptSurcharges',
            'totalNetExpenditure',
            'totalCumulativeDebit',
            'totalCumulativeOtherDeptDebit',
            'totalCumulativeSurcharges',
            'totalCumulativeOtherDeptSurcharges',
            'totalCumulativeExpenditure',
            'totalBalance',
            'debitData',
            'otherDeptDebitData',
            'surchargesData',
            'otherDeptSurchargesData',
            'cumulativeDebitData',
            'cumulativeOtherDeptDebitData',
            'cumulativeSurchargesData',
            'cumulativeOtherDeptSurchargesData',
            'supplementaryData',
            'request'
        ));
    }

    public function clearFilters()
    {
        return redirect()->route('net-expenditure.index');
    }

    public function exportPDF(Request $request)
    {
        // Initialize query for budget records
        $query = BudgetRecord::query();

        // Apply budget filters
        if ($request->filled('head')) {
            $query->where('head', $request->head);
        }

        if ($request->filled('program')) {
            $query->where('program', $request->program);
        }

        if ($request->filled('project')) {
            $query->where('project', $request->project);
        }

        // Get distinct objects, subprojects with their allocations
        $records = $query->select(
            'object',
            'subproj',
            'objname',
            DB::raw('SUM(amount) as allocation')
        )
            ->whereNotNull('object')
            ->groupBy('object', 'subproj', 'objname')
            ->orderBy('object')
            ->orderBy('subproj')
            ->get();

        // Calculate total allocation
        $totalAllocation = $query->sum('amount');

        // Initialize supplementary data
        $supplementaryData = [];
        $totalFR66P = 0;
        $totalFR66M = 0;
        $totalSupplementary = 0;
        $totalNetAllocation = 0;

        // Initialize debit data (for selected month only)
        $debitData = [];
        $totalDebit = 0;

        // Initialize other department debit data (for selected month only)
        $otherDeptDebitData = [];
        $totalOtherDeptDebit = 0;

        // Initialize surcharges data (for selected month only)
        $surchargesData = [];
        $totalSurcharges = 0;

        // Initialize other department surcharges data (for selected month only)
        $otherDeptSurchargesData = [];
        $totalOtherDeptSurcharges = 0;

        // Initialize cumulative data (from month 1 to selected month)
        $cumulativeDebitData = [];
        $cumulativeOtherDeptDebitData = [];
        $cumulativeSurchargesData = [];
        $cumulativeOtherDeptSurchargesData = [];
        $totalCumulativeDebit = 0;
        $totalCumulativeOtherDeptDebit = 0;
        $totalCumulativeSurcharges = 0;
        $totalCumulativeOtherDeptSurcharges = 0;
        $totalCumulativeExpenditure = 0;

        // Initialize net expenditure (selected month only)
        $totalNetExpenditure = 0;

        // Initialize total balance
        $totalBalance = 0;

        // Initialize default values for records
        foreach ($records as $record) {
            $record->fr66p = 0;
            $record->fr66m = 0;
            $record->supplementary = 0;
            $record->net_allocation = $record->allocation;
            $record->debit = 0;
            $record->other_dept_debit = 0;
            $record->surcharges = 0;
            $record->other_dept_surcharges = 0;
            $record->net_expenditure = 0;
            $record->cumulative_expenditure = 0;
            $record->balance = 0;
        }

        // If month is selected, calculate supplementary data and debit
        if ($request->filled('month')) {
            $selectedMonth = $request->month;

            // ========== SUPPLEMENTARY DATA CALCULATION ==========
            $suppQuery = SupplementaryRecord::query();

            if ($request->filled('head')) {
                $suppQuery->where('head', $request->head);
            }
            if ($request->filled('program')) {
                $suppQuery->where('program', $request->program);
            }
            if ($request->filled('project')) {
                $suppQuery->where('project', $request->project);
            }
            if ($request->filled('year')) {
                $suppQuery->where('year', $request->year);
            }

            $supplementaries = $suppQuery->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->select(
                    'object',
                    'subproject',
                    DB::raw('SUM(fr66p) as total_fr66p'),
                    DB::raw('SUM(fr66m) as total_fr66m'),
                    DB::raw('SUM(supplementary_amount) as total_supplementary')
                )
                ->groupBy('object', 'subproject')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->subproject ?? '');
                });

            $supplementaryData = $supplementaries;

            $totalFR66P = SupplementaryRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $q->where('program', $request->program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $q->where('project', $request->project);
                })
                ->when($request->filled('year'), function ($q) use ($request) {
                    $q->where('year', $request->year);
                })
                ->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->sum('fr66p');

            $totalFR66M = SupplementaryRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $q->where('program', $request->program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $q->where('project', $request->project);
                })
                ->when($request->filled('year'), function ($q) use ($request) {
                    $q->where('year', $request->year);
                })
                ->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->sum('fr66m');

            $totalSupplementary = SupplementaryRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $q->where('program', $request->program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $q->where('project', $request->project);
                })
                ->when($request->filled('year'), function ($q) use ($request) {
                    $q->where('year', $request->year);
                })
                ->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->sum('supplementary_amount');

            // ========== SELECTED MONTH ONLY DATA ==========

            // Debit Data (Same Department Only) - Selected Month
            $financeQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $financeQuery->where('head_code', $request->head);
                $financeQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $financeQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $financeQuery->where('project', $project);
            }

            $financeQuery->where('month', '=', $selectedMonth);
            $financeQuery->where('dr_cr_code', '1000');
            $financeQuery->where('dr_cr', 'DR');

            $debits = $financeQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $debitData = $debits;

            $totalDebit = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '1000')
                ->where('dr_cr', 'DR')
                ->sum('cash_xe');

            // Other Department Debit - Selected Month
            $otherDeptQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $otherDeptQuery->where('head_code', $request->head);
                $otherDeptQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $otherDeptQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $otherDeptQuery->where('project', $project);
            }

            $otherDeptQuery->where('month', '=', $selectedMonth);
            $otherDeptQuery->where('dr_cr_code', '1000');
            $otherDeptQuery->where('dr_cr', 'DR');

            $otherDeptDebits = $otherDeptQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_other_dept_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $otherDeptDebitData = $otherDeptDebits;

            $totalOtherDeptDebit = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', '!=', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '1000')
                ->where('dr_cr', 'DR')
                ->sum('cash_xe');

            // Surcharges (Same Department) - Selected Month
            $surchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $surchargesQuery->where('head_code', $request->head);
                $surchargesQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $surchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $surchargesQuery->where('project', $project);
            }

            $surchargesQuery->where('month', '=', $selectedMonth);
            $surchargesQuery->where('dr_cr_code', '2000');
            $surchargesQuery->where('dr_cr', 'CR');

            $surcharges = $surchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $surchargesData = $surcharges;

            $totalSurcharges = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '2000')
                ->where('dr_cr', 'CR')
                ->sum('cash_xe');

            // Other Department Surcharges - Selected Month
            $otherDeptSurchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $otherDeptSurchargesQuery->where('head_code', $request->head);
                $otherDeptSurchargesQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $otherDeptSurchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $otherDeptSurchargesQuery->where('project', $project);
            }

            $otherDeptSurchargesQuery->where('month', '=', $selectedMonth);
            $otherDeptSurchargesQuery->where('dr_cr_code', '2000');
            $otherDeptSurchargesQuery->where('dr_cr', 'CR');

            $otherDeptSurcharges = $otherDeptSurchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_other_dept_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $otherDeptSurchargesData = $otherDeptSurcharges;

            $totalOtherDeptSurcharges = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', '!=', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '2000')
                ->where('dr_cr', 'CR')
                ->sum('cash_xe');

            // ========== CUMULATIVE DATA (Month 1 to Selected Month) ==========

            // Cumulative Debit Data
            $cumulativeDebitQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeDebitQuery->where('head_code', $request->head);
                $cumulativeDebitQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeDebitQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeDebitQuery->where('project', $project);
            }

            $cumulativeDebitQuery->where('month', '<=', $selectedMonth);
            $cumulativeDebitQuery->where('dr_cr_code', '1000');
            $cumulativeDebitQuery->where('dr_cr', 'DR');

            $cumulativeDebits = $cumulativeDebitQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeDebitData = $cumulativeDebits;
            $totalCumulativeDebit = $cumulativeDebitQuery->sum('cash_xe');

            // Cumulative Other Department Debit Data
            $cumulativeOtherDeptQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeOtherDeptQuery->where('head_code', $request->head);
                $cumulativeOtherDeptQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptQuery->where('project', $project);
            }

            $cumulativeOtherDeptQuery->where('month', '<=', $selectedMonth);
            $cumulativeOtherDeptQuery->where('dr_cr_code', '1000');
            $cumulativeOtherDeptQuery->where('dr_cr', 'DR');

            $cumulativeOtherDeptDebits = $cumulativeOtherDeptQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_other_dept_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeOtherDeptDebitData = $cumulativeOtherDeptDebits;
            $totalCumulativeOtherDeptDebit = $cumulativeOtherDeptQuery->sum('cash_xe');

            // Cumulative Surcharges Data
            $cumulativeSurchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeSurchargesQuery->where('head_code', $request->head);
                $cumulativeSurchargesQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeSurchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeSurchargesQuery->where('project', $project);
            }

            $cumulativeSurchargesQuery->where('month', '<=', $selectedMonth);
            $cumulativeSurchargesQuery->where('dr_cr_code', '2000');
            $cumulativeSurchargesQuery->where('dr_cr', 'CR');

            $cumulativeSurcharges = $cumulativeSurchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeSurchargesData = $cumulativeSurcharges;
            $totalCumulativeSurcharges = $cumulativeSurchargesQuery->sum('cash_xe');

            // Cumulative Other Department Surcharges Data
            $cumulativeOtherDeptSurchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeOtherDeptSurchargesQuery->where('head_code', $request->head);
                $cumulativeOtherDeptSurchargesQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptSurchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptSurchargesQuery->where('project', $project);
            }

            $cumulativeOtherDeptSurchargesQuery->where('month', '<=', $selectedMonth);
            $cumulativeOtherDeptSurchargesQuery->where('dr_cr_code', '2000');
            $cumulativeOtherDeptSurchargesQuery->where('dr_cr', 'CR');

            $cumulativeOtherDeptSurcharges = $cumulativeOtherDeptSurchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_other_dept_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeOtherDeptSurchargesData = $cumulativeOtherDeptSurcharges;
            $totalCumulativeOtherDeptSurcharges = $cumulativeOtherDeptSurchargesQuery->sum('cash_xe');

            // Calculate totals
            $totalNetExpenditure = $totalDebit + $totalOtherDeptDebit - $totalSurcharges - $totalOtherDeptSurcharges;
            $totalCumulativeExpenditure = $totalCumulativeDebit + $totalCumulativeOtherDeptDebit - $totalCumulativeSurcharges - $totalCumulativeOtherDeptSurcharges;

            // Calculate values for each record
            foreach ($records as $record) {
                $budgetSubprojOriginal = $record->subproj ?? '0';
                $budgetSubprojPad3 = str_pad($budgetSubprojOriginal, 3, '0', STR_PAD_LEFT);
                $budgetSubprojPad2 = str_pad($budgetSubprojOriginal, 2, '0', STR_PAD_LEFT);

                $possibleKeys = [
                    $record->object.'_'.$budgetSubprojPad3,
                    $record->object.'_'.$budgetSubprojOriginal,
                    $record->object.'_'.$budgetSubprojPad2,
                ];

                $originalKey = $record->object.'_'.$budgetSubprojOriginal;
                $fr66p = isset($supplementaryData[$originalKey]) ? $supplementaryData[$originalKey]->total_fr66p : 0;
                $fr66m = isset($supplementaryData[$originalKey]) ? $supplementaryData[$originalKey]->total_fr66m : 0;
                $supplementary = isset($supplementaryData[$originalKey]) ? $supplementaryData[$originalKey]->total_supplementary : 0;

                // Selected Month Values
                $debit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($debitData[$key])) {
                        $debit = $debitData[$key]->total_debit;
                        break;
                    }
                }

                $otherDeptDebit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($otherDeptDebitData[$key])) {
                        $otherDeptDebit = $otherDeptDebitData[$key]->total_other_dept_debit;
                        break;
                    }
                }

                $surcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($surchargesData[$key])) {
                        $surcharges = $surchargesData[$key]->total_surcharges;
                        break;
                    }
                }

                $otherDeptSurcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($otherDeptSurchargesData[$key])) {
                        $otherDeptSurcharges = $otherDeptSurchargesData[$key]->total_other_dept_surcharges;
                        break;
                    }
                }

                // Cumulative Values
                $cumulativeDebit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeDebitData[$key])) {
                        $cumulativeDebit = $cumulativeDebitData[$key]->total_cumulative_debit;
                        break;
                    }
                }

                $cumulativeOtherDeptDebit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeOtherDeptDebitData[$key])) {
                        $cumulativeOtherDeptDebit = $cumulativeOtherDeptDebitData[$key]->total_cumulative_other_dept_debit;
                        break;
                    }
                }

                $cumulativeSurcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeSurchargesData[$key])) {
                        $cumulativeSurcharges = $cumulativeSurchargesData[$key]->total_cumulative_surcharges;
                        break;
                    }
                }

                $cumulativeOtherDeptSurcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeOtherDeptSurchargesData[$key])) {
                        $cumulativeOtherDeptSurcharges = $cumulativeOtherDeptSurchargesData[$key]->total_cumulative_other_dept_surcharges;
                        break;
                    }
                }

                // Calculate Expenditures
                $netExpenditure = $debit + $otherDeptDebit - $surcharges - $otherDeptSurcharges;
                $cumulativeExpenditure = $cumulativeDebit + $cumulativeOtherDeptDebit - $cumulativeSurcharges - $cumulativeOtherDeptSurcharges;

                // Calculate Net Allocation
                $netAllocation = $record->allocation + $fr66p - $fr66m + $supplementary;

                // Calculate Balance = Net Allocation - Cumulative Expenditure
                $balance = $netAllocation - $cumulativeExpenditure;

                $record->fr66p = $fr66p;
                $record->fr66m = $fr66m;
                $record->supplementary = $supplementary;
                $record->debit = $debit;
                $record->other_dept_debit = $otherDeptDebit;
                $record->surcharges = $surcharges;
                $record->other_dept_surcharges = $otherDeptSurcharges;
                $record->net_expenditure = $netExpenditure;
                $record->cumulative_expenditure = $cumulativeExpenditure;
                $record->net_allocation = $netAllocation;
                $record->balance = $balance;
            }

            $totalNetAllocation = $totalAllocation + $totalFR66P - $totalFR66M + $totalSupplementary;
            $totalBalance = $totalNetAllocation - $totalCumulativeExpenditure;
        }

        // Load PDF view
        $pdf = Pdf::loadView('net-expenditure.pdf', compact(
            'records',
            'totalAllocation',
            'totalFR66P',
            'totalFR66M',
            'totalSupplementary',
            'totalNetAllocation',
            'totalDebit',
            'totalOtherDeptDebit',
            'totalSurcharges',
            'totalOtherDeptSurcharges',
            'totalNetExpenditure',
            'totalCumulativeExpenditure',
            'totalBalance',
            'request'
        ));

        // Set paper size to A3 Landscape
        $pdf->setPaper('A3', 'landscape');

        // Download PDF
        return $pdf->download('net-allocation-report-'.date('Y-m-d-His').'.pdf');
    }

    public function exportCSV(Request $request)
    {
        // Initialize query for budget records
        $query = BudgetRecord::query();

        // Apply budget filters
        if ($request->filled('head')) {
            $query->where('head', $request->head);
        }
        if ($request->filled('program')) {
            $query->where('program', $request->program);
        }
        if ($request->filled('project')) {
            $query->where('project', $request->project);
        }

        // Get distinct objects, subprojects with their allocations
        $records = $query->select(
            'object',
            'subproj',
            'objname',
            DB::raw('SUM(amount) as allocation')
        )
            ->whereNotNull('object')
            ->groupBy('object', 'subproj', 'objname')
            ->orderBy('object')
            ->orderBy('subproj')
            ->get();

        // Calculate total allocation
        $totalAllocation = $query->sum('amount');

        // Initialize supplementary data
        $supplementaryData = [];
        $totalFR66P = 0;
        $totalFR66M = 0;
        $totalSupplementary = 0;
        $totalNetAllocation = 0;

        // Initialize debit data (for selected month only)
        $debitData = [];
        $totalDebit = 0;

        // Initialize other department debit data (for selected month only)
        $otherDeptDebitData = [];
        $totalOtherDeptDebit = 0;

        // Initialize surcharges data (for selected month only)
        $surchargesData = [];
        $totalSurcharges = 0;

        // Initialize other department surcharges data (for selected month only)
        $otherDeptSurchargesData = [];
        $totalOtherDeptSurcharges = 0;

        // Initialize cumulative data (from month 1 to selected month)
        $cumulativeDebitData = [];
        $cumulativeOtherDeptDebitData = [];
        $cumulativeSurchargesData = [];
        $cumulativeOtherDeptSurchargesData = [];
        $totalCumulativeDebit = 0;
        $totalCumulativeOtherDeptDebit = 0;
        $totalCumulativeSurcharges = 0;
        $totalCumulativeOtherDeptSurcharges = 0;
        $totalCumulativeExpenditure = 0;

        // Initialize net expenditure (selected month only)
        $totalNetExpenditure = 0;

        // Initialize total balance
        $totalBalance = 0;

        // Initialize default values for records
        foreach ($records as $record) {
            $record->fr66p = 0;
            $record->fr66m = 0;
            $record->supplementary = 0;
            $record->net_allocation = $record->allocation;
            $record->debit = 0;
            $record->other_dept_debit = 0;
            $record->surcharges = 0;
            $record->other_dept_surcharges = 0;
            $record->net_expenditure = 0;
            $record->cumulative_expenditure = 0;
            $record->balance = 0;
        }

        // If month is selected, calculate supplementary data and debit
        if ($request->filled('month')) {
            $selectedMonth = $request->month;

            // ========== SUPPLEMENTARY DATA CALCULATION ==========
            $suppQuery = SupplementaryRecord::query();

            if ($request->filled('head')) {
                $suppQuery->where('head', $request->head);
            }
            if ($request->filled('program')) {
                $suppQuery->where('program', $request->program);
            }
            if ($request->filled('project')) {
                $suppQuery->where('project', $request->project);
            }
            if ($request->filled('year')) {
                $suppQuery->where('year', $request->year);
            }

            $supplementaries = $suppQuery->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->select(
                    'object',
                    'subproject',
                    DB::raw('SUM(fr66p) as total_fr66p'),
                    DB::raw('SUM(fr66m) as total_fr66m'),
                    DB::raw('SUM(supplementary_amount) as total_supplementary')
                )
                ->groupBy('object', 'subproject')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->subproject ?? '');
                });

            $supplementaryData = $supplementaries;

            $totalFR66P = SupplementaryRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $q->where('program', $request->program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $q->where('project', $request->project);
                })
                ->when($request->filled('year'), function ($q) use ($request) {
                    $q->where('year', $request->year);
                })
                ->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->sum('fr66p');

            $totalFR66M = SupplementaryRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $q->where('program', $request->program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $q->where('project', $request->project);
                })
                ->when($request->filled('year'), function ($q) use ($request) {
                    $q->where('year', $request->year);
                })
                ->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->sum('fr66m');

            $totalSupplementary = SupplementaryRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $q->where('program', $request->program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $q->where('project', $request->project);
                })
                ->when($request->filled('year'), function ($q) use ($request) {
                    $q->where('year', $request->year);
                })
                ->whereRaw('CAST(month AS UNSIGNED) <= ?', [$selectedMonth])
                ->sum('supplementary_amount');

            // ========== SELECTED MONTH ONLY DATA ==========

            // Debit Data (Same Department Only) - Selected Month
            $financeQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $financeQuery->where('head_code', $request->head);
                $financeQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $financeQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $financeQuery->where('project', $project);
            }

            $financeQuery->where('month', '=', $selectedMonth);
            $financeQuery->where('dr_cr_code', '1000');
            $financeQuery->where('dr_cr', 'DR');

            $debits = $financeQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $debitData = $debits;

            $totalDebit = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '1000')
                ->where('dr_cr', 'DR')
                ->sum('cash_xe');

            // Other Department Debit - Selected Month
            $otherDeptQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $otherDeptQuery->where('head_code', $request->head);
                $otherDeptQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $otherDeptQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $otherDeptQuery->where('project', $project);
            }

            $otherDeptQuery->where('month', '=', $selectedMonth);
            $otherDeptQuery->where('dr_cr_code', '1000');
            $otherDeptQuery->where('dr_cr', 'DR');

            $otherDeptDebits = $otherDeptQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_other_dept_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $otherDeptDebitData = $otherDeptDebits;

            $totalOtherDeptDebit = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', '!=', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '1000')
                ->where('dr_cr', 'DR')
                ->sum('cash_xe');

            // Surcharges (Same Department) - Selected Month
            $surchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $surchargesQuery->where('head_code', $request->head);
                $surchargesQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $surchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $surchargesQuery->where('project', $project);
            }

            $surchargesQuery->where('month', '=', $selectedMonth);
            $surchargesQuery->where('dr_cr_code', '2000');
            $surchargesQuery->where('dr_cr', 'CR');

            $surcharges = $surchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $surchargesData = $surcharges;

            $totalSurcharges = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '2000')
                ->where('dr_cr', 'CR')
                ->sum('cash_xe');

            // Other Department Surcharges - Selected Month
            $otherDeptSurchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $otherDeptSurchargesQuery->where('head_code', $request->head);
                $otherDeptSurchargesQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $otherDeptSurchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $otherDeptSurchargesQuery->where('project', $project);
            }

            $otherDeptSurchargesQuery->where('month', '=', $selectedMonth);
            $otherDeptSurchargesQuery->where('dr_cr_code', '2000');
            $otherDeptSurchargesQuery->where('dr_cr', 'CR');

            $otherDeptSurcharges = $otherDeptSurchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_other_dept_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $otherDeptSurchargesData = $otherDeptSurcharges;

            $totalOtherDeptSurcharges = FinanceRecord::when($request->filled('head'), function ($q) use ($request) {
                $q->where('head_code', $request->head);
                $q->where('head', '!=', $request->head);
            })
                ->when($request->filled('program'), function ($q) use ($request) {
                    $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                    $q->where('program', $program);
                })
                ->when($request->filled('project'), function ($q) use ($request) {
                    $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                    $q->where('project', $project);
                })
                ->where('month', '=', $selectedMonth)
                ->where('dr_cr_code', '2000')
                ->where('dr_cr', 'CR')
                ->sum('cash_xe');

            // ========== CUMULATIVE DATA (Month 1 to Selected Month) ==========

            // Cumulative Debit Data
            $cumulativeDebitQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeDebitQuery->where('head_code', $request->head);
                $cumulativeDebitQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeDebitQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeDebitQuery->where('project', $project);
            }

            $cumulativeDebitQuery->where('month', '<=', $selectedMonth);
            $cumulativeDebitQuery->where('dr_cr_code', '1000');
            $cumulativeDebitQuery->where('dr_cr', 'DR');

            $cumulativeDebits = $cumulativeDebitQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeDebitData = $cumulativeDebits;
            $totalCumulativeDebit = $cumulativeDebitQuery->sum('cash_xe');

            // Cumulative Other Department Debit Data
            $cumulativeOtherDeptQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeOtherDeptQuery->where('head_code', $request->head);
                $cumulativeOtherDeptQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptQuery->where('project', $project);
            }

            $cumulativeOtherDeptQuery->where('month', '<=', $selectedMonth);
            $cumulativeOtherDeptQuery->where('dr_cr_code', '1000');
            $cumulativeOtherDeptQuery->where('dr_cr', 'DR');

            $cumulativeOtherDeptDebits = $cumulativeOtherDeptQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_other_dept_debit')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeOtherDeptDebitData = $cumulativeOtherDeptDebits;
            $totalCumulativeOtherDeptDebit = $cumulativeOtherDeptQuery->sum('cash_xe');

            // Cumulative Surcharges Data
            $cumulativeSurchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeSurchargesQuery->where('head_code', $request->head);
                $cumulativeSurchargesQuery->where('head', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeSurchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeSurchargesQuery->where('project', $project);
            }

            $cumulativeSurchargesQuery->where('month', '<=', $selectedMonth);
            $cumulativeSurchargesQuery->where('dr_cr_code', '2000');
            $cumulativeSurchargesQuery->where('dr_cr', 'CR');

            $cumulativeSurcharges = $cumulativeSurchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeSurchargesData = $cumulativeSurcharges;
            $totalCumulativeSurcharges = $cumulativeSurchargesQuery->sum('cash_xe');

            // Cumulative Other Department Surcharges Data
            $cumulativeOtherDeptSurchargesQuery = FinanceRecord::query();

            if ($request->filled('head')) {
                $cumulativeOtherDeptSurchargesQuery->where('head_code', $request->head);
                $cumulativeOtherDeptSurchargesQuery->where('head', '!=', $request->head);
            }

            if ($request->filled('program')) {
                $program = str_pad($request->program, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptSurchargesQuery->where('program', $program);
            }

            if ($request->filled('project')) {
                $project = str_pad($request->project, 2, '0', STR_PAD_LEFT);
                $cumulativeOtherDeptSurchargesQuery->where('project', $project);
            }

            $cumulativeOtherDeptSurchargesQuery->where('month', '<=', $selectedMonth);
            $cumulativeOtherDeptSurchargesQuery->where('dr_cr_code', '2000');
            $cumulativeOtherDeptSurchargesQuery->where('dr_cr', 'CR');

            $cumulativeOtherDeptSurcharges = $cumulativeOtherDeptSurchargesQuery->select(
                'object',
                'sub_project',
                DB::raw('SUM(cash_xe) as total_cumulative_other_dept_surcharges')
            )
                ->whereNotNull('object')
                ->groupBy('object', 'sub_project')
                ->get()
                ->keyBy(function ($item) {
                    return $item->object.'_'.($item->sub_project ?? '000');
                });

            $cumulativeOtherDeptSurchargesData = $cumulativeOtherDeptSurcharges;
            $totalCumulativeOtherDeptSurcharges = $cumulativeOtherDeptSurchargesQuery->sum('cash_xe');

            // Calculate totals
            $totalNetExpenditure = $totalDebit + $totalOtherDeptDebit - $totalSurcharges - $totalOtherDeptSurcharges;
            $totalCumulativeExpenditure = $totalCumulativeDebit + $totalCumulativeOtherDeptDebit - $totalCumulativeSurcharges - $totalCumulativeOtherDeptSurcharges;

            // Calculate values for each record
            foreach ($records as $record) {
                $budgetSubprojOriginal = $record->subproj ?? '0';
                $budgetSubprojPad3 = str_pad($budgetSubprojOriginal, 3, '0', STR_PAD_LEFT);
                $budgetSubprojPad2 = str_pad($budgetSubprojOriginal, 2, '0', STR_PAD_LEFT);

                $possibleKeys = [
                    $record->object.'_'.$budgetSubprojPad3,
                    $record->object.'_'.$budgetSubprojOriginal,
                    $record->object.'_'.$budgetSubprojPad2,
                ];

                $originalKey = $record->object.'_'.$budgetSubprojOriginal;
                $fr66p = isset($supplementaryData[$originalKey]) ? $supplementaryData[$originalKey]->total_fr66p : 0;
                $fr66m = isset($supplementaryData[$originalKey]) ? $supplementaryData[$originalKey]->total_fr66m : 0;
                $supplementary = isset($supplementaryData[$originalKey]) ? $supplementaryData[$originalKey]->total_supplementary : 0;

                // Selected Month Values
                $debit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($debitData[$key])) {
                        $debit = $debitData[$key]->total_debit;
                        break;
                    }
                }

                $otherDeptDebit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($otherDeptDebitData[$key])) {
                        $otherDeptDebit = $otherDeptDebitData[$key]->total_other_dept_debit;
                        break;
                    }
                }

                $surcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($surchargesData[$key])) {
                        $surcharges = $surchargesData[$key]->total_surcharges;
                        break;
                    }
                }

                $otherDeptSurcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($otherDeptSurchargesData[$key])) {
                        $otherDeptSurcharges = $otherDeptSurchargesData[$key]->total_other_dept_surcharges;
                        break;
                    }
                }

                // Cumulative Values
                $cumulativeDebit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeDebitData[$key])) {
                        $cumulativeDebit = $cumulativeDebitData[$key]->total_cumulative_debit;
                        break;
                    }
                }

                $cumulativeOtherDeptDebit = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeOtherDeptDebitData[$key])) {
                        $cumulativeOtherDeptDebit = $cumulativeOtherDeptDebitData[$key]->total_cumulative_other_dept_debit;
                        break;
                    }
                }

                $cumulativeSurcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeSurchargesData[$key])) {
                        $cumulativeSurcharges = $cumulativeSurchargesData[$key]->total_cumulative_surcharges;
                        break;
                    }
                }

                $cumulativeOtherDeptSurcharges = 0;
                foreach ($possibleKeys as $key) {
                    if (isset($cumulativeOtherDeptSurchargesData[$key])) {
                        $cumulativeOtherDeptSurcharges = $cumulativeOtherDeptSurchargesData[$key]->total_cumulative_other_dept_surcharges;
                        break;
                    }
                }

                // Calculate Expenditures
                $netExpenditure = $debit + $otherDeptDebit - $surcharges - $otherDeptSurcharges;
                $cumulativeExpenditure = $cumulativeDebit + $cumulativeOtherDeptDebit - $cumulativeSurcharges - $cumulativeOtherDeptSurcharges;

                // Calculate Net Allocation
                $netAllocation = $record->allocation + $fr66p - $fr66m + $supplementary;

                // Calculate Balance = Net Allocation - Cumulative Expenditure
                $balance = $netAllocation - $cumulativeExpenditure;

                $record->fr66p = $fr66p;
                $record->fr66m = $fr66m;
                $record->supplementary = $supplementary;
                $record->debit = $debit;
                $record->other_dept_debit = $otherDeptDebit;
                $record->surcharges = $surcharges;
                $record->other_dept_surcharges = $otherDeptSurcharges;
                $record->net_expenditure = $netExpenditure;
                $record->cumulative_expenditure = $cumulativeExpenditure;
                $record->net_allocation = $netAllocation;
                $record->balance = $balance;
            }

            $totalNetAllocation = $totalAllocation + $totalFR66P - $totalFR66M + $totalSupplementary;
            $totalBalance = $totalNetAllocation - $totalCumulativeExpenditure;
        }

        // Create CSV file
        $filename = 'net-allocation-report-'.date('Y-m-d').'.csv';

        return response()->stream(
            function () use ($records, $totalAllocation, $totalFR66P, $totalFR66M, $totalSupplementary, $totalNetAllocation, $totalDebit, $totalOtherDeptDebit, $totalSurcharges, $totalOtherDeptSurcharges, $totalNetExpenditure, $totalCumulativeExpenditure, $totalBalance, $request) {
                $handle = fopen('php://output', 'w');

                // Add CSV headers
                fputcsv($handle, [
                    'S.No',
                    'Object Code',
                    'Object Name',
                    'Sub Project',
                    'Allocation (Budget)',
                    'FR66P (Total) (₹)',
                    'FR66M (Total) (₹)',
                    'Supplementary (Total) (₹)',
                    'DEBIT (₹)',
                    'OTHER DEPT DEBIT (₹)',
                    'SURCHARGES (₹)',
                    'OTHER DEPT SURCHARGES (₹)',
                    'NET EXPENDITURE (₹)',
                    'CUMULATIVE EXPENDITURE (₹)',
                    'NET ALLOCATION (₹)',
                    'BALANCE (₹)',
                ]);

                // Add data rows
                foreach ($records as $index => $record) {
                    fputcsv($handle, [
                        $index + 1,
                        $record->object,
                        $record->objname ?? 'N/A',
                        $record->subproj ?? 'N/A',
                        number_format($record->allocation, 2),
                        number_format($record->fr66p ?? 0, 2),
                        number_format($record->fr66m ?? 0, 2),
                        number_format($record->supplementary ?? 0, 2),
                        number_format($record->debit ?? 0, 2),
                        number_format($record->other_dept_debit ?? 0, 2),
                        number_format($record->surcharges ?? 0, 2),
                        number_format($record->other_dept_surcharges ?? 0, 2),
                        number_format($record->net_expenditure ?? 0, 2),
                        number_format($record->cumulative_expenditure ?? 0, 2),
                        number_format($record->net_allocation ?? $record->allocation, 2),
                        number_format($record->balance ?? 0, 2),
                    ]);
                }

                // Add totals row
                if ($request->filled('month')) {
                    fputcsv($handle, [
                        '',
                        '',
                        '',
                        'GRAND TOTAL:',
                        number_format($totalAllocation, 2),
                        number_format($totalFR66P, 2),
                        number_format($totalFR66M, 2),
                        number_format($totalSupplementary, 2),
                        number_format($totalDebit, 2),
                        number_format($totalOtherDeptDebit, 2),
                        number_format($totalSurcharges, 2),
                        number_format($totalOtherDeptSurcharges, 2),
                        number_format($totalNetExpenditure, 2),
                        number_format($totalCumulativeExpenditure, 2),
                        number_format($totalNetAllocation, 2),
                        number_format($totalBalance, 2),
                    ]);
                } else {
                    fputcsv($handle, [
                        '',
                        '',
                        '',
                        'GRAND TOTAL:',
                        number_format($totalAllocation, 2),
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ]);
                }

                fclose($handle);
            },
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]
        );
    }
}
