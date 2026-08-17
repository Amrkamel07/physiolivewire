<?php

namespace App\Livewire;

use App\Models\Patient;
use Livewire\Component;
use Livewire\WithPagination;

class PatientSheetsIndex extends Component
{
    use WithPagination;

    public Patient $patient;

    public function mount(Patient $patient): void
    {
        $this->patient = $patient;
    }

    public function deleteSheet(int $sheetId): void
    {
        $this->patient->sheets()->whereKey($sheetId)->delete();
        session()->flash('success', 'تم حذف الشيت بنجاح');
    }

    public function render()
    {
        return view('livewire.patient-sheets-index', [
            'sheets' => $this->patient->sheets()->paginate(10),
        ])->layout('layouts.app');
    }
}
