<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Dashboard\StockRecord;

class StockRecordForm extends Component
{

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

    public function submit()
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

        session()->flash('message', 'บันทึกข้อมูลสต๊อกเรียบร้อยแล้ว');
        $this->reset();

        // Emit event to refresh the list
        $this->dispatch('recordAdded');
    }
    public function render()
    {
        return view('livewire.dashboard.stock-record-form');
    }
}
