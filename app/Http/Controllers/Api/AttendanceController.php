<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\HRE\Attendance;
use App\Http\Controllers\Controller;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|string',
            'device_id' => 'required|string',
            'scan_type' => 'required|in:fingerprint,face',
            'scan_time' => 'required|date',
            'status' => 'required|in:check_in,check_out',
        ]);

        $user = User::where('employee_id', $validated['employee_id'])->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'device_id' => $validated['device_id'],
            'scan_type' => $validated['scan_type'],
            'scan_time' => $validated['scan_time'],
            'status' => $validated['status'],
        ]);

        return response()->json(['message' => 'Attendance recorded', 'data' => $attendance], 201);
    }
}
