<?php

namespace App\Livewire\PRO;

use Livewire\Component;
use App\Events\PusherPickup;
use Livewire\WithPagination;
use App\Models\PRO\CountTrainDT;
use App\Models\PRO\CountTrainHD;
use Illuminate\Support\Facades\DB;

class CountTrainLive extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';
    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'cancelConfirmed' => 'cancelItem',
    ];
    public $edit = false;
    public $showModal = false;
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

    public function openModal()
    {
        $this->edit = false;
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->showModal = false;
    }
    public function saveShift()
    {
        $validatedData = $this->validate(
            [
                'CTNo' => 'nullable',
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
        DB::transaction(function () use ($validatedData) {
            CountTrainHD::create($validatedData);
        });
        session()->flash('message', 'บันทึกข้อมูลสำเร็จ');
        $this->resetInput();
        $this->dispatchBrowserEvent('close-modal');
    }
    public function setSelectShift()
    {
        $this->CTID;
        $this->count = CountTrainDT::where('CTID',  $this->CTID)->count() ?? 0;
        $GroupWork = CountTrainHD::where('CTID', $this->CTID)->first();
        $this->CTGroupWork = $GroupWork->CTGroupWork;
        $this->CTDateStart = $GroupWork->CTDateStart;
        $this->CTTimeStart = $GroupWork->CTTimeStart;
        $this->CTTimeEnd = $GroupWork->CTTimeEnd;
    }

    public function mount()
    {
        // ดึงค่า count จากฐานข้อมูลเมื่อโหลดครั้งแรก
        $this->count = CountTrainDT::where('CTID',  $this->CTID)->count() ?? 0;
    }
    public function increment()
    {
        // ถ้า CTID ไม่ว่าง
        if (!empty($this->CTID)) {
        $this->count++;
        // กำหนดค่า CTList จากค่า count ใหม่
        $this->CTList = $this->count;
        $this->CTAmnt = $this->count;
            // หาข้อมูลกลุ่มงานจาก CTID
            $GroupWork = CountTrainHD::where('CTID', $this->CTID)->first();
            // กำหนดค่า CTGroupWork จากข้อมูลที่พบ
            $this->CTGroupWork = $GroupWork->CTGroupWork;
            $validatedData = $this->validate([
                'CTID' => 'required',
                'CTList' => 'required',
                'CTGroupWork' => 'required',
            ]);
            $validatedData['CTList'] = $this->count;
            DB::transaction(function () use ($validatedData) {
                CountTrainDT::create($validatedData);
            });

            $validatedAmnt = $this->validate([
                'CTAmnt' => 'required',
            ]);
            $validatedAmnt['CTAmnt'] = $this->count;
            $Amnt = CountTrainHD::where('CTID', $this->CTID)->first();
            $Amnt->update($validatedAmnt);

            event(new PusherPickup([
                'position' => "center",
                 'icon' => "error",
                 // 'title' => "พบรายการขอนุญาตใช้รถ",
                //  'text' => "พบรายการขอนุญาตใช้รถ",
                 'showConfirmButton' => false,
                 'timer' => 2500
             ]));
        } else {
            // ถ้า CTID ว่าง ให้แสดงโมดัลเพื่อแจ้งเตือนให้เลือกกะทำงาน
            $this->showModal = true;
        }
    }

    public function decrement()
    {
        $this->count--;
        $this->CTAmnt = $this->count;
        // หา id ของรายการล่าสุดที่ถูกสร้างขึ้น
        $latestEntry = CountTrainDT::latest()->where('CTID', $this->CTID)->first();

        // ถ้ามีรายการที่ถูกสร้างล่าสุดอยู่
        if ($latestEntry) {
            // ลบรายการที่ถูกสร้างล่าสุดออกจากฐานข้อมูล
            $latestEntry->delete();
            $validatedAmnt = $this->validate([
                'CTAmnt' => 'required',
            ]);
            $validatedAmnt['CTAmnt'] = $this->count;
            $Amnt = CountTrainHD::where('CTID', $this->CTID)->first();
            $Amnt->update($validatedAmnt);
        }
    }
    public function setShift()
    {
        $this->edit = false;
    }
    public function render()
    {
        $latestDate = CountTrainHD::max('created_at');
        $shifts = CountTrainHD::whereDate('created_at', $latestDate)
            ->orderBy('created_at', 'ASC')
            ->get();
        $ctgroup = $this->CTGroupWork;
        return view('livewire.pro.count-train-live', [
            'shifts' => $shifts,
            'ctgroup' => $ctgroup,

        ]);
    }
}
