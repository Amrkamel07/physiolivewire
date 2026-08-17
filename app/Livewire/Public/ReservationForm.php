<?php
namespace App\Livewire\Public;

use App\Models\Reservation;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReservationForm extends Component
{
    public $name;
    public $phone;
    public $pain_area = 'Spine';
    public $reservation_date;
    public $reservation_time;
    public array $availableTimes = [];

    private const LONG_DAY_NUMBERS = [1, 3, 6]; // Monday, Wednesday, Saturday
    private const SHORT_DAY_NUMBERS = [0, 2, 4]; // Sunday, Tuesday, Thursday

    public function mount()
    {
        if (Auth::check()) {
            $user = Auth::user();

            $this->name = $user->name;
            $this->phone = $user->phone; 
        }
    }

    protected function rules(): array
    {
        return [
            'name' => 'required',
            'phone' => 'required',
            'pain_area' => 'required|string',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
        ];
    }

    public function updatedReservationDate(): void
    {
        $this->reservation_time = null;
        $this->availableTimes = $this->timesForDate($this->reservation_date);
    }

    private function timesForDate(?string $date): array
    {
        if (! $date) {
            return [];
        }

        try {
            $dayNumber = Carbon::parse($date)->dayOfWeek;
        } catch (\Throwable) {
            return [];
        }

        if (in_array($dayNumber, self::LONG_DAY_NUMBERS, true)) {
            return $this->formatTimes(range(14, 20));
        }

        if (in_array($dayNumber, self::SHORT_DAY_NUMBERS, true)) {
            return $this->formatTimes(range(14, 17));
        }

        return [];
    }

    private function formatTimes(array $hours): array
    {
        $times = [];

        foreach ($hours as $hour) {
            $value = sprintf('%02d:00', $hour);
            $times[$value] = Carbon::createFromTime($hour)->format('g:i A');
        }

        return $times;
    }

    public function submit()
    {
        $this->validate();

        $this->availableTimes = $this->timesForDate($this->reservation_date);

        if (! array_key_exists($this->reservation_time, $this->availableTimes)) {
            $this->addError('reservation_time', 'هذا الموعد غير متاح للحجز. من فضلك اختر موعدًا من القائمة.');
            return;
        }

        Reservation::create([
            'user_id' => Auth::id(),
            'name' => $this->name,
            'phone' => $this->phone,
            'pain_area' => $this->pain_area,
            'reservation_date' => $this->reservation_date,
            'reservation_time' => $this->reservation_time,
            'status' => 'pending',
        ]);

        $this->reset(['reservation_date', 'reservation_time', 'pain_area', 'availableTimes']);

        $this->dispatch('check-notifications');

        session()->flash('message', 'تم استلام طلبك بنجاح! سيتواصل معك موظف الاستقبال قريباً لتأكيد الموعد.');
    }

    public function render()
    {
        return view('livewire.public.reservation-form');
    }
}
