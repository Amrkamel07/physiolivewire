<?php

namespace App\Livewire;

use App\Models\AppSetting;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Transaction; 
use Livewire\Component;
use Livewire\WithPagination;

class AppointmentManager extends Component
{
    use WithPagination;

    // Filters
    public $search = '', $filterStatus = '', $filterDate = '';
    
    // UI State
    public $showForm = false;
    public $appointmentId = null;
    public $showAmountSetting = false;

    // Form Fields
    public $patient_id, $appointment_date, $status = 'reserved', $amount;
    public $defaultAppointmentAmount = 0;

    protected $rules = [
        'patient_id' => 'required|exists:patients,id',
        'appointment_date' => 'required',
        'status' => 'required|in:reserved,confirmed,attended,completed,cancelled',
        'amount' => 'required|numeric|min:0',
    ];

    public function mount()
    {
        $this->defaultAppointmentAmount = AppSetting::getValue('default_appointment_amount', 0);
        $this->amount = $this->defaultAppointmentAmount;
        $this->appointment_date = now()->format('Y-m-d\TH:i');
    }

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterStatus() { $this->resetPage(); }
    public function updatingFilterDate() { $this->resetPage(); }

    public function toggleForm($id = null)
    {
        if ($id) {
            if ($this->showForm && $this->appointmentId == $id) {
                $this->resetInput();
            } else {
                $app = Appointment::findOrFail($id);
                $this->appointmentId = $id;
                $this->patient_id = $app->patient_id;
                $this->appointment_date = $app->appointment_date->format('Y-m-d\TH:i');
                $this->status = $app->status;
                $this->amount = $app->amount;
                $this->showForm = true;
                $this->resetValidation();
            }
        } else {
            if ($this->showForm && !$this->appointmentId) {
                $this->resetInput();
            } else {
                $this->resetInput();
                $this->showForm = true;
                $this->amount = $this->defaultAppointmentAmount;
            }
        }
    }

    public function resetInput()
    {
        $this->reset(['patient_id', 'appointmentId', 'amount', 'showForm']);
        $this->status = 'reserved';
        $this->amount = $this->defaultAppointmentAmount;
        $this->appointment_date = now()->format('Y-m-d\TH:i');
        $this->resetValidation();
    }

    public function toggleAmountSetting()
    {
        $this->showAmountSetting = ! $this->showAmountSetting;
        $this->defaultAppointmentAmount = AppSetting::getValue('default_appointment_amount', 0);
        $this->resetValidation('defaultAppointmentAmount');
    }

    public function saveAmountSetting()
    {
        $this->validate([
            'defaultAppointmentAmount' => 'required|numeric|min:0',
        ]);

        AppSetting::setValue('default_appointment_amount', $this->defaultAppointmentAmount);

        if (! $this->appointmentId) {
            $this->amount = $this->defaultAppointmentAmount;
        }

        $this->showAmountSetting = false;
        $this->dispatch('notify', 'تم حفظ مبلغ المواعيد الجديدة بنجاح');
    }

    public function save()
    {
        $this->validate();

        $app = Appointment::updateOrCreate(
            ['id' => $this->appointmentId],
            [
                'patient_id' => $this->patient_id,
                'appointment_date' => $this->appointment_date,
                'status' => $this->status,
                'amount' => $this->amount,
            ]
        );

        $this->syncMoney($app);
        $this->resetInput();
        $this->dispatch('notify', 'تم الحفظ والمزامنة المالية بنجاح');
    }

    public function updateStatus($id, $newStatus)
{
    $app = Appointment::findOrFail($id);

    // prevent duplicate increment
    $oldStatus = $app->status;

    $app->update([
        'status' => $newStatus
    ]);

    // increase completed sessions only once
    if ($newStatus === 'completed' && $oldStatus !== 'completed') {

        $patient = Patient::find($app->patient_id);

        if (
            $patient &&
            $patient->completed_sessions < $patient->total_sessions
        ) {
            $patient->increment('completed_sessions');
        }
    }

    $this->syncMoney($app);

    $this->dispatch('notify', 'تم تحديث الحالة بنجاح');
}

    private function syncMoney($app)
    {
        if ($app->status === 'completed') {
            $trans = Transaction::updateOrCreate(
                ['id' => $app->transaction_id],
                [
                    'amount' => $app->amount, 
                    'type' => 'revenue', 
                    'category' => 'جلسة علاج طبيعي', 
                    'notes' => 'موعد رقم: '.$app->id,
                    'created_at' => $app->appointment_date,
                ]
            );
            $app->update(['transaction_id' => $trans->id]);
        } elseif ($app->transaction_id) {
            Transaction::find($app->transaction_id)?->delete();
            $app->update(['transaction_id' => null]);
        }
    }

    public function delete($id)
    {
        $app = Appointment::findOrFail($id);
        if ($app->transaction_id) Transaction::find($app->transaction_id)?->delete();
        $app->delete();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filterStatus', 'filterDate']);
        $this->resetPage();
    }

    public function filterToday()
    {
        $this->filterDate = now()->timezone('Africa/Cairo')->toDateString();
        $this->resetPage();
    }

    public function render()
    {
        $statsQuery = Appointment::query()
            ->when($this->filterDate, fn($q) => $q->whereDate('appointment_date', $this->filterDate));

        $statusCounts = $statsQuery
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('livewire.appointment-manager', [
            'appointments' => Appointment::with('patient')
                ->when($this->search, fn($q) => $q->whereHas('patient', fn($p) => $p->where('name', 'like', "%{$this->search}%")))
                ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
                ->when($this->filterDate, fn($q) => $q->whereDate('appointment_date', $this->filterDate))
                ->latest()->paginate(10),
            'patients' => Patient::orderBy('name')->get(),
            'statusStats' => [
                'total' => $statusCounts->sum(),
                'reserved' => $statusCounts->get('reserved', 0),
                'confirmed' => $statusCounts->get('confirmed', 0),
                'attended' => $statusCounts->get('attended', 0),
                'completed' => $statusCounts->get('completed', 0),
                'cancelled' => $statusCounts->get('cancelled', 0),
            ],
        ])->layout('layouts.app');
    }
}
