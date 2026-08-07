<?php

namespace App\Http\Livewire;

use App\Models\Payment;
use Livewire\Component;
use Livewire\WithPagination;

class ManagePayments extends Component
{
    use WithPagination;

    public $search;
    public $filterMethod = ''; // qr / transfer / ''
    public $filterStatus = ''; // paid / rejected / ''

    protected $queryString = [
        'search' => ['except' => ''],
        'filterMethod' => ['except' => ''],
        'filterStatus' => ['except' => ''],
    ];

    public function render()
    {
        $query = Payment::with('user', 'cart');

        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('user', function ($userQuery) {
                    $userQuery->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                })
                ->orWhere('reference_code', 'like', '%' . $this->search . '%')
                ->orWhere('method', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterMethod) {
            $query->where('method', $this->filterMethod);
        }

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.manage-payments', [
            'payments' => $payments,
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterMethod()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }
}

