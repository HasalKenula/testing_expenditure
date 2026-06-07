<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
  
use Illuminate\Support\Facades\DB;

class NetAllocationController extends Controller
{
    //


    //  public function index(Request $request)
    // {
    //     // Get budget records with proper joins
    //     $query = DB::table('budget_records as b')
    //         ->leftJoin('supplementary_records as s', function ($join) {
    //             $join->on('b.head', '=', 's.head')
    //                 ->on('b.program', '=', 's.program')
    //                 ->on('b.project', '=', 's.project')
    //                 ->on('b.subproj', '=', 's.subproject')
    //                 ->on('b.object', '=', 's.object');
    //         })
    //         ->select(
    //             'b.head',
    //             'b.program',
    //             'b.project',
    //             'b.subproj',
    //             'b.object',
    //             'b.funding',
    //             'b.amount as allocation',
    //             DB::raw('COALESCE(s.fr66p, 0) as fr66p'),
    //             DB::raw('COALESCE(s.fr66m, 0) as fr66m'),
    //             DB::raw('COALESCE(s.supplementary_amount, 0) as supplementary'),
    //             DB::raw('
    //                 COALESCE(b.amount, 0) 
    //                 + COALESCE(s.fr66p, 0) 
    //                 - COALESCE(s.fr66m, 0) 
    //                 + COALESCE(s.supplementary_amount, 0) 
    //                 as net_allocation
    //             ')
    //         );

    //     // Apply filters
    //     if ($request->head) {
    //         $query->where('b.head', 'like', '%' . $request->head . '%');
    //     }
    //     if ($request->program) {
    //         $query->where('b.program', 'like', '%' . $request->program . '%');
    //     }
    //     if ($request->project) {
    //         $query->where('b.project', 'like', '%' . $request->project . '%');
    //     }
    //     if ($request->object) {
    //         $query->where('b.object', 'like', '%' . $request->object . '%');
    //     }
    //     if ($request->funding) {
    //         $query->where('b.funding', 'like', '%' . $request->funding . '%');
    //     }

    //     // Group by all non-aggregated fields
    //     $query->groupBy(
    //         'b.head',
    //         'b.program',
    //         'b.project',
    //         'b.subproj',
    //         'b.object',
    //         'b.funding',
    //         'b.amount',
    //         's.fr66p',
    //         's.fr66m',
    //         's.supplementary_amount'
    //     );

    //     // Get unique values for filter dropdowns
    //     $heads = DB::table('budget_records')->distinct()->pluck('head');
    //     $programs = DB::table('budget_records')->distinct()->pluck('program');
    //     $projects = DB::table('budget_records')->distinct()->pluck('project');
    //     $objects = DB::table('budget_records')->distinct()->pluck('object');

    //     // Get paginated results
    //     $records = $query->paginate(50);

    //     // Calculate total net allocation
    //     $totalNetAllocation = DB::table('budget_records as b')
    //         ->leftJoin('supplementary_records as s', function ($join) {
    //             $join->on('b.head', '=', 's.head')
    //                 ->on('b.program', '=', 's.program')
    //                 ->on('b.project', '=', 's.project')
    //                 ->on('b.subproj', '=', 's.subproject')
    //                 ->on('b.object', '=', 's.object');
    //         })
    //         ->select(DB::raw('
    //             SUM(
    //                 COALESCE(b.amount, 0) 
    //                 + COALESCE(s.fr66p, 0) 
    //                 - COALESCE(s.fr66m, 0) 
    //                 + COALESCE(s.supplementary_amount, 0)
    //             ) as total
    //         '))
    //         ->value('total') ?? 0;

    //     return view('net-allocation.index', compact('records', 'heads', 'programs', 'projects', 'objects', 'totalNetAllocation'));
    // }


     public function index(Request $request)
    {
        // First, get all budget records
        $budgetQuery = DB::table('budget_records as b');
        
        // Apply filters to budget records
        if ($request->head) {
            $budgetQuery->where('b.head', 'like', '%' . $request->head . '%');
        }
        if ($request->program) {
            $budgetQuery->where('b.program', 'like', '%' . $request->program . '%');
        }
        if ($request->project) {
            $budgetQuery->where('b.project', 'like', '%' . $request->project . '%');
        }
        if ($request->object) {
            $budgetQuery->where('b.object', 'like', '%' . $request->object . '%');
        }
        if ($request->funding) {
            $budgetQuery->where('b.funding', 'like', '%' . $request->funding . '%');
        }
        
        $budgetRecords = $budgetQuery->get();
        
        // Get all supplementary records and aggregate them by the key fields
        $supplementaryAggregated = DB::table('supplementary_records')
            ->select(
                'head',
                'program',
                'project',
                'subproject',
                'object',
                DB::raw('COALESCE(SUM(fr66p), 0) as total_fr66p'),
                DB::raw('COALESCE(SUM(fr66m), 0) as total_fr66m'),
                DB::raw('COALESCE(SUM(supplementary_amount), 0) as total_supplementary')
            )
            ->groupBy('head', 'program', 'project', 'subproject', 'object')
            ->get()
            ->keyBy(function ($item) {
                return $item->head . '|' . $item->program . '|' . $item->project . '|' . $item->subproject . '|' . $item->object;
            });
        
        // Combine budget records with aggregated supplementary data
        $netAllocations = [];
        $totalNet = 0;
        
        foreach ($budgetRecords as $budget) {
            $key = $budget->head . '|' . $budget->program . '|' . $budget->project . '|' . $budget->subproj . '|' . $budget->object;
            
            $fr66p = 0;
            $fr66m = 0;
            $supplementary = 0;
            
            if (isset($supplementaryAggregated[$key])) {
                $fr66p = $supplementaryAggregated[$key]->total_fr66p;
                $fr66m = $supplementaryAggregated[$key]->total_fr66m;
                $supplementary = $supplementaryAggregated[$key]->total_supplementary;
            }
            
            $netAllocation = ($budget->amount ?? 0) + ($fr66p - $fr66m) + $supplementary;
            $totalNet += $netAllocation;
            
            $netAllocations[] = (object) [
                'head' => $budget->head,
                'program' => $budget->program,
                'project' => $budget->project,
                'subproj' => $budget->subproj,
                'object' => $budget->object,
                'funding' => $budget->funding ?? '-',
                'allocation' => $budget->amount ?? 0,
                'fr66p' => $fr66p,
                'fr66m' => $fr66m,
                'supplementary' => $supplementary,
                'net_allocation' => $netAllocation,
            ];
        }
        
        // Get unique values for filter dropdowns
        $heads = DB::table('budget_records')->distinct()->pluck('head');
        $programs = DB::table('budget_records')->distinct()->pluck('program');
        $projects = DB::table('budget_records')->distinct()->pluck('project');
        $objects = DB::table('budget_records')->distinct()->pluck('object');
        
        // Convert to collection and paginate
        $collection = collect($netAllocations);
        $perPage = 50;
        $currentPage = request()->get('page', 1);
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $collection->forPage($currentPage, $perPage),
            $collection->count(),
            $perPage,
            $currentPage,
            ['path' => route('netallocation.index')]
        );
        
        return view('net-allocation.index', compact('paginated', 'heads', 'programs', 'projects', 'objects', 'totalNet'));
    }
}

