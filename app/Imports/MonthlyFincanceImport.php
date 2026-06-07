<?php

namespace App\Imports;

use App\Models\MonthlyFincance;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MonthlyFincanceImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new MonthlyFincance([

            'subject' => $row['subject'] ?? null,

            'one_head' => $row['one_head'] ?? null,

            'month' => $row['month'] ?? null,

            'sn' => $row['sn'] ?? null,

            'dr_cr_code' => $row['dr_cr_code'] ?? null,

            'two_head' => $row['two_head'] ?? null,

            'program' => $row['program'] ?? null,

            'project' => $row['project'] ?? null,

            'sub_project' => $row['sub_project'] ?? null,

            'object' => $row['object'] ?? null,

            'item' => $row['item'] ?? null,

            'funding' => $row['funding'] ?? null,

            'dr_cr' => $row['dr_cr'] ?? null,

            'cash_xe' => $row['cash_xe'] ?? 0,

            'three_head' => $row['three_head'] ?? null,

            'imprest_acc_no' => $row['imprest_acc_no'] ?? null,

            'cash' => $row['cash'] ?? 0,

            'xe' => $row['xe'] ?? 0,
        ]);
    }
}