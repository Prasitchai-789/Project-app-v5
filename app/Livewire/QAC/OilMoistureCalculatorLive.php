<?php

namespace App\Livewire\QAC;

use Livewire\Component;

class OilMoistureCalculatorLive extends Component
{
    // ตัวแปรสำหรับ %Moisture
    public $petriDishWeight = 0;
    public $sampleWeight = 0;
    public $weightAfterDrying = 0;
    public $moistureResult = null;

    // ตัวแปรสำหรับ %Oil Dry
    public $cupOilWeight = 0;
    public $cupWeight = 0;
    public $driedSampleWeight = 0;
    public $oilDryResult = null;

    // ตัวแปรสำหรับ %Oil Wet
    public $oilWetResult = null;

    public $nosResult = null;

    protected $rules = [
        'petriDishWeight' => 'required|numeric|min:0',
        'sampleWeight' => 'required|numeric|min:0',
        'weightAfterDrying' => 'required|numeric|min:0',
        'cupOilWeight' => 'required|numeric|min:0',
        'cupWeight' => 'required|numeric|min:0',
        'driedSampleWeight' => 'required|numeric|min:0',
    ];


    public function calculate()
    {
        $this->validate();

        // คำนวณ %Moisture
        if ($this->sampleWeight > 0) {
            $this->moistureResult = (($this->petriDishWeight + $this->sampleWeight - $this->weightAfterDrying) / $this->sampleWeight) * 100;
        } else {
            $this->moistureResult = 0;
        }

        // คำนวณ %Oil Dry
        if ($this->driedSampleWeight > 0) {
            $this->oilDryResult = (($this->cupOilWeight - $this->cupWeight) / $this->driedSampleWeight) * 100;
        } else {
            $this->oilDryResult = 0;
        }

        // คำนวณ %Oil Wet
        $this->oilWetResult = (100 - $this->moistureResult) * ($this->oilDryResult / 100);

        // คำนวณ %NOS
        $this->nosResult = 100 - $this->moistureResult - $this->oilWetResult;
    }
    public function render()
    {
        return view('livewire.qac.oil-moisture-calculator-live');
    }
}
