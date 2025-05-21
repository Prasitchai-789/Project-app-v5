<?php

namespace App\Livewire\Asset;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\WIN\EMDept;
use App\Models\Asset\Asset;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Asset\CategoryAsset;
use Illuminate\Support\Facades\Storage;

class AssetLive extends Component
{
    use WithFileUploads;
    use WithPagination;
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
     public $edit = false;
    public $showModal = false;
    public Asset $asset;
    public $deleteId;
    public $updateId;
    public $code_asset;
    public $list_asset;
    public $name_asset;
    public $category_asset;
    public $dept_asset;
    public $location_asset;
    public $photo_asset;
    public $status_asset = "";
    public $buy_asset;
    public $remark_asset;
    public $name;
    public $assetId;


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

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function mount(Asset $asset)
    {
        $this->asset = $asset;
    }
    public function render()
    {
        Carbon::setLocale('th');
        $categories = CategoryAsset::orderBy('id','asc')->get();
        $depts = EMDept::orderBy('DeptID', 'asc')->get();
        $assets = Asset::with('category')->orderBy('list_asset', 'desc')->paginate(10);
        return view('livewire.asset.asset-live', [
            'assets' => $assets,
            'categories' => $categories,
            'depts' => $depts,
        ]);
    }

    public function saveAsset()
    {
        try {
            $validateData = $this->validate(
                [
                    'code_asset' => 'required|string|max:255',
                    'list_asset' => 'required|string|max:255',
                    'name_asset' => 'required|string|max:255',
                    'category_asset' => 'required',
                    'dept_asset' => 'required|string|max:255',
                    'photo_asset' => 'nullable|image|max:1024',
                    'location_asset' => 'nullable',
                    'status_asset' => 'nullable',
                    'buy_asset' => 'nullable',
                    'remark_asset' => 'nullable',
                ]
            );
            if ($this->photo_asset) {
                $fileName = $this->photo_asset->getClientOriginalName();
                $filePath = 'Image_Asset/' . $fileName;


                if (Storage::disk('public')->exists($filePath)) {

                    $fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $this->photo_asset->getClientOriginalExtension();
                }

                $filePath = $this->photo_asset->storeAs('Image_Asset', $fileName, 'public');
                $validateData['photo_asset'] = $filePath;
            }

            Asset::create($validateData);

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
        $this->code_asset = '';
        $this->list_asset = '';
        $this->name_asset = '';
        $this->category_asset = '';
        $this->dept_asset = '';
        $this->location_asset = '';
        $this->photo_asset = null;
        $this->status_asset = '';
        $this->buy_asset = '';
        $this->remark_asset = '';
    }
    public function confirmEdit($id)
    {
        $this->edit = 1;
        $this->updateId = $id;
        $this->resetInputFields();
        $asset = Asset::find($id);
        $this->code_asset = $asset->code_asset;
        $this->list_asset = $asset->list_asset;
        $this->category_asset = $asset->category_asset;
        $this->name_asset = $asset->name_asset;
        $this->dept_asset = $asset->dept_asset;
        $this->location_asset = $asset->location_asset;
        $this->photo_asset = $asset->photo_asset;
        $this->status_asset = $asset->status_asset;
        $this->remark_asset = $asset->remark_asset;
        if($asset){
            $this->buy_asset = date_format(date_create($asset->buy_asset), "Y-m-d");
        }
    }

    public function updateAsset()
    {
        try {
            $validateData = $this->validate([
                'code_asset' => 'required|string|max:255',
                'list_asset' => 'required|string|max:255',
                'name_asset' => 'required|string|max:255',
                'category_asset' => 'required',
                'dept_asset' => 'required|string|max:255',
                'photo_asset' => 'nullable|image|max:1024',
                'location_asset' => 'nullable',
                'status_asset' => 'nullable',
                'buy_asset' => 'nullable',
                'remark_asset' => 'nullable',
            ]);

            $asset = Asset::findOrFail($this->updateId);

            if ($this->photo_asset) {
                $fileName = $this->photo_asset->getClientOriginalName();
                $filePath = 'Image_Asset/' . $fileName;

                // ลบไฟล์เดิม
                if ($asset->photo_asset) {
                    Storage::disk('public')->delete($asset->photo_asset);
                }

                // ตรวจสอบว่ามีไฟล์ชื่อเดียวกันอยู่ในโฟลเดอร์หรือไม่
                if (Storage::disk('public')->exists($filePath)) {
                    // เพิ่มเวลาปัจจุบันลงในชื่อไฟล์เพื่อให้ชื่อไฟล์ไม่ซ้ำกัน
                    $fileName = pathinfo($fileName, PATHINFO_FILENAME) . '_' . time() . '.' . $this->photo_asset->getClientOriginalExtension();
                    $filePath = 'Image_Asset/' . $fileName;
                }

                // บันทึกไฟล์ใหม่
                $this->photo_asset->storeAs('Image_Asset', $fileName, 'public');
                $validateData['photo_asset'] = $filePath;
            } else {
                // เก็บค่าเดิมถ้าไม่มีไฟล์ใหม่
                $validateData['photo_asset'] = $asset->photo_asset;
            }

            $asset->update($validateData);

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
        $asset = Asset::find($id);

        if ($asset) {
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
        $asset = Asset::find($this->deleteId);
        if ($asset) {
            $asset->delete();
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "ลบข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1600
            );
        } else {
            session()->flash('error', 'Computer not found.');
        }
    }

    public function saveCategory()
    {
        try {
            $validateData = $this->validate(
                [
                    'name' => 'required|string|max:255',
                ]
            );

            CategoryAsset::create($validateData);
           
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
}
