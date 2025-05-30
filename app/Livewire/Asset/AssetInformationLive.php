<?php

namespace App\Livewire\Asset;

use Livewire\Component;
use Illuminate\Support\Str;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\Asset\AssetInformation;
use App\Models\Asset\Computer;
use App\Models\Asset\Office;
use App\Models\Asset\Windows;
use Illuminate\Support\Facades\Storage;

class AssetInformationLive extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $asset_id, $asset_name, $asset_type, $owner, $location, $serial_number;
    public $acquisition_date, $status = '1', $estimated_value;
    public $cia_rating = ['confidentiality' => '', 'integrity' => '', 'availability' => ''];
    public $additional_details, $record_responsible, $remarks;

    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $image;
    public $existingImage;
    public $asset_model;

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
            if ($this->image instanceof \Illuminate\Http\UploadedFile) {
                $originalName = pathinfo($this->image->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $this->image->getClientOriginalExtension();

                $timestamp = now()->format('Ymd_His');

                $fileName = "{$originalName}_{$timestamp}.{$extension}";

                $filePath = $this->image->storeAs('Image_assets', $fileName, 'public');

                $imageName = $filePath;
            } else {
                $imageName = $this->existingImage;
            }
        }

        try {

            $data = [
                'asset_id' => $this->asset_id,
                'asset_name' => $this->asset_name,
                'asset_type' => $this->asset_type,
                'owner' => $this->owner,
                'location' => $this->location,
                'serial_number' => $this->serial_number,
                'asset_model' => $this->asset_model,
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
            $this->mount();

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
        $this->asset_model = $asset->asset_model;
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

            $computer = Computer::where('asset_id', $this->asset_id)->first();
            if ($computer) {
                $computer->update([
                    'code_com' => $this->asset_name,
                ]);
            } else {
                $this->asset_model = null;
            }


        $rules = $this->rules;

        if ($this->editId) {
            // ถ้าแก้ไข ต้องไม่ตรวจสอบ unique กับ record เดิม
            $rules['asset_id'] = 'required|unique:asset_information,asset_id,' . $this->editId;
        }

        $this->validate($rules);

        if ($this->image instanceof \Illuminate\Http\UploadedFile) {
            $oldImage = $this->existingImage;
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            $originalName = pathinfo($this->image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $this->image->getClientOriginalExtension();
            $timestamp = now()->format('Ymd_His');
            $fileName = Str::slug($originalName) . '_' . $timestamp . '.' . $extension;

            $filePath = $this->image->storeAs('Image_assets', $fileName, 'public');
            $imageName = $filePath;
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
                'asset_model' => $this->asset_model,
                'acquisition_date' => $this->acquisition_date,
                'status' => $this->status,
                'estimated_value' => $this->estimated_value,
                'cia_rating' => $this->cia_rating,
                'additional_details' => $this->additional_details,
                'record_responsible' => $this->record_responsible,
                'remarks' => $this->remarks,
                'image_path' => $imageName,
            ];

            dd($data);
            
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
            $this->mount();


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
        try {
            // ค้นหา Asset ที่ต้องการลบ
            $asset = AssetInformation::find($this->deleteId);

            if (!$asset) {
                throw new \Exception('ไม่พบข้อมูล Asset ที่ต้องการลบ');
            }

            if ($asset->image_path) {
                Storage::disk('public')->delete($asset->image_path);
            }
            // ค้นหา Computer ที่เกี่ยวข้อง
            $computer = Computer::where('asset_id', $asset->asset_id)->first();

            if ($computer) {
                // อัปเดตสถานะ Windows ถ้ามี
                if (!empty($computer->os)) {
                    $windows = Windows::where('id', $computer->os)->first();
                    if ($windows) {
                        $windows->update(['status' => 1]); // เปลี่ยนสถานะเป็นว่าง
                    }
                }

                // อัปเดตสถานะ Office ถ้ามี
                if (!empty($computer->office)) {
                    $office = Office::where('id', $computer->office)->first();
                    if ($office) {
                        $office->update(['status' => 1]); // เปลี่ยนสถานะเป็นว่าง
                    }
                }

                // ลบ Computer
                $computer->delete();
            }

            // ลบ Asset
            $asset->delete();


            // แสดงข้อความสำเร็จ
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "ลบข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

            // รีเฟรชข้อมูล
            $this->dispatch('refreshComponent');
        } catch (\Exception $e) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด: " . $e->getMessage(),
                showConfirmButton: true
            );
        }
    }
    public function render()
    {
        return view(
            'livewire.asset.asset-information-live',
            [
                'assets' => AssetInformation::orderBy('created_at', 'desc')->paginate(10)
            ]
        );
    }

    public function resetInputFields()
    {
        $this->asset_id = '';
        $this->asset_name = '';
        $this->asset_type = '';
        $this->owner = '';
        $this->location = '';
        $this->serial_number = '';
        $this->acquisition_date = '';
        $this->status = '1';
        $this->estimated_value = '';
        $this->cia_rating = ['confidentiality' => '', 'integrity' => '', 'availability' => ''];
        $this->additional_details = '';
        $this->record_responsible = '';
        $this->remarks = '';
        $this->image = null;
        $this->existingImage = null;
        $this->asset_model = null;
        $this->edit = false;
        $this->editId = null;
        $this->showModal = false;
    }
}
