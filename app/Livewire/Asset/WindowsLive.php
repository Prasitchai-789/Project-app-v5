<?php

namespace App\Livewire\Asset;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Asset\Windows;

class WindowsLive extends Component
{
     use WithPagination;
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $edit = false;
    public $showModal = false;
    public Windows $windows;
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
        'status' => 'required|string|max:255',
        'remark' => 'nullable',
    ];
    // realtime validation
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function mount(Windows $windows)
    {
        $this->windows = $windows;
        $this->currentPath = request()->path();
    }

    public function render()
    {
        $wins = Windows::orderby('id', 'desc')->paginate($this->page);
        return view('livewire.asset.windows-live', [
            'wins' => $wins,
            'currentPath' => $this->currentPath,
        ]);
    }

    public function saveWindows()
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

            $validatedData['status'] = 1;

            Windows::create($validatedData);

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "บันทึกข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 2000
            );
            $this->closeModal();
        } catch (\Throwable $th) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                showConfirmButton: false,
                timer: 2000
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
        $wins = Windows::find($id);
        $this->version = $wins->version;
        $this->licensed = $wins->licensed;
        $this->type = $wins->type;
        $this->buy = $wins->buy ? \Carbon\Carbon::parse($wins->buy)->format('Y-m-d') : null;
        $this->status = $wins->status;
        $this->remark = $wins->remark;
    }

    public function updateWindows()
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
            if ($this->status == 2) {
                $validatedData['status'] = 2;
            } else {
                $validatedData['status'] = 1;
            }

            $wins = Windows::where('id', $this->updateId)->first();

            $wins->update($validatedData);

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 2000
            );
            $this->closeModal();
        } catch (\Throwable $th) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                showConfirmButton: false,
                timer: 2000
            );
        }
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $wins = Windows::find($id);

        if ($wins) {
            $this->dispatch(
                'alertConfirmDelete',
                [
                    'deleteId' => $this->deleteId,
                    'code' => 'prasit',
                ]
            );
        } else {
            // จัดการกรณีที่ไม่พบผู้ใช้
            session()->flash('error', 'User not found.');
        }
    }

    public function deleteItem()
    {
        $wins = Windows::find($this->deleteId);
        if ($wins) {
            $wins->delete();
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "ลบข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 2000
            );
        } else {
            session()->flash('error', 'Computer not found.');
        }
    }
}
