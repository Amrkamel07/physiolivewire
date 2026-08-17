<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Reservation;
use Livewire\WithPagination;
use Illuminate\Pagination\LengthAwarePaginator;

class UserProfile extends Component
{
    use WithPagination;
    
    // Profile Fields
    public $name, $email, $phone;
    
    // Security Fields
    public $current_password, $new_password, $new_password_confirmation;

    // Reservation Fields
    public $pain_area = 'Spine';
    public $reservation_date;

    // Language Fallback (Prevent potential missing variable issues if referenced)
    public $lang = 'en';

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->reservation_date = now()->addDay()->format('Y-m-d\TH:i');
    }

    // 1. تحديث البيانات الأساسية
    public function updateBasicInfo()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'required|unique:users,phone,' . Auth::id(),
        ]);

        Auth::user()->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);

        $this->dispatch('notify', 'Profile updated successfully!');
    }

    // 2. تحديث كلمة المرور
    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|min:8|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($this->new_password)
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        $this->dispatch('notify', 'Password changed successfully!');
    }

    // 3. تقديم طلب حجز
    public function submit()
    {
        $this->validate([
            'pain_area' => 'required|string',
            'reservation_date' => 'required|date|after_or_equal:today',
        ]);

        Reservation::create([
            'user_id' => Auth::id(),
            'name' => $this->name,
            'phone' => $this->phone,
            'pain_area' => $this->pain_area,
            'reservation_date' => $this->reservation_date,
            'status' => 'pending',
        ]);

        $this->reset(['reservation_date']);
        $this->dispatch('check-notifications'); 
        $this->dispatch('notify', 'Reservation request sent successfully!');
    }

    public function deleteAppointment($id)
    {
        $appointment = Appointment::where('id', $id)->first();
        
        if ($appointment) {
            if ($appointment->status === 'confirmed' || $appointment->status === 'reserved') {
                
                Reservation::where('phone', Auth::user()->phone)
                    ->whereDate('reservation_date', $appointment->appointment_date)
                    ->delete();

                $appointment->delete();
                $this->dispatch('notify', $this->lang === 'ar' ? 'تم حذف الموعد بنجاح' : 'Appointment deleted successfully');
            } else {
                $this->dispatch('notify', $this->lang === 'ar' ? 'لا يمكن حذف المواعيد المكتملة أو الملغاة' : 'Completed or cancelled appointments cannot be deleted');
            }
        }
    }

   public function render()
{
    $user = Auth::user();
    
    // Clean spaces from the user's phone
    $userPhone = trim($user->phone);

    // 1. Try finding the patient using the exact or trimmed phone number
    $patient = Patient::where('phone', $userPhone)->first();
    
    // 2. Robust Fallback: If not found, look for a phone number ending with the same digits (ignores country codes like +20)
    if (!$patient && strlen($userPhone) >= 10) {
        $lastTenDigits = substr($userPhone, -10);
        $patient = Patient::where('phone', 'LIKE', '%' . $lastTenDigits)->first();
    }
    
    if ($patient) {
        $appointments = Appointment::where('patient_id', $patient->id)
            ->latest()
            ->paginate(5, pageName: 'appointments-page');
    } else {
        $appointments = new LengthAwarePaginator([], 0, 5, 1, [
            'path' => request()->url(),
            'pageName' => 'appointments-page',
        ]);
    }

    return view('livewire.auth.user-profile', [
        'patient' => $patient,
        'appointments' => $appointments,
    ])->layout('layouts.app');
}
}