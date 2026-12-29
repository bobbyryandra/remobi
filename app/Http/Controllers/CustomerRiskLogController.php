<?php

namespace App\Http\Controllers;

use App\Models\CustomerRiskLog;
use Illuminate\Http\Request;

class CustomerRiskLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $level = $request->get('level');

        $query = CustomerRiskLog::with(['customer', 'changedBy']);

        if ($search) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        }

        if ($level) {
            $query->where('new_level', $level);
        }

        $logs = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => CustomerRiskLog::count(),
            'high' => CustomerRiskLog::where('new_level', 'high')->count(),
            'medium' => CustomerRiskLog::where('new_level', 'medium')->count(),
            'low' => CustomerRiskLog::where('new_level', 'low')->count(),
        ];

        return view('customer-risk-logs.index', compact('logs', 'stats'));
    }

    public function show(string $id)
    {
        $customerRiskLog = CustomerRiskLog::with('customer')->findOrFail($id);
        return view('customer-risk-logs.show', ['log' => $customerRiskLog]);
    }
}
