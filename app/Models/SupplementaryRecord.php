<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplementaryRecord extends Model
{
    //
     protected $fillable = [
        'order_number',
        'year',
        'month',
        'head',
        'program',
        'project',
        'subproject',
        'object',
        'subobject',
        'fr66p',
        'fr66m',
        'supplementary_amount'
    ];
}
