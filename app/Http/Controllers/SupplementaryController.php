<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupplementaryRecord;

class SupplementaryController extends Controller
{
    //
      public function index()
    {
        $records = SupplementaryRecord::latest()->paginate(50);

        return view(
            'supplementary.index',
            compact('records')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_number' => 'required',
            'year' => 'required',
            'month' => 'required',
        ]);

        SupplementaryRecord::create($request->all());

        return back()->with(
            'success',
            'Record Added Successfully'
        );
    }

    public function destroy($id)
    {
        SupplementaryRecord::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Record Deleted Successfully'
        );
    }
}
