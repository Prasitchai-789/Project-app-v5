<?php

namespace App\Livewire\QMR;

use DateTime;
use App\Models\QMR\DAR;
use Livewire\Component;
use App\Models\QMR\DocType;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\WIN\WebappDept;
use Illuminate\Http\UploadedFile;
use function Laravel\Prompts\error;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Notify\Telegram;
use Illuminate\Pagination\LengthAwarePaginator;

class DocumentActionRequestLive extends Component
{
    use WithPagination;
    use WithFileUploads;
    protected $paginationTheme = 'tailwind';
    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'cancelConfirmed' => 'cancelItem',
    ];
    public DAR $dar;
    public $showModal = false;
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
            return view('livewire.qmr.document-action-request-live', [
                'DARs' => $DARs,
                'DocTypes' => $DocTypes,
                'depts' => $depts,
                'DocType' => $DocType,
            ]);
        } catch (\Exception $e) {
            Log::error('Error rendering DAR live page: ' . $e->getMessage());

            return view('livewire.qmr.document-action-request-live', [
                'DARs' => new LengthAwarePaginator([], 0, 15),
                'DocTypes' => collect(),
                'depts' => collect(),
                'DocType' => null,
            ]);
        }
    }


    // public function saveDAR()
    // {
    //     try {
    //         $validatedData = $this->validate([
    //             'ISO' => 'required',
    //             'DocType' => 'required',
    //             'DocName' => 'required',
    //             'DocCode' => 'required',
    //             'Revise' => 'required',
    //             'DateOfEnactment' => 'required',
    //             'Department' => 'required',
    //             'DARItem' => 'required',
    //             'Details' => 'required',
    //             'File' => 'required|file|max:20480',
    //         ]);
    //         $this->uploadProgress = 0;




    //         if ($this->File) {
    //             $filePath = $this->File->storeAs('file_upload', $this->File->getClientOriginalName(), 'public');
    //             $validatedData['File'] = $filePath;
    //         }
    //         $DARNumberLast = DAR::orderBy('DARNumber', 'DESC')->first();
    //         $DARNumberLast->DARNumber++;
    //         $validatedData['Status'] = 1;
    //         if ($DARNumberLast->DARNumber <= 999) {
    //             $validatedData['DARNumber'] = sprintf('%04d', $DARNumberLast->DARNumber++);
    //         } else {
    //             $validatedData['DARNumber'] = $DARNumberLast->DARNumber++;
    //         }
    //         $this->uploadProgress = 100;
    //         DAR::create($validatedData);

    //         $DARs = DAR::orderBy('id', 'DESC')->get();
    //         $DocTypes = DocType::orderBy('DocTypeID', 'ASC')->get();

    //         if ($DARs->isNotEmpty()) {
    //             if ($DocTypes->isNotEmpty()) {
    //                 $DocTypeid = $this->DocType;
    //                 $DocType = DocType::where('DocTypeID', $DocTypeid)->first();
    //             }
    //             if ($DocType) {
    //             } else {
    //                 // ไม่พบข้อมูล Emp
    //             }
    //         } else {
    //             //
    //         }

    //         $this->dispatch(
    //             'alert',
    //             position: "center",
    //             icon: "success",
    //             title: "บันทึกข้อมูลสำเร็จ",
    //             showConfirmButton: false,
    //             timer: 1500
    //         );
    //         $this->closeModal();
    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         dd($e->validator->errors());
    //         $this->dispatch(
    //             'alert',
    //             position: "center",
    //             icon: "error",
    //             title: "เกิดข้อผิดพลาด",
    //             showConfirmButton: false,
    //             timer: 1500
    //         );

    //         $this->closeModal();
    //     }
    // }

    public function saveDAR()
    {
        try {
            $validatedData = $this->validate([
                'ISO' => 'required',
                'DocType' => 'required',
                'DocName' => 'required',
                'DocCode' => 'required',
                'Revise' => 'required',
                'DateOfEnactment' => 'required|date',
                'Department' => 'required',
                'DARItem' => 'required',
                'Details' => 'required',
                'File' => 'required|file|max:20480', // 20MB Max
            ]);

            // อัพโหลดไฟล์
            if ($this->File) {
                $filePath = $this->File->storeAs('file_upload', $this->File->getClientOriginalName(), 'public');
                $validatedData['File'] = $filePath;
            }

            // สร้าง DARNumber
            $DARNumberLast = DAR::orderBy('DARNumber', 'DESC')->first();
            $DARNumber = $DARNumberLast ? $DARNumberLast->DARNumber + 1 : 1;
            $validatedData['DARNumber'] = sprintf('%04d', $DARNumber);
            $validatedData['Status'] = 1;
            // บันทึกข้อมูล
            // DAR::create($validatedData);

            // ดึงข้อมูล DAR และ DocType
            $DARs = DAR::orderBy('id', 'DESC')->get();
            $DocTypes = DocType::orderBy('DocTypeID', 'ASC')->get();

            // ตรวจสอบ DocType
            if ($DocTypes->isNotEmpty()) {
                $DocType = DocType::where('DocTypeID', $this->DocType)->first();
                if (!$DocType) {
                    throw new \Exception("DocType not found.");
                }
            } else {
                throw new \Exception("No DocTypes available.");
            }

            $this->TypeNameTH = $DocType->TypeNameTH;
            $header = "แจ้งขอขึ้นทะเบียนเอกสาร";
            $date = new DateTime($this->created_at);
            $created_at = $date->format('d/m/Y');
            $ISO = $this->ISO;
            $DocType = $this->TypeNameTH;
            $DocName = $this->DocName;
            $DocCode = $this->DocCode;
            $Copy = $this->Copy;
            $Revise = $this->Revise;
            $newDateOfEnactment = new DateTime($this->DateOfEnactment);
            $DateOfEnactment = $newDateOfEnactment->format('d/m/Y');
            $Department = $this->Department;
            $Path = (asset('storage/' . $filePath));

            $message = $header .
                "\n" . "⏰ วันที่แจ้ง : " . $created_at .
                "\n" . "🗃️ มาตรฐาน : " . $ISO .
                "\n" . "🗂️ ประเภทเอกสาร : "  . $DocType .
                "\n" . "📝 รหัสเอกสาร : " . $DocCode .
                "\n" . "📋 ชื่อเอกสาร : "  . $DocName .
                "\n" . "📑 แก้ไขครั้งที่ : " . $Revise .
                "\n" . "⏰ วันที่บังคับใช้ : " . $DateOfEnactment .
                "\n" . "🔵 ฝ่าย : "  . $Department;
                "\n" . "📂 เอกสาร : "  . $Path;

            $Telegram = new Telegram();
            $Telegram->sendToTelegramDARRequest($message);

            // แจ้งเตือนสำเร็จ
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
                title: "เกิดข้อผิดพลาดในการตรวจสอบข้อมูล",
                text: implode(", ", $e->validator->errors()->all()), // แสดงข้อผิดพลาดทั้งหมด
                showConfirmButton: false,
                timer: 1500
            );
        } catch (\Exception $e) {
            dd($e);
            $this->dispatch(
                'alert',
                position: "center",
                icon: "error",
                title: "เกิดข้อผิดพลาด",
                text: $e->getMessage(), // แสดงข้อความผิดพลาด
                showConfirmButton: false,
                timer: 1500
            );
        }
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

    public function confirmEdit($id)
    {
        $this->showModal = true;
        $this->edit = true;
        $this->updateId = $id;
        $DAR = DAR::find($id);
        $this->ISO = $DAR->ISO;
        $this->DocType = $DAR->DocType;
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
                'ISO' => 'required',
                'DocType' => 'required',
                'DocName' => 'required',
                'DocCode' => 'required',
                'Revise' => 'required',
                'DateOfEnactment' => 'required|date',
                'DARItem' => 'required',
                'Department' => 'required',
                'Details' => 'required',
            ]);

            $validatedData['DARNumber'] = $this->DARNumber;
            $validatedData['Status'] = 1;
            // $validatedData['Status'] = $this->Status;
            $validatedData['File'] = $this->File;
            if ($this->File instanceof \Illuminate\Http\UploadedFile) {
                // หาชื่อไฟล์เดิม
                $oldFilePath = $this->oldFile;

                // ตรวจสอบและลบไฟล์เดิม ถ้าไฟล์มีอยู่จริง
                if ($oldFilePath && Storage::disk('public')->exists($oldFilePath)) {
                    Storage::disk('public')->delete($oldFilePath);
                }

                // สร้างชื่อไฟล์ใหม่ให้ไม่ซ้ำ
                $fileName = time() . '_' . $this->File->getClientOriginalName();

                // บันทึกไฟล์ใหม่ (จะเก็บที่ storage/app/public/file_upload/)
                $filePath = $this->File->storeAs('file_upload', $fileName, 'public');

                // บันทึก path ใหม่
                $validatedData['File'] = $filePath;
            } else {
                // ใช้ไฟล์เดิม
                $validatedData['File'] = $this->oldFile;
            }


            // อัปเดตข้อมูล
            $DAR = DAR::where('id', $this->updateId)->first();
            if ($DAR) {
                $DAR->update($validatedData);
            } else {
                throw new \Exception("ไม่พบข้อมูล DAR ที่ต้องการอัปเดต");
            }

            // แจ้งเตือนสำเร็จ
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
}
