<?php

namespace App\Livewire;

use App\Models\Equipment;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class EquipmentManager extends Component
{
    use WithPagination;

    public $search = '';
    public $showForm = false;
    public $equipmentId;
    
    public $name, $qty_good = 0, $qty_repair = 0, $qty_replace = 0;

    protected $paginationTheme = 'tailwind';

    protected function rules() {
        return [
            'name' => 'required|min:3|unique:equipment,name,' . $this->equipmentId,
            'qty_good' => 'required|integer|min:0',
            'qty_repair' => 'required|integer|min:0',
            'qty_replace' => 'required|integer|min:0',
        ];
    }

    public function updatingSearch() { $this->resetPage(); }

    public function toggleForm($id = null)
    {
        $this->resetValidation();
        if ($id) {
            $item = Equipment::findOrFail($id);
            $this->equipmentId = $id;
            $this->name = $item->name;
            $this->qty_good = $item->qty_good;
            $this->qty_repair = $item->qty_repair;
            $this->qty_replace = $item->qty_replace;
            $this->showForm = true;
        } else {
            if($this->showForm && !$this->equipmentId) {
                $this->showForm = false;
            } else {
                $this->reset(['name', 'qty_good', 'qty_repair', 'qty_replace', 'equipmentId']);
                $this->showForm = true;
            }
        }
    }

    public function save()
    {
        $this->validate();

        Equipment::updateOrCreate(['id' => $this->equipmentId], [
            'name' => $this->name,
            'qty_good' => $this->qty_good,
            'qty_repair' => $this->qty_repair,
            'qty_replace' => $this->qty_replace,
        ]);

        $this->showForm = false;
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $this->equipmentId ? 'تم تحديث البيانات' : 'تم إضافة الجهاز بنجاح'
        ]);
    }

    public function delete($id)
    {
        Equipment::destroy($id);
        $this->dispatch('notify', ['type' => 'info', 'message' => 'تم حذف السجل']);
    }

    public function render()
    {
        return view('livewire.equipment-manager', [
            'equipment' => Equipment::where('name', 'like', '%' . $this->search . '%')
                ->latest()
                ->paginate(12),
            'stats' => [
                'good' => Equipment::sum('qty_good'),
                'repair' => Equipment::sum('qty_repair'),
                'replace' => Equipment::sum('qty_replace'),
            ]
        ])->layout('layouts.app');
    }
}
