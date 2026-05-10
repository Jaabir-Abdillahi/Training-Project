<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class ServerController extends Controller
{
    public function index()
    {
        return view('server.index');
    }

    public function list()
    {
        return Server::all();
    }

    public function store(Request $request)
    {
        $obj = new Server();

        $obj->name = $request->name;
        $obj->ip_address = $request->ip_address;
        $obj->department = $request->department;
        $obj->purchased_at = $request->purchased_at;

        $obj->save();

        return response()->json([
            'status' => 1,
            'message' => 'Saved Successfully'
        ]);
    }

    public function edit($id)
    {
        return Server::find($id);
    }

    public function update(Request $request)
    {
        $obj = Server::find($request->id);

        $obj->name = $request->name;
        $obj->ip_address = $request->ip_address;
        $obj->department = $request->department;
        $obj->purchased_at = $request->purchased_at;

        $obj->save();

        return response()->json([
            'status' => 1
        ]);
    }

    public function delete($id)
    {
        Server::find($id)->delete();

        return response()->json([
            'status' => 1
        ]);
    }
}
