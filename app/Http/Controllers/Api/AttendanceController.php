<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\OfficeLocation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    /**
     * Validasi jarak antara 2 koordinat GPS (dalam meter)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // dalam meter

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos($latFrom) * cos($latTo) *
            sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // Hasil dalam meter
    }

    /**
     * Get lokasi kantor aktif
     */
    public function getOfficeLocation()
    {
        $location = OfficeLocation::where('is_active', true)->first();

        if (!$location) {
            return response()->json([
                'message' => 'Lokasi kantor belum diatur',
            ], 404);
        }

        return response()->json([
            'office_location' => [
                'id' => $location->id,
                'name' => $location->name,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                'radius' => $location->radius,
                'work_start_time' => $location->work_start_time,
                'work_end_time' => $location->work_end_time,
            ],
        ]);
    }

    /**
     * Check In (Absen Masuk)
     */
    public function checkIn(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'required|image|max:2048', // Max 2MB
        ]);

        $employee = $request->user();
        $today = Carbon::today();

        // Cek apakah sudah absen hari ini
        $existingAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if ($existingAttendance && $existingAttendance->check_in) {
            return response()->json([
                'message' => 'Anda sudah melakukan check in hari ini',
            ], 422);
        }

        // Ambil lokasi kantor
        $officeLocation = OfficeLocation::where('is_active', true)->first();

        if (!$officeLocation) {
            return response()->json([
                'message' => 'Lokasi kantor belum diatur',
            ], 404);
        }

        // Validasi jarak
        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $officeLocation->latitude,
            $officeLocation->longitude
        );

        if ($distance > $officeLocation->radius) {
            return response()->json([
                'message' => 'Anda berada di luar radius kantor',
                'distance' => round($distance, 2),
                'max_radius' => $officeLocation->radius,
            ], 422);
        }

        // Upload foto
        $photoPath = $request->file('photo')->store('attendance-photos', 'public');

        // Tentukan status (telat atau hadir)
        $currentTime = Carbon::now()->format('H:i:s');
        $status = $currentTime <= $officeLocation->work_start_time ? 'hadir' : 'telat';

        // Simpan data presensi
        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'check_in' => Carbon::now(),
            'check_in_photo' => $photoPath,
            'check_in_latitude' => $request->latitude,
            'check_in_longitude' => $request->longitude,
            'status' => $status,
        ]);

        return response()->json([
            'message' => 'Check in berhasil',
            'attendance' => [
                'id' => $attendance->id,
                'date' => $attendance->date,
                'check_in' => $attendance->check_in,
                'status' => $attendance->status,
                'distance' => round($distance, 2) . ' meter',
            ],
        ]);
    }

    /**
     * Check Out (Absen Pulang)
     */
    public function checkOut(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'required|image|max:2048',
        ]);

        $employee = $request->user();
        $today = Carbon::today();

        // Cek apakah sudah check in
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in) {
            return response()->json([
                'message' => 'Anda belum melakukan check in hari ini',
            ], 422);
        }

        if ($attendance->check_out) {
            return response()->json([
                'message' => 'Anda sudah melakukan check out hari ini',
            ], 422);
        }

        // Ambil lokasi kantor
        $officeLocation = OfficeLocation::where('is_active', true)->first();

        // Validasi jarak
        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $officeLocation->latitude,
            $officeLocation->longitude
        );

        if ($distance > $officeLocation->radius) {
            return response()->json([
                'message' => 'Anda berada di luar radius kantor',
                'distance' => round($distance, 2),
                'max_radius' => $officeLocation->radius,
            ], 422);
        }

        // Upload foto
        $photoPath = $request->file('photo')->store('attendance-photos', 'public');

        // Update data presensi
        $attendance->update([
            'check_out' => Carbon::now(),
            'check_out_photo' => $photoPath,
            'check_out_latitude' => $request->latitude,
            'check_out_longitude' => $request->longitude,
        ]);

        return response()->json([
            'message' => 'Check out berhasil',
            'attendance' => [
                'id' => $attendance->id,
                'date' => $attendance->date,
                'check_in' => $attendance->check_in,
                'check_out' => $attendance->check_out,
                'status' => $attendance->status,
                'distance' => round($distance, 2) . ' meter',
            ],
        ]);
    }

    /**
     * Get history presensi
     */
    public function history(Request $request)
    {
        $employee = $request->user();

        $attendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get()
            ->map(function ($attendance) {
                return [
                    'id' => $attendance->id,
                    'date' => $attendance->date->format('Y-m-d'),
                    'check_in' => $attendance->check_in ? $attendance->check_in->format('H:i:s') : null,
                    'check_out' => $attendance->check_out ? $attendance->check_out->format('H:i:s') : null,
                    'status' => $attendance->status,
                    'check_in_photo' => $attendance->check_in_photo ? asset('storage/' . $attendance->check_in_photo) : null,
                    'check_out_photo' => $attendance->check_out_photo ? asset('storage/' . $attendance->check_out_photo) : null,
                ];
            });

        return response()->json([
            'attendances' => $attendances,
        ]);
    }

    /**
     * Get status presensi hari ini
     */
    public function todayStatus(Request $request)
    {
        $employee = $request->user();
        $today = Carbon::today();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        $officeLocation = OfficeLocation::where('is_active', true)->first();

        return response()->json([
            'has_checked_in' => $attendance && $attendance->check_in ? true : false,
            'has_checked_out' => $attendance && $attendance->check_out ? true : false,
            'attendance' => $attendance ? [
                'check_in' => $attendance->check_in ? $attendance->check_in->format('H:i:s') : null,
                'check_out' => $attendance->check_out ? $attendance->check_out->format('H:i:s') : null,
                'status' => $attendance->status,
            ] : null,
            'office_hours' => $officeLocation ? [
                'work_start_time' => $officeLocation->work_start_time,
                'work_end_time' => $officeLocation->work_end_time,
            ] : null,
        ]);
    }
}
