<?php

namespace App\Livewire\ACC;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ACC\ReceivePrice;
use Illuminate\Support\Facades\Auth;

class ReceivePriceLive extends Component
{
    use WithPagination;
    public $transactionId;
    public $updateId;
    public $edit = false;
    public $previous_balance;
    public $receive_amount;
    public $payment_amount;
    public $current_balance;
    public $receiver_name;
    public $transaction_date;
    public $description;
    public $showModal = false;
    public $search = '';
    public $perPage = 10;
    public $maxID = 10;
    public $sortField = 'transaction_date';
    public $sortDirection = 'desc';

    protected $queryString = ['search', 'sortField', 'sortDirection'];

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function openModal()
    {
        $this->showModal = true;
        $this->mount();
    }
    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
    }

    protected $rules = [
        'receive_amount' => 'required|min:0',
        'payment_amount' => 'required|numeric|min:0',
        'receiver_name' => 'required|string|max:100',
        'transaction_date' => 'required|date',
        'description' => 'nullable|string',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $transaction = ReceivePrice::findOrFail($id);
            $this->transactionId = $transaction->id;
            $this->previous_balance = $transaction->previous_balance;
            $this->receive_amount = $transaction->receive_amount;
            $this->payment_amount = $transaction->payment_amount;
            $this->current_balance = $transaction->current_balance;
            $this->receiver_name = $transaction->receiver_name;
            $this->transaction_date = $transaction->transaction_date;
            $this->description = $transaction->description;
        } else {
            $lastTransaction = ReceivePrice::latest()->first();
            $this->previous_balance = $lastTransaction ? number_format($lastTransaction->current_balance, 2) : number_format(0, 2);
            $this->receive_amount = 0;
            $this->payment_amount = 0;
            $this->transaction_date = now()->format('Y-m-d');
            
            $this->receiver_name = Auth::user()->name;
        }
    }



    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
        $this->calculateBalance();
    }

    public function calculateBalance()
    {
        $this->current_balance =  (float) str_replace(',', '', $this->previous_balance)
            +  (float) str_replace(',', '', $this->receive_amount)
            -  (float) str_replace(',', '', $this->payment_amount);
    }

    public function save()
    {
        $this->validate();
        $this->calculateBalance();

        $data = [
            'previous_balance' => (float) str_replace(',', '', $this->previous_balance),
            'receive_amount' => (float) str_replace(',', '', $this->receive_amount),
            'payment_amount' => (float) str_replace(',', '', $this->payment_amount),
            'current_balance' => (float) str_replace(',', '', $this->current_balance),
            'receiver_name' => $this->receiver_name,
            'transaction_date' => $this->transaction_date,
            'description' => $this->description,
            'user_id' => Auth::id(),
        ];
        if ($this->transactionId) {
            ReceivePrice::find($this->transactionId)->update($data);
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

            $this->closeModal();
        } else {
            ReceivePrice::create($data);
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "บันทึกข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

            $this->closeModal();
        }

        return redirect()->route('receive-price');
    }
    public function resetInputFields()
    {
        $this->transactionId = null;
        $this->previous_balance = null;
        $this->receive_amount = null;
        $this->payment_amount = null;
        $this->current_balance = null;
        $this->receiver_name = null;
        $this->transaction_date = now()->format('Y-m-d');
        $this->description = null;
        $this->showModal = false;
        $this->edit = false;
        $this->updateId = null;
    }

    public function confirmEdit($id)
    {
        $this->showModal = true;
        $this->edit = true;
        $this->updateId = $id;
        $transaction = ReceivePrice::findOrFail($id);
        $this->transactionId = $transaction->id;
        $this->previous_balance = $transaction ? number_format($transaction->previous_balance, 2) : number_format(0, 2);
        $this->receive_amount = $transaction ? number_format($transaction->receive_amount, 2) : number_format(0, 2);
        $this->payment_amount = $transaction->payment_amount;
        $this->current_balance = $transaction ? number_format($transaction->current_balance, 2) : number_format(0, 2);
        $fixedDateString = str_replace(":AM", " AM", str_replace(":PM", " PM", $transaction->transaction_date));
        $transaction->transaction_date = Carbon::parse($fixedDateString); 
        $this->receiver_name = $transaction->receiver_name;
        $this->description = $transaction->description;
    }
    public function render()
    {
        $this->maxID = ReceivePrice::max('id');
        return view('livewire.acc.receive-price-live', [
            'transactions' => ReceivePrice::query()
                ->when($this->search, function ($query) {
                    $query->where('receiver_name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                })
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage)
        ]);
    }
}
