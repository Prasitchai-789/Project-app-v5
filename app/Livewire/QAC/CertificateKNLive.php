<?php

namespace App\Livewire\QAC;

use Carbon\Carbon;
use Livewire\Component;
use App\Events\PusherCOA;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use App\Models\MAR\SalesPlan;
use App\Models\QAC\Certificate;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Notify\Telegram;

class CertificateKNLive extends Component
{
    use WithPagination;
    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'approveCOA' => 'approveCOA',
        'rejectCOA' => 'rejectCOA',
    ];
    public $edit = false;
    public SalesPlan $salesPlan;
    public $showModal = false;
    public $deleteId;
    public $cancelId;
    public $updateId;
    public $SOPID;
    public $selectedDate;
    public $spec_shell;
    public $spec_kn_moisture;
    public $result_shell;
    public $result_kn_moisture;
    public $coa_number;
    public $coa_lot;
    public $coa_tank;
    public $coa_user;
    public $coa_mgr;
    public $coa_remark;
    public $status = 'W';
    public $status_approve;
    public $status_reject;
    public $date_coa;
    public $EmpName;
    public $certificate;
    public $approveId;
    public $EmpID;
    public $formattedNumber;
    public $thaiYear;
    public $good_name;
    public $cust_name;
    public $car_number;
    public $thaiYearNum;
    public $thaiMonth;
    public $search = '';

    public bool $isLoading = false;
    public function initLoading()
    {
        $this->isLoading = true;
    }
    public function openModal()
    {
        $this->edit = false;
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
    }
    public function resetInputFields()
    {
        $this->salesPlan = new SalesPlan();
        $this->edit = false;
        $this->showModal = false;
        $this->deleteId = null;
        $this->cancelId = null;
        $this->updateId = null;
        $this->SOPID = null;
        $this->result_shell = null;
        $this->result_kn_moisture = null;
        $this->coa_number = null;
        $this->coa_lot = null;
        $this->coa_tank = null;
    }

    public function mount()
    {
        $this->selectedDate = now()->format('Y-m-d');
        $employeeUser = Auth::user();
        if ($employeeUser) {
            $employeeId = $employeeUser->emp_id;
        } else {
            $employeeId = null;
        }
        $employees = Employee::where('EmpID', $employeeId)
            ->first();
        if ($employees) {
            $this->EmpName = $employees->EmpName;
            $this->EmpID = $employees->EmpID;
        } else {
            $this->EmpName = null;
        }
        $countCOA = Certificate::whereIn('SOPID', SalesPlan::where('GoodID', '2152')->pluck('SOPID'))
            ->whereYear('created_at', now()->year) // เงื่อนไขนับเฉพาะปีปัจจุบัน
            ->orderBy('created_at', 'desc')
            ->count();

        $runNumber = $countCOA + 63;

        if ($runNumber < 1000) {
            $this->formattedNumber = str_pad($runNumber, 4, '0', STR_PAD_LEFT);
        } else {
            $this->formattedNumber = $runNumber;
        }

         $this->thaiYearNum = now()->year + 543;
        $this->thaiYear = Carbon::now()->addYears(543)->format('y');
        $this->thaiMonth = Carbon::now()->addYears(543)->format('m');

        $this->coa_number = $this->formattedNumber . '/' . $this->thaiYearNum;
        $this->coa_lot = 'QAC' . $this->thaiYear.$this->thaiMonth;
    }

    public function SelectedDate()
    {
        if (Carbon::parse($this->selectedDate)->greaterThan(Carbon::today())) {
            $this->selectedDate = Carbon::today()->toDateString(); // รีเซ็ตเป็นวันนี้
            $this->dispatch(
                'alertDate',
                position: "center",
                icon: "error",
                title: "ไม่พบข้อมูล",
                text: "ไม่สามารถเลือกวันที่มากกว่าวันปัจจุบันได้ !",
                showConfirmButton: false,
                timer: 2500
            );
        }
    }
    public function render()
    {

        $salesPlans = SalesPlan::whereDate('SOPDate', $this->selectedDate)
            ->where('Status', '!=', 'C')
            ->whereNull('Status_coa')
            ->whereIn('GoodID', ['2152'])
            ->orderBy('SOPID', 'desc')
            ->paginate(10);


        $certificateKNs = Certificate::whereDate('date_coa', $this->selectedDate)
            ->whereIn('SOPID', SalesPlan::where('GoodID', '2152')->pluck('SOPID'))
            ->orderBy('date_coa', 'desc')
            ->paginate(10);

        return view('livewire.qac.certificate-kn-live', [
            'salesPlans' => $salesPlans,
            'certificateKNs' => $certificateKNs,
        ]);
    }

    public function addCoaKN($id)
    {
        $this->mount();
        $this->showModal = true;
        $this->edit = false;
        $this->salesPlan = SalesPlan::where('SOPID', $id)->first();
        $this->good_name = $this->salesPlan->GoodName;
        $this->cust_name = $this->salesPlan->emCust->CustName;
        $this->car_number = $this->salesPlan->NumberCar;
        $this->SOPID = $id;
        $this->spec_shell = '< 10.00 %';
        $this->spec_kn_moisture = '< 8.00 %';
        $this->coa_user = $this->EmpName;
    }

    public function saveCoaKN()
    {
        try {
            $validatedData = $this->validate(
                [
                    'coa_number' => 'required',
                    'coa_lot' => 'required',
                    'coa_tank' => 'required',
                    'result_shell' => 'required',
                    'result_kn_moisture' => 'required',
                ]
            );
            $validatedData['spec_shell'] = $this->spec_shell;
            $validatedData['spec_kn_moisture'] = $this->spec_kn_moisture;
            $validatedData['SOPID'] = $this->SOPID;
            $validatedData['coa_user'] = $this->EmpID;
            $validatedData['status'] = $this->status;

            $dateSO = SalesPlan::find($this->SOPID);
            $validatedData['date_coa'] = $dateSO->SOPDate;


            Certificate::create($validatedData);

            SalesPlan::where('SOPID', $this->SOPID)->update(
                [
                    'Status_coa' => 'W',
                ]
            );

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "บันทึกข้อมูลสำเร็จ",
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
    public function confirmEdit($id)
    {
        $this->showModal = true;
        $this->edit = true;
        $this->updateId = $id;
        $this->certificate = Certificate::find($id);
        $this->SOPID = $this->certificate->SOPID;
        $this->date_coa = $this->certificate->date_coa;
        $this->coa_number = $this->certificate->coa_number;
        $this->coa_lot = $this->certificate->coa_lot;
        $this->coa_tank = $this->certificate->coa_tank;
        $this->result_shell = $this->certificate->result_shell;
        $this->result_kn_moisture = $this->certificate->result_kn_moisture;
        $this->spec_shell = $this->certificate->spec_shell;
        $this->spec_kn_moisture = $this->certificate->spec_kn_moisture;
        $this->coa_user = $this->certificate->coa_user;
        $this->good_name = $this->certificate->soPlan->GoodName;
        $this->cust_name = $this->certificate->soPlan->emCust->CustName;
        $this->car_number = $this->certificate->soPlan->NumberCar;
    }

    public function updateCoaKN()
    {
        try {
            $validatedData = $this->validate(
                [
                    'coa_number' => 'required',
                    'coa_lot' => 'required',
                    'coa_tank' => 'required',
                    'result_shell' => 'required',
                    'result_kn_moisture' => 'required',
                ]
            );
            $validatedData['date_coa'] = $this->date_coa;
            $validatedData['spec_shell'] = $this->spec_shell;
            $validatedData['spec_kn_moisture'] = $this->spec_kn_moisture;
            $validatedData['SOPID'] = $this->SOPID;
            $validatedData['coa_user'] = $this->EmpID;

            $certificate = Certificate::find($this->updateId);
            $certificate->update($validatedData);

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "แก้ไขข้อมูลสำเร็จ",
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

    public function confirmApproveCOA($id)
    {
        $this->approveId = $id;
        $certificate = Certificate::find($id);
        if ($certificate) {
            $this->dispatch(
                'confirmApproveCOA',
                approveId: $this->approveId,
                text: "COA No. : " . $certificate->coa_number . " , " . "LOT No. : " . $certificate->coa_lot . " , " . "สินค้า : " . $certificate->soPlan->GoodName ?? '',
                // text: "สินค้า : " . $certificate->soPlan->GoodName ?? '',
            );
        } else {
            session()->flash('error', 'Car Request not found.');
        }
    }

    public function approveCOA()
    {
        $certificate = Certificate::find($this->approveId);
        if ($certificate) {
            $certificate->update([
                'status' => 'A',
                'coa_mgr' => Auth::user()->name,
            ]);
            SalesPlan::where('SOPID', $certificate->SOPID)->update(
                [
                    'Status_coa' => 'A',
                ]
            );
            $message = "แจ้ง COA" .
                "\n" . "🙎‍♂️ :"  . $certificate->coa_number .
                "\n" . "📦 :"  . $certificate->soPlan->GoodName .
                "\n" . "🚍 : "  . $certificate->soPlan->NumberCar .
                "\n" . "🌐 : " . "http://isanpalm.dyndns.info:8000/";

            event(new PusherCOA([
                // 'title' => "COA Approved",
                'text' => "COA Approved",
            ]));

            $Telegram = new Telegram();
            $Telegram->sendToTelegramCOA($message);

            event(new PusherCOA([
                // 'title' => "COA Approved",
                'text' => "COA Approved",
            ]));

            session()->flash('message', 'Car Request Approved Successfully.');
        } else {
            session()->flash('error', 'Car Request not found.');
        }
    }

    public function rejectCOA()
    {
        $certificate = Certificate::find($this->approveId);

        if ($certificate) {
            $certificate->update([
                'status' => 'C',
                'coa_mgr' => Auth::user()->name,
            ]);


            session()->flash('message', 'Car Request Rejected Successfully.');
        } else {
            session()->flash('error', 'Car Request not found.');
        }
    }

    public function generatePdf($id)
    {
        $this->isLoading = true; // เริ่มโหลด
        $employeeUser = Auth::user();
        if ($employeeUser) {
            $employeeId = $employeeUser->emp_id;
        } else {
            $employeeId = null;
        }

        $certificate = Certificate::find($id);
        $signatureId = $certificate->coa_user;

        if ($signatureId == 1149) {
            $signature = '/images/signature/prasitchai.png';
        } elseif ($signatureId == 1143) {
            $signature = '/images/signature/prapaporn.png';
        } elseif ($signatureId == 1177) {
            $signature = '/images/signature/yapha.png';
        } elseif ($signatureId == 1183) {
            $signature = '/images/signature/sukanya.png';
        } elseif ($signatureId == 1434) {
            $signature = '/images/signature/than.png';
        } else {
            $signature =  '';
        }
        sleep(1);
        $this->isLoading = false;
        $COAData = [
            'Date' => Carbon::parse($certificate->date_coa)->locale('th')->translatedFormat('j F Y'),
            'customer' => $certificate->soPlan->emCust->CustName ?? '',
            'product' => $certificate->soPlan->GoodName ?? '',
            'car_number' => $certificate->soPlan->NumberCar ?? '',
            'coa_number' => $certificate->coa_number,
            'coa_lot' => $certificate->coa_lot,
            'coa_tank' => $certificate->coa_tank,
            'result_shell' => $certificate->result_shell,
            'result_kn_moisture' => $certificate->result_kn_moisture,
            'coa_user' => $signature,
            'coa_mgr' => $certificate->coa_mgr,
        ];
        $this->dispatch(
            'modifyPdfCOA',
            COAData: $COAData
        );
    }

    public function generatePdfCar($id)
    {
        $this->isLoading = true; // เริ่มโหลด
        $employeeUser = Auth::user();
        if ($employeeUser) {
            $employeeId = $employeeUser->emp_id;
        } else {
            $employeeId = null;
        }

        $certificate = Certificate::find($id);
        $signatureId = $certificate->coa_user;

        if ($signatureId == 1149) {
            $signature = '/images/signature/prasitchai.png';
        } elseif ($signatureId == 1143) {
            $signature = '/images/signature/prapaporn.png';
        } elseif ($signatureId == 1177) {
            $signature = '/images/signature/yapha.png';
        } elseif ($signatureId == 1183) {
            $signature = '/images/signature/sukanya.png';
        } elseif ($signatureId == 1434) {
            $signature = '/images/signature/than.png';
        } elseif ($signatureId == 1476) {
            $signature = '/images/signature/veerayut.png';
        } else {
            $signature =  '';
        }
        sleep(1);
        $this->isLoading = false;
        $COAData = [
            'Date' => Carbon::parse($certificate->date_coa)->locale('th')->translatedFormat('j F Y'),
            'customer' => $certificate->soPlan->emCust->CustName ?? '',
            'product' => $certificate->soPlan->GoodName ?? '',
            'car_number' => $certificate->soPlan->NumberCar ?? '',
            'coa_number' => $certificate->coa_number,
            'coa_lot' => $certificate->coa_lot,
            'coa_tank' => $certificate->coa_tank,
            'result_shell' => '/',
            'result_kn_moisture' => '/',
            'coa_user' => $signature,
            'coa_mgr' => $certificate->coa_mgr,
        ];
        $this->dispatch(
            'modifyPdfCar',
            COAData: $COAData
        );
    }
}
