<?php

namespace App\Http\Controllers;

use App\Models\GpsDevice;
use App\Models\Unit;
use Illuminate\Http\Request;

class GpsDeviceController extends Controller
{
    public function index()
    {
        $query = GpsDevice::with('unit');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('device_id', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhereHas('unit', fn($uq) => $uq->where('plat_nomor', 'like', "%{$search}%"));
            });
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $gpsDevices = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'   => GpsDevice::count(),
            'active'  => GpsDevice::where('status', 'active')->count(),
            'inactive' => GpsDevice::where('status', 'inactive')->count(),
            'maintenance' => GpsDevice::where('status', 'maintenance')->count(),
        ];

        return view('gps-devices.index', compact('gpsDevices', 'stats'));
    }

    public function create()
    {
        $units = Unit::all();
        return view('gps-devices.create', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'device_id' => 'required|string|max:50|unique:gps_devices,device_id',
            'phone_number' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,offline,maintenance',
        ]);

        GpsDevice::create($validated);

        session()->flash('success', 'GPS Device berhasil ditambahkan.');
        return redirect()->route('gps-devices.index');
    }

    public function show(string $id)
    {
        $gpsDevice = GpsDevice::with('unit')->findOrFail($id);
        return view('gps-devices.show', compact('gpsDevice'));
    }

    public function edit(string $id)
    {
        $gpsDevice = GpsDevice::findOrFail($id);
        $units = Unit::all();
        return view('gps-devices.edit', compact('gpsDevice', 'units'));
    }

    public function update(Request $request, string $id)
    {
        $gpsDevice = GpsDevice::findOrFail($id);

        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
            'device_id' => 'required|string|max:50|unique:gps_devices,device_id,' . $gpsDevice->id,
            'phone_number' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,offline,maintenance',
        ]);

        $gpsDevice->update($validated);

        session()->flash('success', 'GPS Device berhasil diperbarui.');
        return redirect()->route('gps-devices.index');
    }

    public function destroy(string $id)
    {
        $gpsDevice = GpsDevice::findOrFail($id);
        $gpsDevice->delete();

        session()->flash('success', 'GPS Device berhasil dihapus.');
        return redirect()->route('gps-devices.index');
    }
}
