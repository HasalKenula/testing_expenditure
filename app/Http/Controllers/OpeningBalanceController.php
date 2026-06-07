<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OpeningBalance;

class OpeningBalanceController extends Controller
{
    //

     public function index()
    {
        $records = OpeningBalance::latest()->get();

        return view(
            'opening_balance.index',
            compact('records')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'head' => 'required',
            'year' => 'required',
            'opening_balance' => 'required|numeric'
        ]);

        OpeningBalance::create($request->all());

        return back()->with(
            'success',
            'Opening Balance Added Successfully'
        );
    }

    public function edit($id)
    {
        $record = OpeningBalance::findOrFail($id);

        return response()->json($record);
    }

    public function update(Request $request, $id)
    {
        $record = OpeningBalance::findOrFail($id);

        $record->update([
            'head' => $request->head,
            'year' => $request->year,
            'opening_balance' => $request->opening_balance,
        ]);

        return back()->with(
            'success',
            'Updated Successfully'
        );
    }

    public function destroy($id)
    {
        OpeningBalance::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Deleted Successfully'
        );
    }
}
