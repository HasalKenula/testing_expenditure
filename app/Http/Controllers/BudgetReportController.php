<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\BudgetRecord;
// use Maatwebsite\Excel\Facades\Excel;
// use Barryvdh\DomPDF\Facade\Pdf;
// use App\Imports\BudgetImport;

// class BudgetReportController extends Controller
// {
//     //
//       public function index()
//     {
//         $records = BudgetRecord::all();

//         return view('budget.index', compact('records'));
//     }

//     // Upload Excel
//     public function upload(Request $request)
//     {
//         $request->validate([
//             'file' => 'required|mimes:xlsx,xls'
//         ]);

//         Excel::import(
//             new BudgetImport,
//             $request->file('file')
//         );

//         return redirect()->back()
//             ->with('success', 'Budget Excel imported successfully');
//     }

//     // Download PDF
//     public function downloadPDF()
//     {
//         $records = BudgetRecord::all();

//         $pdf = Pdf::loadView(
//             'budget.pdf',
//             compact('records')
//         );

//         return $pdf->download('budget-report.pdf');
//     }
// }




namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BudgetRecord;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Imports\BudgetImport;

class BudgetReportController extends Controller
{
    public function index(Request $request)
    {
        $query = BudgetRecord::query();
        
        // Apply filters if they exist
        if ($request->filled('head')) {
            $query->where('head', $request->head);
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
        
        if ($request->filled('objname')) {
            $query->where('objname', 'like', '%' . $request->objname . '%');
        }
        
        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', $request->min_amount);
        }
        
        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', $request->max_amount);
        }
        
        // Get unique values for filter dropdowns
        $heads = BudgetRecord::whereNotNull('head')->distinct()->orderBy('head')->pluck('head');
        $programs = BudgetRecord::whereNotNull('program')->distinct()->orderBy('program')->pluck('program');
        $projects = BudgetRecord::whereNotNull('project')->distinct()->orderBy('project')->pluck('project');
        $objects = BudgetRecord::whereNotNull('object')->distinct()->orderBy('object')->pluck('object');
        
        $records = $query->orderBy('head')->orderBy('program')->orderBy('project')->paginate(50);
        
        // Calculate totals
        $total_amount = $query->sum('amount');
        
        return view('budget.index', compact('records', 'heads', 'programs', 'projects', 'objects', 'total_amount', 'request'));
    }
    
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);
        
        try {
            Excel::import(new BudgetImport, $request->file('file'));
            return redirect()->back()->with('success', 'Budget Excel imported successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
    
    public function downloadPDF(Request $request)
    {
        $query = BudgetRecord::query();
        
        // Apply same filters for PDF
        if ($request->filled('head')) {
            $query->where('head', $request->head);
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
        
        if ($request->filled('objname')) {
            $query->where('objname', 'like', '%' . $request->objname . '%');
        }
        
        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', $request->min_amount);
        }
        
        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', $request->max_amount);
        }
        
        $records = $query->orderBy('head')->orderBy('program')->orderBy('project')->get();
        $total_amount = $query->sum('amount');
        
        $pdf = Pdf::loadView('budget.pdf', compact('records', 'total_amount'));
        return $pdf->download('budget-report.pdf');
    }
    
    public function clearFilters()
    {
        return redirect()->route('budget.index');
    }
}