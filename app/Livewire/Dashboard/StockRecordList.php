<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Dashboard\StockRecord;

class StockRecordList extends Component
{
    protected $paginationTheme = 'tailwind';
    public $search = '';
    public $perPage = 10;

    protected $listeners = ['recordAdded' => '$refresh'];
    public $edit = false;
    public StockRecord $stockRecord;
    public $showModal = false;
    public $deleteId;
    public $cancelId;
    public $updateId;
    public $record_date;
    public $cpo_tank_1 = 0;
    public $cpo_tank_2 = 0;
    public $cpo_tank_3 = 0;
    public $cpo_tank_4 = 0;
    public $pkn = 0;
    public $efb = 0;
    public $shell = 0;
    public $nut = 0;
    public $silo_1 = 0;
    public $silo_2 = 0;
    public $cpo_total = 0;

    public bool $isLoading = false;

    public function initLoading()
    {
        $this->isLoading = true;
    }
    public function openModal()
    {
        $this->edit = false;
        $this->showModal = true;
    }
    public function closeModal()
    {
        // $this->resetInputFields();
        $this->showModal = false;
    }
    protected $rules = [
        'record_date' => 'required|date|unique:stock_records,record_date',
        'cpo_tank_1' => 'required|numeric|min:0',
        'cpo_tank_2' => 'required|numeric|min:0',
        'cpo_tank_3' => 'required|numeric|min:0',
        'cpo_tank_4' => 'required|numeric|min:0',
        'pkn' => 'required|numeric|min:0',
        'efb' => 'required|numeric|min:0',
        'shell' => 'required|numeric|min:0',
        'nut' => 'required|numeric|min:0',
        'silo_1' => 'required|numeric|min:0',
        'silo_2' => 'required|numeric|min:0',
        'cpo_total' => 'required|numeric|min:0',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);

        // Calculate CPO Total automatically
        if (in_array($propertyName, ['cpo_tank_1', 'cpo_tank_2', 'cpo_tank_3', 'cpo_tank_4'])) {
            $this->cpo_total = $this->cpo_tank_1 + $this->cpo_tank_2 + $this->cpo_tank_3 + $this->cpo_tank_4;
        }
    }

    public function saveRecordStock()
    {
        $this->validate();

        StockRecord::create([
            'record_date' => $this->record_date,
            'cpo_tank_1' => $this->cpo_tank_1,
            'cpo_tank_2' => $this->cpo_tank_2,
            'cpo_tank_3' => $this->cpo_tank_3,
            'cpo_tank_4' => $this->cpo_tank_4,
            'pkn' => $this->pkn,
            'efb' => $this->efb,
            'shell' => $this->shell,
            'nut' => $this->nut,
            'silo_1' => $this->silo_1,
            'silo_2' => $this->silo_2,
            'cpo_total' => $this->cpo_total,
        ]);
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
    public function render()
    {
        $records = StockRecord::when($this->search, function ($query) {
            $query->where('record_date', 'like', '%' . $this->search . '%');
        })
            ->orderBy('record_date', 'desc')
            ->paginate($this->perPage);


        return view('livewire.dashboard.stock-record-list', [
            'records' => $records,
        ]);
    }

    public function delete($id)
    {
        StockRecord::find($id)->delete();
        session()->flash('message', 'ลบข้อมูลเรียบร้อยแล้ว');
    }
}
