<?php

namespace App\Imports;

use App\Models\FinanceRecord;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithStartRow;

class FinanceImport implements ToModel, SkipsEmptyRows, WithStartRow
{
    /**
     * @return int
     */
    public function startRow(): int
    {
        return 1;
    }

    public function model(array $row)
    {
        // Skip empty rows
        if (!array_filter($row)) {
            return null;
        }

        // Map columns based on position in CSV (0-indexed array)
        return new FinanceRecord([
            'subject'         => $row[0] ?? null,      // Column 1: S
            'head'            => $row[1] ?? null,      // Column 2: 322
            'month'           => $row[2] ?? null,      // Column 3: 4
            's_no'            => $row[3] ?? null,      // Column 4: 1,2,3...
            'dr_cr_code'      => $row[4] ?? null,      // Column 5: 1000
            'head_code'       => $row[5] ?? null,      // Column 6: 300,304,311...
            'program'         => $row[6] ?? null,      // Column 7: 03
            'project'         => $row[7] ?? null,      // Column 8: 01,02,03...
            'sub_project'     => $row[8] ?? null,      // Column 9: 000,009,012...
            'object'          => $row[9] ?? null,      // Column 10: 1303,2005...
            'item'            => $row[10] ?? null,     // Column 11: 000
            'funding'         => $row[11] ?? null,     // Column 12: 11
            'dr_cr'           => $row[12] ?? null,     // Column 13: DR/CR
            'cash_xe'         => $row[13] ?? null,     // Column 14: 160891.87
            'head_account'    => $row[14] ?? null,     // Column 15: 322
            'imprest_acc_no'  => $row[15] ?? null,     // Column 16: 26
            // Index 16 is skipped (extra field in CSV)
            'cash'            => $row[16] ?? null,     // Column 18: 160891.87
            'xe'              => $row[17] ?? null,     // Column 19: 0.00
        ]);
    }
}