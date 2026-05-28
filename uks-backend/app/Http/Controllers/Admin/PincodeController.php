<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pincode;
use Illuminate\Http\Request;

class PincodeController extends Controller
{
    public function index()
    {
        $pincodes = Pincode::latest()->get();
        return view('admin.pincode.index', compact('pincodes'));
    }

    public function create()
    {
        return view('admin.pincode.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pincode' => 'required|digits:6|unique:pincodes,pincode',
            'area_name' => 'required|string|max:255',
            'is_serviceable' => 'required|boolean'
        ]);

        Pincode::create([
            'pincode' => $request->pincode,
            'area_name' => $request->area_name,
            'is_serviceable' => $request->is_serviceable
        ]);

        return redirect()->route('pincode.index')->with('success', 'Pincode added successfully.');
    }

    public function edit($id)
    {
        $pincode = Pincode::findOrFail($id);
        return view('admin.pincode.edit', compact('pincode'));
    }

    public function update(Request $request, $id)
    {
        $pincode = Pincode::findOrFail($id);

        $request->validate([
            'pincode' => 'required|digits:6|unique:pincodes,pincode,' . $id,
            'area_name' => 'required|string|max:255',
            'is_serviceable' => 'required|boolean'
        ]);

        $pincode->update([
            'pincode' => $request->pincode,
            'area_name' => $request->area_name,
            'is_serviceable' => $request->is_serviceable
        ]);

        return redirect()->route('pincode.index')->with('success', 'Pincode updated successfully.');
    }

    public function destroy($id)
    {
        $pincode = Pincode::findOrFail($id);
        $pincode->delete();

        return redirect()->route('pincode.index')->with('success', 'Pincode deleted successfully.');
    }
}
