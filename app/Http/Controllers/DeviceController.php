<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::all();
        return view('welcome', compact('devices'));
    }

    public function toggle($id)
    {
        $device = Device::findOrFail($id);
        $device->status = $device->status == 1 ? 0 : 1;
        $device->save();

        return response()->json(['status' => $device->status]);
    }
}
