<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\WIN\EMDept;
use App\Models\HRE\Employee;
use App\Models\HRE\Material;
use App\Models\WIN\EmpTitle;
use App\Models\WIN\Religion;
use Livewire\WithPagination;
use App\Models\HRE\StockCard;
use App\Models\WIN\Education;
use App\Models\WIN\WebappDept;
use App\Models\Location\WebCity;
use App\Models\Location\Province;

class StockCardLive extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $edit = false;
    public $showModal = false;
    public $showEdit = false;
    public $deleteId;
    public $updateId;
    public $created_at;
    public $status = 2;
    public
        $stock_date,
        $stock_code,
        $stock_name,
        $stock_volume,
        $stock_balance,
        $stock_unit,
        $detail,
        $user_id,
        $department_id,
        $startDate,
        $date;


    public bool $isLoading = false;

    public function initLoading()
    {
        $this->isLoading = true;
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function openEdit()
    {
        $this->showEdit = true;
    }

    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
        $this->showEdit = false;
    }

    public function updatedUserId($value)
    {
        // ค้นหา DeptID จาก user_id
        $employee = Employee::find($value);

        // กำหนดค่า DeptID ลงใน $department_id
        if ($employee) {
            $this->department_id = $employee->DeptID;
        }
    }

    public function resetInputFields()
    {
        // $this->stock_date = Carbon::now()->format('Y-m-d');
        $this->stock_code = '';
        $this->stock_name = '';
        $this->stock_volume = '';
        $this->stock_unit = '';
        $this->user_id = '';
        $this->detail = '';
        $this->department_id = '';
    }

    public function filterByDate()
    {
        $this->date = $this->startDate;
    }

    public function render()
    {
        $depts = EMDept::OrderBy('DeptName', 'asc')->get();
        $employees = Employee::OrderBy('EmpName', 'asc')->get();
        $materials = Material::OrderBy('material_name', 'asc')->get();
        if ($this->date) {
            $stocks = StockCard::where('created_at', $this->date)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            $stocks = StockCard::with('stock')  // ดึงข้อมูล stock ที่เกี่ยวข้อง
                ->OrderBy('created_at', 'desc')->paginate(10);
        }


        return view('livewire.hre.stock-card-live', [
            'depts' => $depts,
            'employees' => $employees,
            'stocks' => $stocks,
            'materials' => $materials,
        ]);
    }

    public function saveStockCard()
    {
        $validatedData = $this->validate([
            'created_at' => 'required',
            'stock_name' => 'required',
            'stock_volume' => 'required',
            'user_id' => 'required',
            'status' => 'nullable',
            'detail' => 'nullable',
            'department_id' => 'required',
        ]);
        // เรียกใช้ฟังก์ชัน updatedUserId เพื่ออัปเดต department_id
        $this->updatedUserId($validatedData['user_id']);

        $material = Material::find($validatedData['stock_name']);
        if ($this->status == 1) {
            $material->update(['material_balance' => $material->material_balance + $validatedData['stock_volume']]);
        } else {
            $material->update(['material_balance' => $material->material_balance - $validatedData['stock_volume']]);
        }

        StockCard::create($validatedData);

        $this->dispatch(
            'alert',
            position: "center",
            icon: "success",
            title: "บันทึกข้อมูลสำเร็จ",
            showConfirmButton: false,
            timer: 1500
        );

        $this->closeModal();
    }
    public function editStockCard($id)
    {
        $stock = StockCard::findOrFail($id);
        $this->updateId = $id; // กำหนดค่าให้ updateId
        $this->created_at = $stock->created_at;
        $this->stock_name = $stock->stock_name;
        $this->stock_volume = $stock->stock_volume;
        $this->user_id = $stock->user_id;
        $this->status = $stock->status;
        $this->detail = $stock->detail;
        $this->edit = true;  // ตั้งค่าว่าอยู่ในโหมดแก้ไข
        $this->showEdit = true; // เปิด Modal
    }
    public function updateStockCard()
    {
        $validatedData = $this->validate([
            'stock_name' => 'required',
            'stock_volume' => 'required',
            'user_id' => 'required',
            'status' => 'nullable',
            'detail' => 'nullable',
            'department_id' => 'nullable',
        ]);

        // ถ้า department_id ยังไม่ได้ถูกกำหนด (กรณีที่ user_id เปลี่ยนแปลง)
        if (!$this->department_id) {
            $this->updatedUserId($validatedData['user_id']);
        }

        if ($this->updateId) {
            $stock = StockCard::findOrFail($this->updateId);
            $oldStockVolume = $stock->stock_volume; // เก็บค่า stock_volume เดิม
            $oldStatus = $stock->status;

            // เก็บค่า department_id เดิม หากไม่มีการเปลี่ยนแปลง
            $validatedData['department_id'] = $this->department_id ?: $stock->department_id;
            $validatedData['updated_at'] = now();
            $validatedData['created_at'] = $this->created_at;
            // อัปเดต StockCard
            $stock->update($validatedData);

            // คำนวณการเปลี่ยนแปลง
            $material = Material::find($validatedData['stock_name']);
            $newStockVolume = $validatedData['stock_volume'];
            $newStatus = $validatedData['status'];

            if ($oldStatus == $newStatus) {
                if ($this->status == 1) {
                    if ($newStockVolume > $oldStockVolume) {
                        $newStocke = $newStockVolume - $oldStockVolume;
                        $newMaterial = $material->material_balance + $newStocke;
                    } else {
                        $newStocke = $oldStockVolume - $newStockVolume;
                        $newMaterial = $material->material_balance - $newStocke;
                    }
                    $material->update(['material_balance' => $newMaterial]);
                }
                // ถ้าการเปลี่ยนแปลงเป็นการลด
                else {

                    if ($newStockVolume > $oldStockVolume) {
                        $newStocke = $newStockVolume - $oldStockVolume;
                        $newMaterial = $material->material_balance - $newStocke;
                    } else {
                        $newStocke = $oldStockVolume - $newStockVolume;
                        $newMaterial = $material->material_balance + $newStocke;
                    }
                    $material->update(['material_balance' => $newMaterial]);
                }
            } else {
                if ($oldStatus > $newStatus) {
                    $a = $oldStockVolume + $newStockVolume;
                    $newMaterial = $material->material_balance + $a;
                    $material->update(['material_balance' => $newMaterial]);
                } else {
                    $a = $oldStockVolume + $newStockVolume;
                    $newMaterial = $material->material_balance - $a;
                    $material->update(['material_balance' => $newMaterial]);
                }
            }

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "แก้ไขข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );
        } else {
            $this->dispatch('alert', [
                'position' => "center",
                'icon' => "error",
                'title' => "ไม่พบข้อมูลที่ต้องการแก้ไข",
                'showConfirmButton' => true,
            ]);
        }

        $this->closeModal();
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $stock = StockCard::find($id);
        $this->dispatch(
            'alertConfirmDelete',
            [
                'deleteId' => $this->deleteId,
            ]
        );
        if ($stock) {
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
        $stock = StockCard::findOrFail($this->deleteId);
        $material = Material::find($stock->stock_name);  // stock_name ควรเป็น material_id
        if ($material) {
            if ($stock->status == 1) {
                $material->update(['material_balance' => $material->material_balance - $stock->stock_volume]);
            } else {
                $material->update(['material_balance' => $material->material_balance + $stock->stock_volume]);
            }

            // ลบข้อมูล StockCard ที่เลือก
            $stock->delete();

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "ลบข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );
        } else {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "ไม่พบข้อมูล Material ที่เกี่ยวข้อง",
                showConfirmButton: true
            );
        }
    }
}
