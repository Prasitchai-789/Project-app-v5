<?php

namespace App\Livewire\PRO;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PRO\CountTrainDT;
use App\Models\PRO\CountTrainHD;
use Illuminate\Support\Facades\DB;

class SetShiftLive extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';
    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'cancelConfirmed' => 'cancelItem',
    ];
    public $edit = false;
    public $showModal = false;
    public CountTrainHD $countTrainHD;
    public $deleteId;
    public $cancelId;
    public $updateId;
    public $selectedDate;
    public $CTList;
    public $CTID;
    public $CTNo;
    public $CTDateStart;
    public $CTDateEnd;
    public $CTTimeStart;
    public $CTTimeEnd;
    public $CTAmnt;
    public $CTGroupWork;
    public $CTShift;
    public $CTRemarks;
    public $selectShift;
    public $count = 0;
    public $today;
    public $created_at;

    public function openModal()
    {
        $this->edit = false;
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->showModal = false;
        $this->resetInputFields();
    }

    public function resetInputFields()
    {
        $this->created_at = '';
        $this->CTDateStart = '';
        $this->CTDateEnd = '';
        $this->CTTimeStart = '';
        $this->CTTimeEnd = '';
        $this->CTAmnt = '';
        $this->CTGroupWork = '';
        $this->CTShift = '';
        $this->CTRemarks = '';
    }

    public function render()
    {
        $setShifts = CountTrainHD::orderBy('id', 'DESC')->paginate(10);
        return view('livewire.pro.set-shift-live', [
            'setShifts' => $setShifts,
        ]);
    }
    public function saveShift()
    {
        $validatedData = $this->validate(
            [
                'created_at' => 'required',
                'CTDateStart' => 'required',
                'CTDateEnd' => 'required',
                'CTTimeStart' => 'required',
                'CTTimeEnd' => 'required',
                'CTAmnt' => 'nullable',
                'CTGroupWork' => 'required',
                'CTShift' => 'required',
                'CTRemarks' => 'nullable',
            ]
        );
        $latestCTID = CountTrainDT::latest('id')->value('CTID');
        $validatedData['CTID'] = $latestCTID ? $latestCTID + 1 : 1;
        CountTrainHD::create($validatedData);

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

    public function confirmEdit($id)
    {
        $this->showModal = true;
        $this->edit = true;
        $this->updateId = $id;
        $setShift = CountTrainHD::find($id);
        if ($setShift) {
            $this->CTShift = $setShift->CTShift;
            $this->CTGroupWork = $setShift->CTGroupWork;
            $this->created_at = date_format(date_create($setShift->created_at), "Y-m-d");
            $this->CTDateStart = date_format(date_create($setShift->CTDateStart), "Y-m-d");
            $this->CTDateEnd = date_format(date_create($setShift->CTDateEnd), "Y-m-d");
            $this->CTTimeStart = strftime('%H:%M', strtotime($setShift->CTTimeStart));;
            $this->CTTimeEnd = strftime('%H:%M', strtotime($setShift->CTTimeEnd));;
            $this->CTRemarks = $setShift->CTRemarks;
        } else {
            return redirect()->back()->with('error', ' data not found');
        }
    }

    public function updateShift()
    {
        try {
            $validatedData = $this->validate(
                [
                    'CTNo' => 'nullable',
                    'created_at' => 'required',
                    'CTDateStart' => 'required',
                    'CTDateEnd' => 'required',
                    'CTTimeStart' => 'required',
                    'CTTimeEnd' => 'required',
                    'CTAmnt' => 'nullable',
                    'CTGroupWork' => 'required',
                    'CTShift' => 'required',
                    'CTRemarks' => 'nullable',
                ]
            );
            $validatedData['CTAmnt'] = CountTrainDT::where('id', $this->updateId)->count();

            $countTrainHD = CountTrainHD::where('CTID', $this->updateId)->first();
            $validatedData['created_at'] = $this->created_at;
            $countTrainHD->update($validatedData);

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );
            $this->closeModal();
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                showConfirmButton: false,
                timer: 1500
            );
            $this->closeModal();
        }
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $countTrainHD = CountTrainHD::find($id);

        if ($countTrainHD) {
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
        $countTrainHD = CountTrainHD::find($this->deleteId);
        if ($countTrainHD) {
            $countTrainHD->delete();
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "ลบข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1600
            );
            $this->closeModal();
        } else {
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
}
