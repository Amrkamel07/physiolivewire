<?php

namespace App\Livewire;

use App\Models\Reservation;
use App\Models\Patient;
use App\Models\Appointment;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ReservationManager extends Component
{
    use WithPagination;

    public $search = '';
    public $dateFilter = ''; // المتغير الجديد للفلترة بالتاريخ
    
    public $statusStyles = [
        'pending'   => 'bg-amber-100 text-amber-900 border-amber-200',
        'called'    => 'bg-blue-100 text-blue-900 border-blue-200',
        'converted' => 'bg-emerald-100 text-emerald-900 border-emerald-200',
        'cancelled' => 'bg-rose-100 text-rose-900 border-rose-200',
    ];
    // إعادة الترقيم للصفحة الأولى عند البحث أو تغيير التاريخ
    public function updatingSearch() { $this->resetPage(); }
    public function updatingDateFilter() { $this->resetPage(); }

    public function updateStatus($id, $status)
{
    // تحديث الحالة الأساسية
    $res = Reservation::find($id);
    $res->update(['status' => $status]);

    // إذا كانت الحالة المختارة هي "تم التحويل"
    if ($status === 'converted') {
        $this->convertToPatient($id);
    } else {
        // إذا تغيرت لحالة أخرى غير "تم التحويل"، نكتفي بإرسال التنبيه
        $this->dispatch('check-notifications');
    }
}
    public function convertToPatient($id)
    {
        $res = Reservation::findOrFail($id);
        $appointmentDate = $this->appointmentDateFromReservation($res);

        $existingPatient = Patient::where('phone', $res->phone)->first();

        if ($existingPatient) {
            Appointment::create([
                'patient_id' => $existingPatient->id,
                'appointment_date' => $appointmentDate,
                'status' => 'reserved',
                'amount' => 0,
            ]);
            $message = 'تم إضافة موعد جديد للمريض المسجل مسبقاً: ' . $existingPatient->name;
        } else {
            $newPatient = Patient::create([
                'name' => $res->name,
                'phone' => $res->phone,
                'body_part' => $res->pain_area,
                'total_sessions' => 0,
                'completed_sessions' => 0,
            ]);

            Appointment::create([
                'patient_id' => $newPatient->id,
                'appointment_date' => $appointmentDate,
                'status' => 'reserved',
                'amount' => 0,
            ]);
            $message = 'تم إنشاء ملف مريض جديد وإضافة موعد بنجاح';
        }

        $res->update(['status' => 'converted']);

        $this->dispatch('check-notifications');
        
        session()->flash('success', $message);
    }

    private function appointmentDateFromReservation(Reservation $reservation): Carbon
    {
        if (! $reservation->reservation_date) {
            return now();
        }

        return Carbon::parse($reservation->reservation_date . ' ' . ($reservation->reservation_time ?: '14:00'));
    }

    public function delete($id)
    {
        Reservation::find($id)->delete();

        $this->dispatch('check-notifications');
        session()->flash('success', 'تم حذف الحجز بنجاح');
    }
public function resetFilters()
{
    $this->reset(['search', 'dateFilter']);
    $this->resetPage(); 
}
    public function render()
    {
        $existingPhones = Patient::pluck('phone')->toArray();

        $query = Reservation::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->dateFilter) {
            $query->whereDate('created_at', $this->dateFilter);
        }

        return view('livewire.reservation-manager', [
            'reservations' => $query->latest()->paginate(10),
            'existingPhones' => $existingPhones
        ])->layout('layouts.app');
    }
}
