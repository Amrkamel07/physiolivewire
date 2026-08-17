<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Equipment;
use App\Models\Reservation;
use App\Models\Transaction; 
use App\Models\Offer; 

use Carbon\Carbon;
use Livewire\Attributes\On; 

class Dashboard extends Component
{
    public $view = 'stats';
    public $lastPendingCount = 0;

    public function mount()
    {
        $this->lastPendingCount = Reservation::where('status', 'pending')->count();
    }

    public function setView($viewName)
    {
        $this->view = $viewName;
    }

    private function getLocalTime()
    {
        return now()->timezone('Africa/Cairo');
    }

    public function refreshNotificationCount()
{
    $currentCount = Reservation::where('status', 'pending')->count();
    
    if ($currentCount > $this->lastPendingCount) {
        $newRes = Reservation::where('status', 'pending')->latest()->first();
        
        // تعديل الاسم والبيانات لتطابق الـ Script
        $this->dispatch('show-toast', [
            'type'    => 'info',
            'message' => 'حجز جديد من: ' . ($newRes->name ?? 'غير مسمى'),
        ]);
    }
    
    $this->lastPendingCount = $currentCount;
}

    #[On('check-notifications')]
    public function checkNotifications()
    {
        $this->refreshNotificationCount();
    }

    public function render()
    {
        $localNow = $this->getLocalTime();
        $today = $localNow->format('Y-m-d');
        $month = $localNow->month;
        $year = $localNow->year;

        $totalRevenueAll = Transaction::where('type', 'revenue')->sum('amount') ?? 0;
        $totalExpenseAll = Transaction::where('type', 'expense')->sum('amount') ?? 0;

        $revenueToday = Transaction::where('type', 'revenue')->whereDate('created_at', $today)->sum('amount') ?? 0;
        $expensesToday = Transaction::where('type', 'expense')->whereDate('created_at', $today)->sum('amount') ?? 0;
        
        $revenueMonth = Transaction::where('type', 'revenue')->whereMonth('created_at', $month)->whereYear('created_at', $year)->sum('amount') ?? 0;
        $expensesMonth = Transaction::where('type', 'expense')->whereMonth('created_at', $month)->whereYear('created_at', $year)->sum('amount') ?? 0;
        
        $revenueYear = Transaction::where('type','revenue')->whereYear('created_at', Carbon::now()->year)->sum('amount') ?? 0;
        $expensesYear = Transaction::where('type','expense')->whereYear('created_at', Carbon::now()->year)->sum('amount') ?? 0;

        $qtyGood = Equipment::sum('qty_good') ?? 0;
        $qtyRepair = Equipment::sum('qty_repair') ?? 0;
        $qtyReplace = Equipment::sum('qty_replace') ?? 0;
        $totalEq = $qtyGood + $qtyRepair + $qtyReplace;
        $healthPercent = $totalEq > 0 ? round(($qtyGood / $totalEq) * 100) : 100;

        $appointmentsTodayCount = Appointment::whereDate('appointment_date', $today)->count();
        $newPatientsTodayCount = Patient::whereDate('created_at', $today)->count();

        return view('livewire.dashboard', [
            'totalRevenueAll' => $totalRevenueAll,
            'totalExpenseAll' => $totalExpenseAll,
            'revenueToday' => $revenueToday,
            'expensesToday' => $expensesToday,
            'revenueMonth' => $revenueMonth,
            'expensesMonth' => $expensesMonth,
            'revenueYear' => $revenueYear,
            'expensesYear' => $expensesYear,
            'totalPatients' => Patient::count(),
            'newPatientsToday' => $newPatientsTodayCount,
            'appointmentsToday' => $appointmentsTodayCount, 
            'pendingReservations' => Reservation::where('status', 'pending')->count(),
            'recentAppointments' => Appointment::with('patient')->latest()->take(5)->get(),
            'healthPercent' => $healthPercent,
            'qtyGood' => $qtyGood,
            'qtyRepair' => $qtyRepair,
            'qtyReplace' => $qtyReplace,
            'offerscount' => Offer::count(),
            
        ])->layout('layouts.app')->title('لوحة التحكم - Habeeb Center');
    }
}
