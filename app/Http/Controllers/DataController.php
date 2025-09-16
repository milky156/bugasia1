<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Demo;

class DataController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
        ]);

        Demo::create([
            'first_name' => $validated['firstName'],
            'last_name' => $validated['lastName'],
        ]);

        return response()->json(['message' => 'Data saved successfully!'], 200);
    }

    public function fetchData()
    {
        $data = Demo::all();
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
        ]);

        $record = Demo::findOrFail($id);
        $record->first_name = $validated['firstName'];
        $record->last_name = $validated['lastName'];
        $record->save();

        return response()->json(['message' => 'Data updated successfully!'], 200);
    }

    public function destroy($id)
    {
        $record = Demo::findOrFail($id);
        $record->delete();

        return response()->json(['message' => 'Data deleted successfully!'], 200);
    }
}
