<?php

namespace App\Livewire\Asset;

use Livewire\Component;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\Asset\AssetInformation;

class AssetInformationLive extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $asset_id, $asset_name, $asset_type, $owner, $location, $serial_number;
    public $acquisition_date, $status = 'ใช้งาน', $estimated_value;
    public $cia_rating = ['confidentiality' => '', 'integrity' => '', 'availability' => ''];
    public $additional_details, $record_responsible, $remarks;

    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $image;
    public $existingImage;

    public $editId = null;
    public $deleteId;
    public $filter;
    public $employeeId;
    public $EmpID;
    public $page = 6;
    public $currentStep = 1;
    public $edit = false;
    public $showModal = false;


    protected $rules = [
        'asset_id' => 'required|unique:asset_information,asset_id',
        'asset_name' => 'required',
        'asset_type' => 'required',
        'owner' => 'required',
        'status' => 'required',
        'image' => 'nullable|image|max:2048',
        // เพิ่มเติมตามต้องการ
    ];

    public bool $isLoading = false;

    public function initLoading()
    {
        $this->isLoading = true;
    }
    public function openModal()
    {
        $this->currentStep = 1;
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
    }
    public function toggleFilter()
    {
        $this->filter = !$this->filter;

        if ($this->filter) {
            $this->page = 10;
        } else {
            $this->page = 6;
        }
    }

    public function prevStep()
    {
        $this->currentStep--;
    }

    public function goToStep($step)
    {
        if ($this->edit) {
            // โหมดแก้ไข - ข้ามการตรวจสอบ asset_id
            $this->validate($this->getStepRules(true));
        } else {
            // โหมดสร้างใหม่ - ตรวจสอบทั้งหมด
            $this->validate($this->getStepRules(false));
        }
        $this->currentStep = $step;
    }
    public function validateStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([

                'asset_id' => 'required|unique:asset_information,asset_id',
                'asset_name' => 'required',
                'asset_type' => 'required',
                'owner' => 'required',
                'status' => 'required',

            ]);
        }
    }
    public function nextStep()
    {
        if ($this->edit) {
            // โหมดแก้ไข - ข้ามการตรวจสอบ asset_id
            $this->validate($this->getStepRules(true));
        } else {
            // โหมดสร้างใหม่ - ตรวจสอบทั้งหมด
            $this->validate($this->getStepRules(false));
        }
        $this->currentStep++;
    }

    protected function getStepRules($isEditing)
    {
        $rules = [
            // กฎพื้นฐานที่ใช้ทั้งโหมดแก้ไขและสร้างใหม่
            'asset_name' => 'required',
            'asset_type' => 'required',
            'owner' => 'required',
            'status' => 'required',
        ];

        if (!$isEditing) {
            $rules['asset_id'] = 'required|unique:asset_information,asset_id';
        }

        return $rules;
    }

     public function mount()
    {
        $employeeUser = Auth::user();
        if ($employeeUser) {
            $this->employeeId = $employeeUser->emp_id;
        } else {
            $this->employeeId = null;
        }
        $employees = Employee::where('EmpID', $this->employeeId)
            ->first();
        if ($employees) {
            $this->record_responsible = $employees->EmpName;
        } else {
            $this->record_responsible = null;
        }
    }


    public function saveAsset()
    {
        $rules = $this->rules;

        if ($this->editId) {
            // ถ้าแก้ไข ต้องไม่ตรวจสอบ unique กับ record เดิม
            $rules['asset_id'] = 'required|unique:asset_information,asset_id,' . $this->editId;
        }

        $this->validate($rules);

        if ($this->image) {
            $imageName = $this->image->store('assets', 'public');
        } else {
            $imageName = $this->existingImage;
        }
        try {
            // สร้างหรืออัพเดทข้อมูล AssetInformation

            $data = [
                'asset_id' => $this->asset_id,
                'asset_name' => $this->asset_name,
                'asset_type' => $this->asset_type,
                'owner' => $this->owner,
                'location' => $this->location,
                'serial_number' => $this->serial_number,
                'acquisition_date' => $this->acquisition_date,
                'status' => $this->status,
                'estimated_value' => $this->estimated_value,
                'cia_rating' => $this->cia_rating,
                'additional_details' => $this->additional_details,
                'record_responsible' => $this->record_responsible,
                'remarks' => $this->remarks,
                'image_path' => $imageName,
            ];


            AssetInformation::create($data);
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "บันทึกข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );
            $this->closeModal();
        } catch (\Exception $e) {
            dd($e);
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
        $this->resetInputFields();
        $this->showModal = true;
        $this->edit = true;
        $this->editId = $id;
        $this->currentStep = 1;
        $asset = AssetInformation::findOrFail($id);
        $this->editId = $id;
        $this->asset_id = $asset->asset_id;
        $this->asset_name = $asset->asset_name;
        $this->asset_type = $asset->asset_type;
        $this->owner = $asset->owner;
        $this->location = $asset->location;
        $this->serial_number = $asset->serial_number;
        $this->acquisition_date = $asset->acquisition_date ? $asset->acquisition_date->format('Y-m-d') : null;
        $this->status = $asset->status;
        $this->estimated_value = $asset->estimated_value;
        $this->cia_rating = $asset->cia_rating ?? ['confidentiality' => '', 'integrity' => '', 'availability' => ''];
        $this->additional_details = $asset->additional_details;
        $this->record_responsible = $asset->record_responsible;
        $this->remarks = $asset->remarks;
        $this->existingImage = $asset->image_path;
    }

    public function updateAsset()
    {
        $rules = $this->rules;

        if ($this->editId) {
            // ถ้าแก้ไข ต้องไม่ตรวจสอบ unique กับ record เดิม
            $rules['asset_id'] = 'required|unique:asset_information,asset_id,' . $this->editId;
        }

        $this->validate($rules);

        if ($this->image) {
            $imageName = $this->image->store('assets', 'public');
        } else {
            $imageName = $this->existingImage;
        }
        try {

            $data = [
                'asset_id' => $this->asset_id,
                'asset_name' => $this->asset_name,
                'asset_type' => $this->asset_type,
                'owner' => $this->owner,
                'location' => $this->location,
                'serial_number' => $this->serial_number,
                'acquisition_date' => $this->acquisition_date,
                'status' => $this->status,
                'estimated_value' => $this->estimated_value,
                'cia_rating' => $this->cia_rating,
                'additional_details' => $this->additional_details,
                'record_responsible' => $this->record_responsible,
                'remarks' => $this->remarks,
                'image_path' => $imageName,
            ];

            AssetInformation::find($this->editId)->update($data);
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );
            $this->closeModal();
        } catch (\Exception $e) {
            dd($e);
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

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $asset = AssetInformation::find($id);

        if ($asset) {
            $this->dispatch(
                'alertConfirmDelete',
                [
                    'deleteId' => $this->deleteId,
                ]
            );
        } else {
            // จัดการกรณีที่ไม่พบผู้ใช้
            session()->flash('error', 'User not found.');
        }
    }

    public function deleteItem()
    {
        $asset = AssetInformation::find($this->deleteId);
        if ($asset) {
            $asset->delete();
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "ลบข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );
        } else {
            session()->flash('error', 'Computer not found.');
        }
    }
    public function render()
    {
        return view(
            'livewire.asset.asset-information-live',[
                'assets' => AssetInformation::orderBy('created_at', 'desc')->paginate(10)
            ]);
    }

    public function resetInputFields()
    {
        $this->reset([
            'asset_id',
            'asset_name',
            'asset_type',
            'owner',
            'location',
            'serial_number',
            'acquisition_date',
            'status',
            'estimated_value',
            'cia_rating',
            'additional_details',
            'record_responsible',
            'remarks',
            'image',
            'existingImage'
        ]);
        $this->editId = null;
        $this->showModal = false;
    }
}
