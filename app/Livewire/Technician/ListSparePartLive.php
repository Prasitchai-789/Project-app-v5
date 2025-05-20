<?php

namespace App\Livewire\Technician;

use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Technician\Machinery;
use App\Models\Technician\SparePart;
use Illuminate\Support\Facades\Storage;

class ListSparePartLive extends Component
{
    use WithFileUploads;
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $deleteId;
    public $updateId;
    public SparePart $sparePart;
    public Machinery $machinery;
    public $edit = false;
    public $showModal = false;
    public $id_machinery;
    public $name_spare;
    public $brand_spare;
    public $type_spare;
    public $model_spare;
    public $number_spare;
    public $size_spare;
    public $lubricant;
    public $kw_spare;
    public $quantity_spare;
    public $status_spare;
    public $plan_spare;
    public $breakdown_spare;
    public $remark_spare;
    public $photo_spare;
    public $start_spare;
    public $id;
    public $machineryId;
    public $plan_startDate;
    public $plan_endDate;
    public $status;
    public $page = 8;

    public $filter;


    public function toggleFilter()
    {
        $this->filter = !$this->filter;

        if ($this->filter) {
            $this->page = 10;
        } else {
            $this->page = 8;
        }
    }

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

    public function mount(SparePart $sparePart)
    {

        $this->sparePart = $sparePart;
        $this->plan_startDate = Carbon::now();
    }
    public function render()
    {
        Carbon::setLocale('th');
        $spareParts = SparePart::orderBy('plan_spare', 'ASC')
            ->paginate($this->page);
        return view('livewire.technician.list-spare-part-live', [
            'spareParts' => $spareParts,
        ]);
    }

    public function resetInputFields()
    {
        $this->id_machinery = '';
        $this->name_spare = '';
        $this->brand_spare = '';
        $this->type_spare = '';
        $this->model_spare = '';
        $this->number_spare = '';
        $this->size_spare = '';
        $this->lubricant = '';
        $this->kw_spare = '';
        $this->quantity_spare = '';
        $this->status_spare = '';
        $this->plan_spare = '';
        $this->breakdown_spare = '';
        $this->remark_spare = '';
        $this->photo_spare = '';
        $this->start_spare = '';
    }

    public function confirmEdit($id)
    {
        $this->edit = 1;
        $this->showModal = true;
        $this->updateId = $id;
        $this->resetInputFields();
        $sparePart = SparePart::find($id);
        $this->id_machinery = $sparePart->id_machinery;
        $this->name_spare = $sparePart->name_spare;
        $this->brand_spare = $sparePart->brand_spare;
        $this->type_spare = $sparePart->type_spare;
        $this->model_spare = $sparePart->model_spare;
        $this->number_spare = $sparePart->number_spare;
        $this->size_spare = $sparePart->size_spare;
        $this->lubricant = $sparePart->lubricant;
        $this->kw_spare = $sparePart->kw_spare;
        $this->quantity_spare = $sparePart->quantity_spare;
        $this->status_spare = $sparePart->status_spare;
        $this->breakdown_spare = $sparePart->breakdown_spare;
        $this->remark_spare = $sparePart->remark_spare;
        $this->photo_spare = $sparePart->photo_spare;
        if ($sparePart) {
            $this->start_spare = date_format(date_create($sparePart->start_spare), "Y-m-d");
            $this->plan_spare = date_format(date_create($sparePart->plan_spare), "Y-m-d");
        } else {
            return redirect()->back()->with('error', '');
        }
    }

    public function updateSparePart()
    {
        try {
            $validateData = $this->validate(
                [
                    // 'id_machinery' => 'required|string|max:255',
                    'name_spare' => 'required|string|max:255',
                    'brand_spare' => 'nullable|string|max:255',
                    'type_spare' => 'nullable|string|max:255',
                    'model_spare' => 'nullable|string|max:255',
                    'number_spare' => 'nullable|string|max:255',
                    'size_spare' => 'nullable|string|max:255',
                    'lubricant' => 'nullable|string|max:255',
                    'kw_spare' => 'nullable|string|max:255',
                    'quantity_spare' => 'nullable|string|max:255',
                    'status_spare' => 'nullable|string|max:255',
                    'plan_spare' => 'nullable|date',
                    // 'breakdown_spare' => 'nullable',
                    'remark_spare' => 'nullable',
                    // 'photo_spare' => 'nullable|image|max:4072',
                    'start_spare' => 'nullable|date',
                ]
            );

            $sparePart = SparePart::findOrFail($this->updateId);

            if ($this->photo_spare) {
                $sparePart = SparePart::findOrFail($this->updateId);


                if ($sparePart->photo_spare) {
                    Storage::delete('public/' . $sparePart->photo_spare);
                }

                if ($this->photo_spare instanceof \Illuminate\Http\UploadedFile) {

                    $fileName = pathinfo($this->photo_spare->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension = $this->photo_spare->getClientOriginalExtension();


                    $filePath = 'Image_spare/' . $fileName . '.' . $extension;
                    if (Storage::disk('public')->exists($filePath)) {

                        $fileName = $fileName . '_' . time() . '.' . $extension;
                    }


                    $filePath = $this->photo_spare->storeAs('Image_spare', $fileName, 'public');
                    $validateData['photo_spare'] = $filePath;
                } else {

                    $validateData['photo_spare'] = $this->photo_spare;
                }
            }

            // $validateData['id_machinery'] = $this->machinery->id;
            $sparePart->update($validateData);

            $this->closeModal();
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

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
