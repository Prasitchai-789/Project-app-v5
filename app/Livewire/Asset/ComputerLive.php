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
use Illuminate\Support\Facades\Storage;

class ComputerLive extends Component
{
    use WithFileUploads;
    use WithPagination;
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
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
    // public $offices;
    public $deleteId;
    public $updateId;
    public $currentPath;
    public $oldPhoto;
    public $filter;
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
                    'mainboard' => 'required|string|max:255',
                    'model' => 'required|string|max:255',
                    'service_tag' => 'nullable',
                    // 'monitor' => 'nullable',
                    'os' => 'nullable',
                    'office' => 'nullable',
                    // 'user' => 'nullable',
                    'status' => 'nullable',
                    'photo' => 'image|max:4096',
                    'remark' => 'nullable',
                ]
            );

            if ($this->photo) {
                if ($this->photo instanceof \Illuminate\Http\UploadedFile) {
                    // Get original filename without extension
                    $originalName = pathinfo($this->photo->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension = $this->photo->getClientOriginalExtension();

                    // Create timestamp suffix
                    $timestamp = now()->format('Ymd_His');

                    // Create new filename with timestamp
                    $fileName = "{$originalName}_{$timestamp}.{$extension}";

                    // Store the file
                    $filePath = $this->photo->storeAs('Image_computer', $fileName, 'public');

                    $validatedData['photo'] = $filePath;
                } else {
                    $validatedData['photo'] = $this->photo;
                }
            }

            //    if (($validatedData['user']) == '') {
            //         $validatedData['status'] = '';
            //     } else {
            //         $validatedData['status'] = 1;
            //     }

            Computer::create($validatedData);

            // $computer = Computer::latest('id')->first();
            // $this->idLast = $computer ? $computer->id : null;

            // if ($validatedData['os'] == '') {
            // } else {
            //     $windows = Windows::findOrFail($validatedData['os']);
            //     $windows->status = 2;
            //     $windows->code_com = $this->idLast++;
            //     $windows->save();
            // }

            // if ($validatedData['office'] == '') {
            // } else {
            //     $office = Office::findOrFail($validatedData['office']);
            //     $office->status = 2;
            //     $office->code_com = $this->idLast++;
            //     $office->save();
            // }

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
        $this->edit = 1;
        $this->showModal = true;
        $this->updateId = $id;
        $computer = Computer::find($id);
        $this->code_com = $computer->code_com;
        $this->cpu = $computer->cpu;
        $this->socket = $computer->socket;
        $this->ram = $computer->ram;
        $this->storage = $computer->storage;
        $this->cd_rom = $computer->cd_rom;
        $this->graphic = $computer->graphic;
        $this->mainboard = $computer->mainboard;
        $this->model = $computer->model;
        $this->service_tag = $computer->service_tag;
        $this->osOld = $computer->os;
        $this->os = $computer->os;
        $this->officeOld = $computer->office;
        $this->office = $computer->office;
        $this->remark = $computer->remark;
        $this->user = $computer->user;
        $this->oldPhoto = $computer->photo;
        if (! $this->windows->contains('id', $this->os)) {
            $selectedOs = Windows::find($this->os);
            if ($selectedOs) {
                $this->windows->push($selectedOs);
            }
        }
    }

    public function updateComputer()
    {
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
                    'mainboard' => 'required|string|max:255',
                    'model' => 'required|string|max:255',
                    'service_tag' => 'nullable',
                    // 'monitor' => 'nullable',
                    'os' => 'nullable',
                    'office' => 'nullable',
                    'status' => 'nullable',
                    // 'user' => 'nullable',
                    'photo' => 'nullable',
                    'remark' => 'nullable',
                ]
            );

            $computer = Computer::findOrFail($this->updateId);

            if ($this->photo instanceof \Illuminate\Http\UploadedFile) {
                $oldPhoto = $this->oldPhoto;
                if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                    Storage::disk('public')->delete($oldPhoto);
                }
                // Generate filename with timestamp
                $originalName = pathinfo($this->photo->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $this->photo->getClientOriginalExtension();
                $timestamp = now()->format('Ymd_His');
                $fileName = Str::slug($originalName) . '_' . $timestamp . '.' . $extension;

                $filePath = $this->photo->storeAs('Image_computer', $fileName, 'public');
                $validatedData['photo'] = $filePath;
            } else {
                $validatedData['photo'] = $this->oldPhoto;
            }


            if (!empty($validatedData['os'])) {
                if ($this->os !== $this->osOld) {
                    // Update new OS record
                    $windows = Windows::findOrFail($validatedData['os']);
                    $windows->update([
                        'status' => 2,
                        'code_com' => $this->updateId
                    ]);

                    // Reset old OS record if exists
                    if ($this->osOld) {
                        Windows::where('id', $this->osOld)->update([
                            'status' => 1,
                            'code_com' => null
                        ]);
                    }
                }
            } elseif ($this->osOld) {
                // If OS was removed, reset the old one
                Windows::where('id', $this->osOld)->update([
                    'status' => 1,
                    'code_com' => null
                ]);
            }

            if (!empty($validatedData['office'])) {
                if ($this->office !== $this->officeOld) {
                    $office = Office::findOrFail($validatedData['office']);
                    $office->update([
                        'status' => 2,
                        'code_com' => $this->updateId
                    ]);

                    if ($this->officeOld) {
                        Office::where('id', $this->officeOld)->update([
                            'status' => 1,
                            'code_com' => null
                        ]);
                    }
                }
            } elseif ($this->officeOld) {
                Office::where('id', $this->officeOld)->update([
                    'status' => 1,
                    'code_com' => null
                ]);
            }

            $validatedData['status'] = empty($validatedData['user']) ? null : 1;

            $computer->update($validatedData);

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
            // จัดการกรณีที่ไม่พบผู้ใช้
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
