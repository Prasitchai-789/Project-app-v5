<?php

namespace App\Livewire\Asset;

use Livewire\Component;
use Illuminate\Support\Str;
use App\Models\Asset\Office;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use App\Models\Asset\Windows;
use Livewire\WithFileUploads;
use App\Models\Asset\Computer;
use App\Models\Asset\AssetInformation;
use Illuminate\Support\Facades\Storage;

class ComputerLive extends Component
{
    use WithFileUploads;
    use WithPagination;
    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'loadEditData' => 'loadEditData'
    ];
    public $edit = false;
    public $showModal = false;
    public $code_com;
    public $idLast;
    public $cpu;
    public $socket;
    public $ram;
    public $storage;
    public $cd_rom;
    public $graphic;
    public $mainboard;
    public $model;
    public $monitor;
    public $os;
    public $osOld;
    public $office;
    public $officeOld;
    public $status = '';
    public $user;
    public $photo;
    public $service_tag;
    public $remark;
    public Computer $computer;
    public $windows;
    public $offices;
    public $deleteId;
    public $updateId;
    public $currentPath;
    public $oldPhoto;
    public $filter;
    public $assets;
    public $asset;
    public $asset_id;
    public $page = 6;
    public $errorMessage = '';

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
        $this->resetErrorBag();
        $this->resetValidation();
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

    // public function updated($propertyName)
    // {
    //     $this->validateOnly($propertyName);
    // }

    public function mount(Computer $computer,)
    {
        $this->computer = $computer;
        $this->currentPath = request()->path();
        $this->windows = Windows::where('status', 1)->get();
        $this->offices = Office::where('status', 1)->get();
        $this->assets = AssetInformation::select('id', 'asset_id', 'asset_name', 'status', 'asset_model', 'serial_number', 'image_path')
            ->where('asset_type', 'Computer')
            ->where('status', '1')
            ->get();

        // $this->offices = Office::where('status', 1)->get();
    }
    public function render()
    {
        $computers = Computer::orderBy('code_com', 'desc')->paginate($this->page);
        $windows = Windows::orderBy('id', 'desc')->get();
        $offices = Office::orderBy('id', 'desc')->get();
        $users = Employee::orderBy('EmpName', 'asc')->get();

        return view('livewire.asset.computer-live', [
            'computers' => $computers,
            'windows' => $windows,
            'offices' => $offices,
            'users' => $users,
            'currentPath' => $this->currentPath,
        ]);
    }

    public function saveComputer()
    {
        if (!empty($this->code_com)) {
            $asset = AssetInformation::where('asset_name', $this->code_com)
                ->where('asset_type', 'Computer')
                ->where('status', '1') // ตรวจสอบว่า Asset ว่างอยู่ก่อนอัปเดต
                ->first();

            if ($asset) {
                try {
                    $asset->update([
                        'status' => '2',
                    ]);
                } catch (\Exception $e) {
                    session()->flash('error', 'อัปเดตสถานะ Asset ไม่สำเร็จ');
                }
            } else {
                session()->flash('warning', 'ไม่พบ Asset ที่ตรงกับเงื่อนไขหรือถูกใช้งานไปแล้ว');
            }
        }
        try {
            $validatedData = $this->validate(
                [
                    'code_com' => 'required|string|max:255',
                    'cpu' => 'required|string|max:255',
                    'socket' => 'required|string|max:255',
                    'ram' => 'required|string|max:255',
                    'storage' => 'required|string|max:255',
                    'cd_rom' => 'required|string|max:255',
                    'graphic' => 'nullable|string|max:255',
                    'monitor' => 'nullable|string|max:255',
                    'mainboard' => 'required|string|max:255',
                    'model' => 'nullable|string|max:255',
                    'service_tag' => 'nullable|string|max:255',
                    'os' => 'nullable',
                    'office' => 'nullable',
                    'status' => 'nullable',
                    'photo' => 'nullable|image|max:2048',
                    'remark' => 'nullable',
                    'asset_id' => 'nullable',
                ]
            );

            if ($asset) {
                $validatedData['model'] = $validatedData['model'] ?? $asset->asset_model;
                $validatedData['service_tag'] = $validatedData['service_tag'] ?? $asset->serial_number;

                if (!isset($validatedData['photo'])) {
                    $validatedData['photo'] = $asset->image_path;
                }

                $validatedData['asset_id'] = $validatedData['asset_id'] ?? $asset->asset_id;
            }

            // จัดการ Office
            if (!empty($this->office)) {
                $office = Office::find($this->office);
                if ($office) {
                    $office->update(['status' => 2]); // 2 = สถานะใช้งาน
                } else {
                    $validatedData['office'] = null;
                    $this->addError('office', 'ไม่พบข้อมูล Office ที่เลือก');
                }
            } else {
                $validatedData['office'] = null;
            }

            // จัดการ Windows
            if (!empty($this->os)) {
                $windows = Windows::find($this->os);
                if ($windows) {
                    $windows->update(['status' => 2]); // 2 = สถานะใช้งาน
                } else {
                    $validatedData['os'] = null;
                    $this->addError('os', 'ไม่พบข้อมูล Windows ที่เลือก');
                }
            } else {
                $validatedData['os'] = null;
            }


            Computer::create($validatedData);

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


    public function resetInputFields()
    {
        $this->code_com = '';
        $this->cpu = '';
        $this->socket = '';
        $this->ram = '';
        $this->storage = '';
        $this->cd_rom = '';
        $this->graphic = '';
        $this->monitor = '';
        $this->mainboard = '';
        $this->model = '';
        $this->service_tag = '';
        $this->os = '';
        $this->office = '';
        $this->user = '';
        $this->remark = '';
    }

    public function confirmEdit($id)
    {
        $this->resetErrorBag();
        $this->resetValidation();

        $this->edit = true;
        $this->showModal = true;
        $this->updateId = $id;

        $computer = Computer::findOrFail($id);

        // ตั้งค่า code_com ก่อนโหลด assets
        $this->code_com = $computer->code_com;

        // ตั้งค่าอื่นๆ
        $this->cpu = $computer->cpu;
        $this->socket = $computer->socket;
        $this->ram = $computer->ram;
        $this->storage = $computer->storage;
        $this->cd_rom = $computer->cd_rom;
        $this->graphic = $computer->graphic;
        $this->monitor = $computer->monitor;
        $this->mainboard = $computer->mainboard;
        $this->model = $computer->model;
        $this->service_tag = $computer->service_tag;
        $this->os = $computer->os;
        $this->office = $computer->office;
        $this->remark = $computer->remark;
        // จัดการข้อมูล Windows OS
        if ($computer->windows) {
            $this->os = $computer->os;
            $this->osOld = $computer->os; // เก็บค่าเดิมสำหรับการเปรียบเทียบ
        }

        // จัดการข้อมูล Office
        if ($computer->office) {
            $this->office = $computer->office;
            $this->officeOld = $computer->office; // เก็บค่าเดิมสำหรับการเปรียบเทียบ
        }

        // โหลด assets หลังจากตั้งค่า code_com แล้ว
        $this->assets = AssetInformation::where('asset_type', 'Computer')
            ->where(function ($query) use ($computer) {
                $query->Where('asset_name', $computer->code_com);
            })
            ->orderBy('asset_name')
            ->get();

        // โหลดข้อมูล Windows และ Office ที่ใช้งานได้
        $this->windows = Windows::where('status', 1)->get();
        $this->offices = Office::where('status', 1)->get();

        // เพิ่ม Windows ที่ถูกเลือกอยู่แล้วหากไม่มีในรายการ
        if ($this->os && !$this->windows->contains('id', $this->os)) {
            $selectedOs = Windows::find($this->os);
            if ($selectedOs) {
                $this->windows->push($selectedOs);
            }
        }
    }


    public function updateComputer()
    {
        if (!empty($this->code_com)) {
            $asset = AssetInformation::where('asset_name', $this->code_com)
                ->where('asset_type', 'Computer')
                ->first();
            if ($asset) {
                try {
                    $asset->update([
                        'status' => '2',
                    ]);
                } catch (\Exception $e) {
                    session()->flash('error', 'อัปเดตสถานะ Asset ไม่สำเร็จ');
                }
            } else {
                session()->flash('warning', 'ไม่พบ Asset ที่ตรงกับเงื่อนไขหรือถูกใช้งานไปแล้ว');
            }
        }

        try {
            $validatedData = $this->validate(
                [
                    'code_com' => 'nullable|string|max:255',
                    'cpu' => 'required|string|max:255',
                    'socket' => 'required|string|max:255',
                    'ram' => 'required|string|max:255',
                    'storage' => 'required|string|max:255',
                    'cd_rom' => 'required|string|max:255',
                    'graphic' => 'nullable|string|max:255',
                    'monitor' => 'nullable|string|max:255',
                    'mainboard' => 'required|string|max:255',
                    'model' => 'nullable|string|max:255',
                    'service_tag' => 'nullable',
                    'os' => 'nullable',
                    'office' => 'nullable',
                    'status' => 'nullable',
                    'remark' => 'nullable',
                    'asset_id' => 'nullable',
                ]
            );

            $computer = Computer::findOrFail($this->updateId);


            if (!empty($validatedData['os'])) {
                if ($this->os !== $this->osOld) {
                    // Update new OS record
                    $windows = Windows::findOrFail($validatedData['os']);
                    $windows->update([
                        'status' => 2,
                    ]);

                    // Reset old OS record if exists
                    if ($this->osOld) {
                        Windows::where('id', $this->osOld)->update([
                            'status' => 1,
                        ]);
                    }
                }
            } elseif ($this->osOld) {
                // If OS was removed, reset the old one
                Windows::where('id', $this->osOld)->update([
                    'status' => 1,
                ]);
            }

            if (!empty($validatedData['office'])) {
                if ($this->office !== $this->officeOld) {
                    $office = Office::findOrFail($validatedData['office']);
                    $office->update([
                        'status' => 2,
                    ]);

                    if ($this->officeOld) {
                        Office::where('id', $this->officeOld)->update([
                            'status' => 1,
                        ]);
                    }
                }
            } elseif ($this->officeOld) {
                Office::where('id', $this->officeOld)->update([
                    'status' => 1,
                ]);
            }

            if ($asset) {
                $validatedData['code_com'] = $validatedData['code_com'] ?? $asset->asset_name;
                $validatedData['model'] = $validatedData['model'] ?? $asset->asset_model;
                $validatedData['service_tag'] = $validatedData['service_tag'] ?? $asset->serial_number;
                $validatedData['photo'] = $validatedData['photo'] ?? $asset->image_path;
                $validatedData['asset_id'] = $validatedData['asset_id'] ?? $asset->asset_id;
            }

            $validatedData['status'] =  2;
            $computer->update($validatedData);

            $this->closeModal();
            $this->resetInputFields();

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );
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
        $computer = Computer::find($id);

        if ($computer) {
            $this->dispatch(
                'alertConfirmDelete',
                [
                    'deleteId' => $this->deleteId,
                ]
            );
        } else {
            session()->flash('error', 'User not found.');
        }
    }

    public function deleteItem()
    {
        $computer = Computer::find($this->deleteId);
        if ($computer) {
            $computer->delete();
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
}
