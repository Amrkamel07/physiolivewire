<?php

namespace App\Livewire;

use App\Models\Transaction;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class TransactionsManager extends Component
{
    use WithPagination;

    // Form Fields
    public $amount, $type, $category, $notes, $transactionId;
    public $isEditing = false;
    public $showForm = false;

    // Filter Fields
    public $search = '';
    public $filterType = '';
    public $filterDate = '';

    protected $rules = [
        'amount' => 'required|numeric|min:0',
        'type' => 'required|in:revenue,expense',
        'category' => 'required|string|max:255',
        'notes' => 'nullable|string',
    ];

    public function updatedSearch() { $this->resetPage(); }
    public function updatedFilterType() { $this->resetPage(); }
    public function updatedFilterDate() { $this->resetPage(); }

    public function resetFilters()
    {
        $this->reset(['search', 'filterType', 'filterDate']);
        $this->resetPage();
    }

    public function toggleForm()
    {
        $this->resetInputFields();
        $this->showForm = !$this->showForm;
    }

    public function resetInputFields()
    {
        $this->reset(['amount', 'type', 'category', 'notes', 'transactionId', 'isEditing']);
    }

    public function store()
    {
        $this->validate();

        Transaction::updateOrCreate(
            ['id' => $this->transactionId],
            [
                'amount' => $this->amount,
                'type' => $this->type,
                'category' => $this->category,
                'notes' => $this->notes,
            ]
        );

        session()->flash('message', $this->transactionId ? 'تم تحديث العملية بنجاح' : 'تم إضافة العملية بنجاح');
        $this->toggleForm();
    }

    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        $this->transactionId = $id;
        $this->amount = $transaction->amount;
        $this->type = $transaction->type;
        $this->category = $transaction->category;
        $this->notes = $transaction->notes;

        $this->isEditing = true;
        $this->showForm = true;
    }

    public function delete($id)
    {
        Transaction::find($id)->delete();
        session()->flash('message', 'تم حذف العملية');
    }

    public function render()
    {
        $now = now()->timezone('Africa/Cairo');

        $query = Transaction::latest();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('category', 'like', '%' . $this->search . '%')
                    ->orWhere('notes', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->filterType)) {
            $query->where('type', $this->filterType);
        }

        if (!empty($this->filterDate)) {
            $query->whereDate('created_at', $this->filterDate);
        }

        return view('livewire.transactions-manager', [
            'transactions' => $query->paginate(10),
            'revenueToday' => Transaction::where('type', 'revenue')->whereDate('created_at', $now->toDateString())->sum('amount'),
            'expensesToday' => Transaction::where('type', 'expense')->whereDate('created_at', $now->toDateString())->sum('amount'),
            'revenueMonth' => Transaction::where('type', 'revenue')->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->sum('amount'),
            'expensesMonth' => Transaction::where('type', 'expense')->whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->sum('amount'),
            'revenueYear'  => Transaction::where('type', 'revenue')->whereYear('created_at', $now->year)->sum('amount'),
            'expensesYear' => Transaction::where('type', 'expense')->whereYear('created_at', $now->year)->sum('amount'),
            'totalRevenue' => Transaction::where('type', 'revenue')->sum('amount'),
            'totalExpense' => Transaction::where('type', 'expense')->sum('amount'),
            'totalLeft'    => Transaction::where('type', 'revenue')->sum('amount') - Transaction::where('type', 'expense')->sum('amount')
        ])->layout('layouts.app');
    }
}
