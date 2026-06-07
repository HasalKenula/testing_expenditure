<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use App\Imports\EmployeesImport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;


use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    //
    public function index()
    {
        $employees = Employee::all();

        return view('employees.index', compact('employees'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(
            new EmployeesImport,
            $request->file('file')
        );

        return redirect()->back()
            ->with('success', 'Excel imported successfully');
    }

    public function downloadPDF()
    {
        $employees = Employee::all();

        $pdf = Pdf::loadView(
            'employees.pdf',
            compact('employees')
        );

        return $pdf->download('employees.pdf');
    }
}
