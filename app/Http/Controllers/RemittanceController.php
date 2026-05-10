<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class RemittanceController extends Controller
{
    public function index()
    {
        $data = Remittance::all();

        return view('remittance.index', compact('data'));
    }

    public function create()
    {
        return view('remittance.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'sender_name' => 'required',
            'receiver_name' => 'required',
            'amount' => 'required'
        ]);

        $obj = new Remittance();

        $obj->sender_name = $request->sender_name;
        $obj->receiver_name = $request->receiver_name;
        $obj->phone_number = $request->phone_number;
        $obj->amount = $request->amount;
        $obj->status = $request->status;
        $obj->transfer_date = $request->transfer_date;
        $obj->notes = $request->notes;

        $obj->save();

        return redirect('/remittances');
    }

    public function edit($id)
    {
        $row = Remittance::find($id);

        return view('remittance.edit', compact('row'));
    }

    public function update(Request $request)
    {
        $obj = Remittance::find($request->id);

        $obj->sender_name = $request->sender_name;
        $obj->receiver_name = $request->receiver_name;
        $obj->phone_number = $request->phone_number;
        $obj->amount = $request->amount;
        $obj->status = $request->status;
        $obj->transfer_date = $request->transfer_date;
        $obj->notes = $request->notes;

        $obj->save();

        return redirect('/remittances');
    }

    public function delete($id)
    {
        Remittance::find($id)->delete();

        return redirect('/remittances');
    }
}
