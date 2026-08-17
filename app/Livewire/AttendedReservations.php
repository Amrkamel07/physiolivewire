<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AttendedReservations extends Component
{
    public function completeAppointment($appointmentId)
    {
        DB::transaction(function () use ($appointmentId) {
            $appointment = Appointment::with('patient')->findOrFail($appointmentId);
            $oldStatus = $appointment->status;

            $transaction = Transaction::updateOrCreate(
                ['id' => $appointment->transaction_id],
                [
                    'amount' => $appointment->amount,
                    'type' => 'revenue',
                    'category' => 'جلسة علاج طبيعي',
                    'notes' => 'موعد رقم: ' . $appointment->id . ' - ' . ($appointment->patient?->name ?? ''),
                    'created_at' => $appointment->appointment_date,
                ]
            );

            $appointment->update([
                'status' => 'completed',
                'transaction_id' => $transaction->id,
            ]);

            if (
                $oldStatus !== 'completed' &&
                $appointment->patient &&
                $appointment->patient->completed_sessions < $appointment->patient->total_sessions
            ) {
                $appointment->patient->increment('completed_sessions');
            }
        });

        session()->flash('success', 'تم تغيير حالة الموعد إلى مكتمل وإنشاء المعاملة المالية.');
    }

    public function render()
    {
        return view('livewire.attended-reservations', [
            'appointments' => Appointment::with('patient')
                ->where('status', 'attended')
                ->latest()
                ->get(),
        ])->layout('layouts.app');
    }
}
