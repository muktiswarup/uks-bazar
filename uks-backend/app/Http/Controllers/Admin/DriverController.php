<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    /**
     * Driver List
     */
    public function index()
    {
        $drivers = Driver::latest()->get();
        return view('admin.drivers.index', compact('drivers'));
    }


    /**
     * Change Driver Status (Active / Inactive)
     */
    public function changeStatus($id)
    {
        $driver = Driver::findOrFail($id);
        // Toggle Status
        $driver->status = ($driver->status == 1) ? 0 : 1;
        $driver->save();
        return redirect()->back()->with('success', 'Driver status updated successfully.');
    }
}
