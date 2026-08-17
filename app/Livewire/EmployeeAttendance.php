<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Attendance;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class EmployeeAttendance extends Component
{
    private $clinicLat = 30.10027; 
    private $clinicLng = 31.24522;
    private $allowedDistance = 0.5; // 500 meters

    /**
     * Handles the logic for checking in/out
     */
    public function toggleAttendance($id, $lat, $lng)
    {
        $currentUser = Auth::user();

        // SECURITY: If not admin, you can ONLY toggle your own ID
        if ($currentUser->role !== 'admin' && $currentUser->id !== (int)$id) {
            $this->dispatch('show-toast', [
                'type' => 'error', 
                'message' => "غير مسموح لك بتسجيل الحضور لموظف آخر."
            ]);
            return;
        }

        if (!$id || !$lat || !$lng) {
            $this->dispatch('show-toast', [
                'type' => 'warning', 
                'message' => "عذراً، لم يتم الحصول على إحداثيات الموقع بشكل صحيح."
            ]);
            return;
        }

        $today = now()->toDateString();
        $employee = User::find($id);

        if (!$employee) return;

        $distance = $this->calculateDistance($lat, $lng, $this->clinicLat, $this->clinicLng);
        $isNear = $distance <= $this->allowedDistance;

        $attendance = Attendance::where('user_id', $id)
            ->where('attendance_date', $today)
            ->first();

        if ($attendance) {
            $attendance->delete();
            $this->dispatch('show-toast', [
                'type' => 'info',
                'message' => "تم حذف سجل الحضور"
            ]);
        } else {
            Attendance::create([
                'user_id' => $id,
                'attendance_date' => $today,
                'check_in_time' => now(),
                'is_present' => true,
                'is_near_clinic' => $isNear,
                'lat' => $lat,
                'lng' => $lng
            ]);

            $statusMessage = $isNear ? "داخل نطاق العيادة ✅" : "خارج نطاق العيادة ⚠️";
            $this->dispatch('show-toast', [
                'type' => $isNear ? 'info' : 'warning',
                'message' => "تم تسجيل حضور {$employee->name} - {$statusMessage}"
            ]);
        }
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    public function render()
    {
        $user = Auth::user();

        // If admin: see all staff. If not: see only self.
        $employees = ($user->role === 'admin') 
            ? User::whereIn('role', ['doctor', 'receptionist', 'admin'])->get()
            : User::where('id', $user->id)->get();

        return view('livewire.employee-attendance', [
            'employees' => $employees
        ])->layout('layouts.app');
    }
}
