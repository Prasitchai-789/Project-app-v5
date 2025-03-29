<?php
namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\HRE\Report;
use App\Models\HRE\Material;
use Livewire\WithPagination;
use App\Models\HRE\StockCard;
use Illuminate\Support\Facades\DB;

class ReportLive extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $department_id;
    public $stock_name;
    public $material_name;
    public $startDate;  // ตัวแปรสำหรับวันที่เริ่มต้น
    public $endDate;    // ตัวแปรสำหรับวันที่สิ้นสุด

    public function filterByDate()
{
    $this->render();
}

public function mount()
{
    $this->startDate = StockCard::min('created_at');
    $this->endDate = StockCard::max('created_at');
}

public function updated($propertyName)
{
    if ($propertyName === 'startDate' || $propertyName === 'endDate') {
        $this->render();
    }
}

public function render()
{
    $materials = Material::orderBy('material_name', 'asc')->get();
    $reports = Report::orderBy('id', 'asc')->paginate(8);

    $departments = [
        1010 => 'MD',
        1000 => 'HRE',
        1001 => 'ACC',
        1002 => 'RPO',
        1003 => 'MAR',
        1004 => 'PUR',
        1005 => 'QAC',
        1006 => 'PRO',
        1007 => 'SEC',
        1008 => 'SHE',
        1009 => 'QMR',
        1012 => 'ITE',
        1011 => 'MUN',
        1013 => 'PSK',
    ];
        // กำหนดค่าดีฟอลต์ถ้ายังไม่มีการเลือกวันที่
        $this->startDate = $this->startDate ?? now()->startOfMonth()->toDateString();
        $this->endDate = $this->endDate ?? now()->endOfMonth()->toDateString();
        $stocks = StockCard::select(
            'stock_name',
            DB::raw('SUM(CASE WHEN department_id = 1000 AND status = 2 THEN stock_volume ELSE 0 END) AS HRE'),
            DB::raw('SUM(CASE WHEN department_id = 1001 AND status = 2 THEN stock_volume ELSE 0 END) AS ACC'),
            DB::raw('SUM(CASE WHEN department_id = 1002 AND status = 2 THEN stock_volume ELSE 0 END) AS RPO'),
            DB::raw('SUM(CASE WHEN department_id = 1003 AND status = 2 THEN stock_volume ELSE 0 END) AS MAR'),
            DB::raw('SUM(CASE WHEN department_id = 1004 AND status = 2 THEN stock_volume ELSE 0 END) AS PUR'),
            DB::raw('SUM(CASE WHEN department_id = 1005 AND status = 2 THEN stock_volume ELSE 0 END) AS QAC'),
            DB::raw('SUM(CASE WHEN department_id = 1006 AND status = 2 THEN stock_volume ELSE 0 END) AS PRO'),
            DB::raw('SUM(CASE WHEN department_id = 1007 AND status = 2 THEN stock_volume ELSE 0 END) AS SEC'),
            DB::raw('SUM(CASE WHEN department_id = 1008 AND status = 2 THEN stock_volume ELSE 0 END) AS SHE'),
            DB::raw('SUM(CASE WHEN department_id = 1009 AND status = 2 THEN stock_volume ELSE 0 END) AS QMR'),
            DB::raw('SUM(CASE WHEN department_id = 1010 AND status = 2 THEN stock_volume ELSE 0 END) AS MD'),
            DB::raw('SUM(CASE WHEN department_id = 1011 AND status = 2 THEN stock_volume ELSE 0 END) AS MUN'),
            DB::raw('SUM(CASE WHEN department_id = 1012 AND status = 2 THEN stock_volume ELSE 0 END) AS ITE'),
            DB::raw('SUM(CASE WHEN department_id = 1013 AND status = 2 THEN stock_volume ELSE 0 END) AS PSK'),
            DB::raw('SUM(CASE WHEN status = 2 THEN stock_volume ELSE 0 END) AS total_stock'), // รวมทั้งหมดที่ลดและ status = 2
            // DB::raw('SUM(CASE WHEN status = 1 THEN stock_volume ELSE 0 END) AS report_sum'),
            DB::raw('SUM(CASE WHEN status = 1 THEN stock_volume ELSE 0 END) AS report_in')
        )
        ->whereBetween('created_at', [$this->startDate, $this->endDate])
        ->groupBy('stock_name')
        ->paginate(10);

        $sumStocks = StockCard::where('status', 1)
        ->select('stock_name', DB::raw('SUM(stock_volume) as total_volume'))
        ->groupBy('stock_name')
        ->orderBy('stock_name', 'asc') // เรียงตาม stock_name
        ->get();
        
    return view('livewire.hre.report-live', [
        'materials' => $materials,
        'stocks' => $stocks,
        'reports' => $reports,
        'departments' => $departments,
        'sumStocks' => $sumStocks
    ]);
}




}