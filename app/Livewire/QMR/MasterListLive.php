<?php

namespace App\Livewire\QMR;

use DateTime;
use App\Models\QMR\DAR;
use Livewire\Component;
use App\Models\QMR\DocType;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\WIN\WebappDept;
use Illuminate\Support\Facades\Log;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Notify\Telegram;
use Illuminate\Pagination\LengthAwarePaginator;

class MasterListLive extends Component
{
    use WithPagination;
    use WithFileUploads;
    protected $paginationTheme = 'tailwind';
    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'cancelConfirmed' => 'cancelItem',
    ];
    public DAR $dar;
    public DocType $docType;

    public $showModal = false;
    public $showModalAddType = false;
    public $deleteId;
    public $cancelId;
    public $updateId;
    public $DAR_id;
    public    $delete_id;
    public    $edit = false;
    public    $created_at;
    public    $DARNumber;
    public    $ISO;
    public    $DocType;
    public    $DocName;
    public    $DocCode;
    public    $Copy;
    public    $Revise;
    public    $DateOfEnactment;
    public    $Department;
    public    $DARItem;
    public    $Details;
    public    $File;
    public    $TypeNameCode;
    public    $TypeNameTH;
    public    $oldFile;
    public    $Status = "1";
    public    $Remark;
    public $search = '';
    public $uploadProgress = 0;

    public bool $isLoading = false;

    public function openModal()
    {
        $this->edit = false;
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
        $this->showModalAddType = false;
    }

    public function openModalAddType()
    {
        $this->showModalAddType = true;
    }
    public function resetInputFields()
    {
        $this->ISO = '';
        $this->DocType = '';
        $this->DocName = '';
        $this->Status = '';
        $this->DocCode = '';
        $this->Copy = '';
        $this->Revise = '';
        $this->DateOfEnactment = '';
        $this->Department = '';
        $this->DARItem = '';
        $this->Details = '';
        $this->File = '';
        $this->TypeNameCode = '';
        $this->TypeNameTH = '';
        $this->oldFile = '';
        $this->Remark = '';
    }

    public function render()
    {
        try {
            $DARs = DAR::where('DocName', 'like', '%' . $this->search . '%')->orderBy('id', 'DESC')->paginate(10);
            $DocTypes = DocType::orderBy('DocTypeID', 'ASC')->get();
            $depts = WebappDept::orderBy('DeptID', 'ASC')->get();

            $DocType = null;
            if ($DocTypes->isNotEmpty()) {
                $DocTypeid = $DocTypes[0]->DocTypeID;
                $DocType = DocType::where('DocTypeID', $DocTypeid)->first();
            }

            $CountStatus1 = DAR::where('Status', 1)
                ->whereNull('deleted_at')
                ->count();
            $CountStatus2 = DAR::where('Status', 2)
                ->whereNull('deleted_at')
                ->count();
            $CountStatus3 = DAR::where('Status', 3)
                ->whereNull('deleted_at')
                ->count();
            $CountTotal = DAR::whereNull('deleted_at')
                ->count();

            return view('livewire.qmr.master-list-live', [
                'DARs' => $DARs,
                'DocTypes' => $DocTypes,
                'depts' => $depts,
                'DocType' => $DocType,
                'CountStatus1' => $CountStatus1,
                'CountStatus2' => $CountStatus2,
                'CountStatus3' => $CountStatus3,
                'CountTotal' => $CountTotal,
            ]);
        } catch (\Exception $e) {
            Log::error('Error rendering DAR live page: ' . $e->getMessage());

            return view('livewire.qmr.master-list-live', [
                'DARs' => new LengthAwarePaginator([], 0, 15),
                'DocTypes' => collect(),
                'depts' => collect(),
                'DocType' => null,
            ]);
        }
    }
    public function setStatus2()
    {
        $this->Status = 2;
    }

    public function setStatus3()
    {
        $this->Status = 3;
    }

    public function confirmEdit($id)
    {
        $this->showModal = true;
        $this->edit = true;
        $this->updateId = $id;
        $DAR = DAR::find($id);
        $this->created_at = $DAR->created_at;
        $this->ISO = $DAR->ISO;
        $this->DocType = $DAR->docType->TypeNameTH;
        $this->DocName = $DAR->DocName;
        $this->Status = $DAR->Status;
        $this->DocCode = $DAR->DocCode;
        $this->Copy = $DAR->Copy;
        $this->Revise = $DAR->Revise;
        $this->DateOfEnactment = $DAR->DateOfEnactment;
        $this->Department = $DAR->Department;
        $this->DARItem = $DAR->DARItem;
        $this->Details = $DAR->Details;
        $this->File = $DAR->File;
        $this->oldFile = $DAR->File;
        $this->Remark = $DAR->Remark;
        if ($DAR) {
            $this->DateOfEnactment = date_format(date_create($DAR->DateOfEnactment), "Y-m-d");
            $this->DARNumber = $DAR->DARNumber;
        } else {
            return redirect()->back()->with('error', 'DAR data not found');
        }
    }

    public function updateDAR()
    {
        try {
            // ตรวจสอบข้อมูล
            $validatedData = $this->validate([

                'DARNumber' => 'required',
                'Copy' => 'required',
            ]);

            $validatedData['Status'] = $this->Status;

            // อัปเดตข้อมูล
            $DAR = DAR::where('id', $this->updateId)->first();
            if ($DAR) {
                $DAR->update($validatedData);
            } else {
                throw new \Exception("ไม่พบข้อมูล DAR ที่ต้องการอัปเดต");
            }

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "อัพเดทข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

            
            if ($this->Status == 3) {
                $header = "❌ แจ้งแก้ไข DAR ❌";
            } else {
                $header = "✅ แจ้งอนุมัติ DAR ✅";
            }

            $date = new DateTime($this->created_at);
            $created_at = $date->format('d/m/Y');
            $ISO = $this->ISO;
            $DocType = $this->DocType;
            $DocName = $this->DocName;
            $DocCode = $this->DocCode;
            $Copy = $this->Copy;
            $Revise = $this->Revise;
            $newDateOfEnactment = new DateTime($this->DateOfEnactment);
            $DateOfEnactment = $newDateOfEnactment->format('d/m/Y');
            $Department = $this->Department;

            $message = $header .
                "\n" . "📝 รหัสเอกสาร : "  . $DocCode .
                "\n" . "📋 ชื่อเอกสาร : "  . $DocName .
                "\n" . "🔵 ฝ่าย : "  . $Department .
                "\n" . "⏰ วันที่แจ้ง : " . $created_at .
                "\n" . "🗃️ มาตรฐาน : " . $ISO .
                "\n" . "🗂️ ประเภทเอกสาร : "  . $DocType .
                "\n" . "📑 แก้ไขครั้งที่ : " . $Revise .
                "\n" . "⏰ วันที่บังคับใช้ : " . $DateOfEnactment;

            $Telegram = new Telegram();
            $Telegram->sendToTelegramDAR($message);
            

            $this->closeModal();

        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาดในการตรวจสอบข้อมูล",
                text: implode(", ", $e->validator->errors()->all()),
                showConfirmButton: false,
                timer: 1500
            );
        } catch (\Exception $e) {
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                text: $e->getMessage(),
                showConfirmButton: false,
                timer: 1500
            );
        }
    }

    public function saveType()
    {
        $validatedData = $this->validate([
            'TypeNameCode' => 'required',
            'TypeNameTH' => 'required',
        ]);

        DocType::create($validatedData);

        $this->dispatch(
            'alert',
            position: "center",
            icon: "success",
            title: "อัพเดทข้อมูลสำเร็จ",
            showConfirmButton: false,
            timer: 1500
        );

        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $DAR = DAR::find($id);

        if ($DAR) {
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
        $DAR = DAR::find($this->deleteId);
        if ($DAR) {
            // ตรวจสอบและลบไฟล์เดิม ถ้ามีไฟล์อยู่จริง
            if ($DAR->File && Storage::disk('public')->exists($DAR->File)) {
                Storage::disk('public')->delete($DAR->File);
            }
            $DAR->delete();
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

    public function exportExcel()
    {
        $this->isLoading = true;
        $DARs = DAR::all();

        return response()->streamDownload(function () use ($DARs) {
            (new FastExcel($DARs))->export('php://output', function ($DAR) {
                return [
                    'เลขที่ใบ DAR' => $DAR->DARNumber,
                    'วันที่' => $DAR->created_at->format('Y-m-d'),
                    'มาตรฐาน' => $DAR->ISO,
                    'ประเภทเอกสาร' => $DAR->doctype ? $DAR->doctype->TypeNameTH : 'N/A',
                    'รหัสเอกสาร' => $DAR->DocCode,
                    'ชื่อเอกสาร' => $DAR->DocName,
                    'ฉบับที่' => $DAR->Copy,
                    'แก้ไขครั้งที่' => $DAR->Revise,
                    'วันที่บังคับใช้' => \Carbon\Carbon::parse($DAR->DateOfEnactment)->format('d-m-Y'),
                    'รายการ' => $DAR->DARItem,
                    'ฝ่าย' => $DAR->Department,
                    'หมายเหตุ' => $DAR->Remark,
                ];
            });
            $this->isLoading = false;
        }, sprintf('dar-%s-%s.xlsx', date('Y-m-d'), uniqid()));
    }
}
