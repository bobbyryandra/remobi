<?php

namespace App\Http\Controllers;

use App\Models\GpsTrack;
use Illuminate\Http\Request;

class GpsTrackController extends Controller
{
    public function index(Request $request)
    {
        $query = GpsTrack::with('booking.unit');

        // Search by unit plat_nomor or booking no_booking
        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('booking', function ($bq) use ($search) {
                    $bq->where('no_booking', 'like', "%{$search}%")
                       ->orWhereHas('unit', fn($uq) => $uq->where('plat_nomor', 'like', "%{$search}%"));
                });
            });
        }
        if ($date = request('date')) {
            $query->whereDate('recorded_at', $date);
        }

        if ($request->filled('sort_by')) {
            $sortField = $request->get('sort_by', 'recorded_at');
            $sortDirection = $request->get('sort_direction', 'desc');
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('recorded_at', 'desc');
        }

        $gpsTracks = $query->paginate(50)->withQueryString();

        $stats = [
            'total'     => GpsTrack::count(),
            'hari_ini'  => GpsTrack::whereDate('recorded_at', today())->count(),
            'rata_speed' => round((float) GpsTrack::avg('speed'), 1),
            'bookings'  => GpsTrack::distinct('booking_id')->count('booking_id'),
        ];

        return view('gps-tracks.index', compact('gpsTracks', 'stats'));
    }

    public function show(string $id)
    {
        $gpsTrack = GpsTrack::with('booking')->findOrFail($id);

        return view('gps-tracks.show', compact('gpsTrack'));
    }
}
