<?php

namespace App\Livewire\QAC;

use Livewire\Component;

class FfaCalculatorLive extends Component
{
    public $sampleWeight = 0;
    public $naohConcentration = 0.1;
    public $naohVolume = 0;
    public $result = null;

    protected $rules = [
        'sampleWeight' => 'required|numeric|min:0',
        'naohConcentration' => 'required|numeric|min:0',
        'naohVolume' => 'required|numeric|min:0',
    ];

    public function calculate()
    {
        $this->validate();

        if ($this->naohVolume == 0) {
            $this->result = 0;
            return;
        }

        $this->result = ($this->naohVolume * 25.6 * $this->naohConcentration) / $this->sampleWeight;
    }
    public function render()
    {
        return view('livewire.qac.ffa-calculator-live');
    }
}
