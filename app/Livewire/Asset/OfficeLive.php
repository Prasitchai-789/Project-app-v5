<?php

namespace App\Livewire\Asset;

use Livewire\Component;
use App\Models\Asset\Office;
use Livewire\WithPagination;

class OfficeLive extends Component
{
 use WithPagination;
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $edit = false;
    public $showModal = false;
    public Office $office;
    public $deleteId;
    public $updateId;
    public $version;
    public $licensed;
    public $type;
    public $buy;
    public $status = 1;
    public $remark;
    public $currentPath;
    public $filter;
    public $page = 9;

    public bool $isLoading = false;

    public function initLoading()
    {
        $this->isLoading = true;
    }
    public function openModal()
    {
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
            $this->page = 9;
        }
    }


    protected $rules = [
        'version' => 'required|string|max:255',
        'licensed' => 'required|string|max:255',
        'type' => 'required|string|max:255',
        'buy' => 'required|string|max:255',
        'status' => 'nullable',
        'remark' => 'nullable',
    ];
    // realtime validation
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function mount(Office $office)
    {
        $this->office = $office;
        $this->currentPath = request()->path();
    }

    public function render()
    {
        $offices = Office::orderby('id', 'desc')->paginate($this->page);
        return view('livewire.asset.office-live', [
            'offices' => $offices,
            'currentPath' => $this->currentPath,
        ]);
    }

    public function saveOffice()
    {
        try {

            $validatedData = $this->validate(
                [
                    'version' => 'required|string|max:255',
                    'licensed' => 'required|string|max:255',
                    'type' => 'required|string|max:255',
                    'buy' => 'required|string|max:255',
                    'status' => 'nullable',
                    'remark' => 'nullable',
                ]
            );

            Office::create($validatedData);

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "บันทึกข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

            $this->closeModal();

        } catch (\Throwable $th) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                showConfirmButton: false,
                timer: 1600
            );
        }
    }


    public function resetInputFields()
    {
        $this->version = '';
        $this->licensed = '';
        $this->type = '';
        $this->buy = '';
        $this->status = '';
        $this->remark = '';
    }
    public function confirmEdit($id)
    {
        $this->edit = 1;
        $this->showModal = true;
        $this->updateId = $id;
        $this->resetInputFields();
        $office = Office::find($id);
        $this->version = $office->version;
        $this->licensed = $office->licensed;
        $this->type = $office->type;
        $this->buy = $office->buy ? \Carbon\Carbon::parse($office->buy)->format('Y-m-d') : null;
        $this->status = $office->status;
        $this->remark = $office->remark;
    }

    public function updateOffice()
    {
        try {
            $validatedData = $this->validate(
                [
                    'version' => 'required|string|max:255',
                    'licensed' => 'required|string|max:255',
                    'type' => 'required|string|max:255',
                    'buy' => 'required|string|max:255',
                    'status' => 'nullable',
                    'remark' => 'nullable',
                ]
            );
            $office = Office::where('id', $this->updateId)->first();
            $office->update($validatedData);

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );
            $this->closeModal();
        } catch (\Throwable $th) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                showConfirmButton: false,
                timer: 1600
            );
        }
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $office = Office::find($id);

        if ($office) {
            $this->dispatch(
                'alertConfirmDelete',
                [
                    'deleteId' => $this->deleteId,
                    'code' => 'prasit',
                ]
            );
        } else {
            $this->dispatch(
                'alert',
                [
                    'position' => 'center',
                    'icon' => 'error',
                    'title' => 'เกิดข้อผิดพลาด',
                    'showConfirmButton' => false,
                    'timer' => 1500,
                ]
            );
            // จัดการกรณีที่ไม่พบผู้ใช้
            session()->flash('error', 'User not found.');
        }
    }

    public function deleteItem()
    {
        $office = Office::find($this->deleteId);
        if ($office) {
            $office->delete();
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "ลบข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1600
            );
        } else {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                showConfirmButton: false,
                timer: 1600
            );
        }
    }
}
