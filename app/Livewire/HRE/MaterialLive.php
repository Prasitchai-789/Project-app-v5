<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\HRE\Material;
use Livewire\WithPagination;
use App\Models\HRE\StockCard;
use App\Models\HRE\ProductType;


class MaterialLive extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];

    public $edit = false;
    public $showEdit = false;
    public $showModal = false;
    public $showModal1 = false;
    public $deleteId;
    public $updateId;
    public $created_at;
    // public $material_code;
    public $material_name;
    public $material_type;
    public $material_balance;
    public $material_unit;
    public $product_type;
    public $material_min;
    public $search = '';
    public bool $isLoading = false;

    public function initLoading()
    {
        $this->isLoading = true;
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function openModal1()
    {
        $this->showModal1 = true;
    }

    public function openEdit()
    {
        $this->showEdit = true;
    }

    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
        $this->showModal1 = false;
        $this->showEdit = false;
    }

    public function resetInputFields()
    {
        // $this->material_code = '';
        $this->material_name = '';
        $this->material_type = '';
        $this->material_balance = '';
    }

    public function render()
    {

        $query = Material::query()
            ->when($this->search, function ($query) {
                return $query->where('material_name', 'like', '%' . $this->search . '%');
            });
        $materials = $query->orderBy('material_name', 'asc')->paginate(10);
        $productTypes = ProductType::OrderBy('product_type', 'asc')->get();
        $stocks = StockCard::OrderBy('stock_volume', 'asc')->get();

         return view('livewire.hre.material-live', [
            'materials' => $materials,
            'productTypes' => $productTypes,
            'stocks' => $stocks,
        ]);
    }

    public function saveMaterial()
    {
        $validatedData = $this->validate([
            // 'material_code' => 'required',
            'material_name' => 'required',
            'material_type' => 'required',
            // 'material_balance' => 'nullable',
            'material_unit' => 'required',
            'material_min' => 'required',
        ]);
        Material::create($validatedData);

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

    public function editMaterial($id)
    {
        $material = Material::findOrFail($id);

        $this->updateId = $id; // กำหนดค่าให้ updateId
        $this->material_name = $material->material_name;
        $this->material_type = $material->material_type;
        $this->material_unit = $material->material_unit;
        $this->material_min = $material->material_min;

        $this->edit = true;  // ตั้งค่าว่าอยู่ในโหมดแก้ไข
        $this->showEdit = true; // เปิด Modal
    }
    public function updateMaterial()
    {
    $validatedData = $this->validate([
        'material_name' => 'required',
        'material_type' => 'required',
        'material_unit' => 'required',
        'material_min' => 'required',
    ]);

    if ($this->updateId) {
       $material =  Material::findOrFail($this->updateId);
       $material->update($validatedData);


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
        $material = Material::find($id);
        $this->dispatch(
            'alertConfirmDelete',
            [
                'deleteId' => $this->deleteId,
            ]
        );
    if ($material) {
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
        Material::findOrFail($this->deleteId)->delete();

        $this->dispatch(
            'alert',
            position: "center",
            icon: "success",
            title : "ลบข้อมูลสำเร็จ",
            showConfirmButton: false,
            timer: 1500
        );
    }

    public function saveProductType()
    {
        $validatedData = $this->validate([
            'product_type' => 'required',
        ]);
        ProductType::create($validatedData);
        $this->dispatch(
            'alert',
            position: "center",
            icon: "success",
            title : "บันทึกข้อมูลสำเร็จ",
            showConfirmButton: false,
            timer: 1500
        );
        $this->closeModal();
    }

}
