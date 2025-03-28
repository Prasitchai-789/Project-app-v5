<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\PRO\Production;
use App\Models\WIN\WebappPOInv;
use App\Models\PRO\CountTrainHD;
use Illuminate\Support\Facades\DB;

class ReportAllLive extends Component
{

    public WebappPOInv $webappPOInv;
    public $selectedDate;
    public $subDate;
    public $ItemOfDate = 0;
    public $totalPalmOfDate = 0;
    public $sumPickup = 0;
    public $progressGoodNet = 0;
    public $progressCTAmnt = 0;
    public $sumFFBProcess = 0;
    public $maxProduction = 0;
    public $progressFFBProcess = 0;
    public $ramFFB = 0;
    public $FFBRemain = 0;
    public $sumPalms = 0;
    public function render()
    {
        $this->selectedDate = date('Y-m-d');
        $this->subDate = Carbon::parse($this->selectedDate)->subDay()->format('Y-m-d');
        $dailySums = WebappPOInv::selectRaw("CONVERT(DATE, DocuDate) as DocuDate, SUM(GoodNet) as total")
            ->groupBy(DB::raw("CONVERT(DATE, DocuDate)"))
            ->get();
        // ค่าผลรวมที่มากที่สุด
        $maxGoodNet = $dailySums->max('total');


        // หาวันที่ที่มีค่าผลรวมมากที่สุด
        // $maxDate = $dailySums->where('total', $maxGoodNet)->pluck('DocuDate');
        // dd($maxDate);

        $webappPOInvQuery = WebappPOInv::whereDate('DocuDate', $this->selectedDate)->get();

        $this->FFBRemain = (int) Production::whereDate('Date', $this->subDate)->value('FFBRemain') ?? 0;
        // นับจำนวน Item ที่ไม่มีค่า Amnt2
        $this->ItemOfDate = $webappPOInvQuery->whereNull('Amnt2')->count();

        // คำนวณค่าต่าง ๆ จาก Collection ลดการ Query ซ้ำ
        $this->totalPalmOfDate = $webappPOInvQuery->sum('GoodNet') + $this->FFBRemain;
        $this->sumPalms = $webappPOInvQuery->sum('GoodNet');

        $this->sumPickup = CountTrainHD::whereDate('created_at', $this->selectedDate)->sum('CTAmnt') ?? 0;
        $dailySumPickup = CountTrainHD::selectRaw("CONVERT(DATE, created_at) as created_at, SUM(CTAmnt) as total")
            ->groupBy(DB::raw("CONVERT(DATE, created_at)"))
            ->get();

        $maxCTAmnt = $dailySumPickup->max('total');

        $this->sumFFBProcess = $this->sumPickup * 3500;
        $this->ramFFB = $this->totalPalmOfDate - $this->sumFFBProcess;

        $this->maxProduction = Production::max('FFBGoodQty');
        
        // คำนวณ Progress Bar
        $this->progressGoodNet = ($this->totalPalmOfDate / $maxGoodNet) * 100;
        $this->progressCTAmnt = ($this->sumPickup / $maxCTAmnt) * 100;
        $this->progressFFBProcess = ($this->sumFFBProcess / ($this->maxProduction * 1000)) * 100;

        return view('livewire.dashboard.report-all-live', [
            'totalPalmOfDate' => $this->totalPalmOfDate,
            'sumPickup' => $this->sumPickup,
            'maxGoodNet' => $maxGoodNet,
        ]);
    }
}
