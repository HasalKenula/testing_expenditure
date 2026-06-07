<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyFincance extends Model
{
    //
    protected $table = 'monthly_fincances';

    protected $fillable = [
        'subject',
        'one_head',
        'month',
        'sn',
        'dr_cr_code',
        'two_head',
        'program',
        'project',
        'sub_project',
        'object',
        'item',
        'funding',
        'dr_cr',
        'cash_xe',
        'three_head',
        'imprest_acc_no',
        'cash',
        'xe'
    ];
}
