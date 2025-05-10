<?php

namespace App\Livewire\QAC;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\QAC\CalculateOil;

class OilMoistureCalculatorLive extends Component
{
    use WithPagination;
    public $edit = false;
    public CalculateOil $calculateOil;
    public $showModal = false;
    public $showModalOil = false;
    public $deleteId;
    public $cancelId;
    public $updateId;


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
    public $sample_name;
    public $cup_name;
    public $moisture;
    public $selectedDate;

    public function openModal()
    {
        $this->edit = false;
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
        $this->showModalOil = false;
    }


    // protected $rules = [
    //     'petriDishWeight' => 'required|numeric|min:0',
    //     'sampleWeight' => 'required|numeric|min:0',
    //     'weightAfterDrying' => 'required|numeric|min:0',
    //     'cupOilWeight' => 'required|numeric|min:0',
    //     'cupWeight' => 'required|numeric|min:0',
    //     'driedSampleWeight' => 'required|numeric|min:0',
    // ];


    public function calculate()
    {
        // $this->validate();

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

     public function mount()
    {
        $this->selectedDate = now()->format('Y-m-d');
        // $this->SelectedDate();
    }
    public function SelectedDate()
    {
        $this->selectedDate;
    }


    public function calculateMoisture()
    {
        $this->validate([
            'petriDishWeight' => 'required|numeric|min:0',
            'sampleWeight' => 'required|numeric|min:0',
            'weightAfterDrying' => 'required|numeric|min:0',
            'sample_name' => 'nullable',
        ]);

        // Calculate %Moisture
        if ($this->sampleWeight > 0) {
            $this->moistureResult = (($this->petriDishWeight + $this->sampleWeight - $this->weightAfterDrying) / $this->sampleWeight) * 100;
        } else {
            $this->moistureResult = 0;
        }
    }

    public function calculateOil()
    {
        $this->validate([
            'cupWeight' => 'required|numeric|min:0',
            'driedSampleWeight' => 'required|numeric|min:0',
            'cupOilWeight' => 'required|numeric|min:0',
            'cup_name' => 'nullable',
        ]);

        // คำนวณ %Oil Dry
        if ($this->driedSampleWeight > 0) {
            $this->oilDryResult = (($this->cupOilWeight - $this->cupWeight) / $this->driedSampleWeight) * 100;
        } else {
            $this->oilDryResult = 0;
        }

        // คำนวณ %Oil Wet
        $this->oilWetResult = (100 - $this->moisture) * ($this->oilDryResult / 100);

        // คำนวณ %NOS
        $this->nosResult = 100 - $this->moisture - $this->oilWetResult;

        $this->sample_name;
        $this->cup_name;
    }

    public function saveCalMoi()
    {
        try {
            $this->calculateMoisture();
            CalculateOil::create([
                'sample_name' => $this->sample_name,
                'petriDishWeight' => $this->petriDishWeight,
                'sampleWeight' => $this->sampleWeight,
                'weightAfterDrying' => $this->weightAfterDrying,
                'moisture' => $this->moistureResult,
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

        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                showConfirmButton: false,
                timer: 1500
            );
        }
    }

     public function confirmEdit($id)
    {
        $this->showModal = true;
        $this->edit = true;
        $this->updateId = $id;
        $calculateOil = CalculateOil::where('id', $id)->first();
        $this->sample_name = $calculateOil->sample_name;
        $this->petriDishWeight = $calculateOil->petriDishWeight;
        $this->sampleWeight = $calculateOil->sampleWeight;
        $this->weightAfterDrying = $calculateOil->weightAfterDrying;
    }
    public function updateCalMoi()
    {
        try {
            $this->calculateMoisture();
             $calculateOil = CalculateOil::where('id', $this->updateId)->first();
            $calculateOil->update([
               'sample_name' => $this->sample_name,
                'petriDishWeight' => $this->petriDishWeight,
                'sampleWeight' => $this->sampleWeight,
                'weightAfterDrying' => $this->weightAfterDrying,
                'moisture' => $this->moistureResult,
            ]);

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

            $this->closeModal();

        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                showConfirmButton: false,
                timer: 1500
            );
        }
    }

    public function addOil($id)
    {
        $this->edit = false;
        $this->showModalOil = true;
        $this->updateId = $id;
         $calculateOilID = CalculateOil::where('id', $id)->first();
         $this->moisture = $calculateOilID->moisture;
         $this->sample_name = $calculateOilID->sample_name;
    }

     public function saveCalOil()
    {
        try {
            $this->calculateOil();
             $calculateOil = CalculateOil::where('id', $this->updateId)->first();
             $this->sample_name = $calculateOil->sample_name;
            $calculateOil->update([
                'cup_name' => $this->cup_name,
                'cupWeight' => $this->cupWeight,
                'driedSampleWeight' => $this->driedSampleWeight,
                'cupOilWeight' => $this->cupOilWeight,
                'oil_dry' => $this->oilDryResult,
                'oil_wet' => $this->oilWetResult,
                'nos' => $this->nosResult,
            ]);

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

            $this->closeModal();

        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                showConfirmButton: false,
                timer: 1500
            );
        }
    }
    public function render()
    {
        $calculateOils = CalculateOil::whereDate('created_at', $this->selectedDate)
                ->orderBy('id', 'desc')
                ->paginate(10);
        return view('livewire.qac.oil-moisture-calculator-live', [
            'calculateOils' => $calculateOils
        ]);
    }

    public function resetInputFields()
    {
        $this->sample_name = '';
        $this->petriDishWeight = '';
        $this->sampleWeight = '';
        $this->weightAfterDrying = '';
        $this->moisture = '';
        $this->cup_name = '';
        $this->cupOilWeight = '';
        $this->cupWeight = '';
        $this->driedSampleWeight = '';
    }
}
