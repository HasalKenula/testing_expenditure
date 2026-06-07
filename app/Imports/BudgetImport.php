<?php

namespace App\Imports;

use App\Models\BudgetRecord;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class BudgetImport implements ToModel, WithHeadingRow, WithCalculatedFormulas, SkipsEmptyRows
{
    
    
    public function model(array $row)
    {
        // Skip if row is completely empty
        if (!array_filter($row)) {
            return null;
        }
        
        // Get the amount field (case insensitive)
        $amount = $row['amount'] ?? $row['AMOUNT'] ?? null;
        
        // Remove Excel formulas
        if (is_string($amount)) {
            $amount = trim($amount);
            if (str_starts_with($amount, '=')) {
                $amount = null;
            }
        }
        
        // Skip if amount is null, zero, or "0.00"
        if (is_null($amount) || $amount == 0 || $amount == '0' || $amount == '0.00') {
            return null;
        }
        
        // Get head field - skip if head is also null/empty
        $head = $row['head'] ?? $row['HEAD'] ?? null;
        
        // Skip if there's no meaningful data (no head and no amount)
        if (is_null($head) && (is_null($amount) || $amount == 0)) {
            return null;
        }
        
        // Get other fields with null coalescing
        $program = $row['program'] ?? $row['PROGRAM'] ?? null;
        $project = $row['project'] ?? $row['PROJECT'] ?? null;
        $subproj = $row['subproj'] ?? $row['SUBPROJ'] ?? null;
        $object = $row['object'] ?? $row['OBJECT'] ?? null;
        $objDetail = $row['obj_detail'] ?? $row['OBJ_DETAIL'] ?? null;
        $funding = $row['funding'] ?? $row['FUNDING'] ?? null;
        $objname = $row['objname'] ?? $row['OBJNAME'] ?? null;
        
        // Skip if ALL fields are null/empty (extra safety)
        if (is_null($head) && is_null($program) && is_null($project) && 
            is_null($objname) && (is_null($amount) || $amount == 0)) {
            return null;
        }
        
        return new BudgetRecord([
            'head'       => $head,
            'program'    => $program,
            'project'    => $project,
            'subproj'    => $subproj,
            'object'     => $object,
            'obj_detail' => $objDetail,
            'funding'    => $funding,
            'objname'    => $objname,
            'amount'     => is_numeric($amount) ? $amount : null,
        ]);
}
}