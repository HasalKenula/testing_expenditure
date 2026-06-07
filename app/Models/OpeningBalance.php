<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpeningBalance extends Model
{
    //
    protected $fillable = [
        'head',
        'year',
        'opening_balance'
    ];
}
