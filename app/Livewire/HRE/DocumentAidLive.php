<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\WIN\WebappDept;
use App\Models\HRE\DocumentAid;

class DocumentAidLive extends Component
{
    use WithPagination;
    use WithFileUploads;
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $edit = false;
    public $showModal = false;
    public $showModal1 = false;
    public $showEdit = false;
    public $deleteId;
    public $updateId;
    public $created_at;
    public $searchDateIn;
    public $code_aid;
    public $date_in;
    public $date_doc;
    public $title_aid;
    public $list_aid;
    public $agency_aid;
    public $group_aid;
    public $amount_aid;
    public $date_out;
    public $file_aid;
    public $image_aid;
    public $user_receive;
    public $type_aid;
    public $status_aid;
    public $user_dept;
    public $dept_aid;
    public $remark;

    public bool $isLoading = false;

    public function initLoading()
    {
        $this->isLoading = true;
    }

    public function openModal()
    {
        $this->generateCodeAid();
        $this->showModal = true;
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
        $this->mount();
    }

    public function updatedUserDept($value)
    {
        $employee = Employee::where('EmpID', $value)->first();
        if ($employee && $employee->DeptID) {
            $dept = WebappDept::where('DeptID', $employee->DeptID)->first();
            if ($dept) {
                $this->dept_aid = $dept->DeptName;
            }
        }
    }

    public function resetInputFields()
    {
        $this->code_aid = '';
        $this->date_in = '';
        $this->date_doc = '';
        $this->title_aid = '';
        $this->list_aid = '';
        $this->agency_aid = '';
        $this->group_aid = '';
        $this->amount_aid = '';
        $this->date_out = '';
        $this->file_aid = '';
        $this->image_aid = '';
        $this->user_receive = '';
        $this->type_aid = '';
        $this->status_aid = '';
        $this->user_dept = '';
        $this->dept_aid = '';
        $this->remark = '';
    }

    public function mount()
    {
        $this->date_in = now()->format('Y-m-d');
        $this->date_doc = now()->format('Y-m-d');
        $this->date_out = now()->format('Y-m-d');
        $this->generateCodeAid();
    }

    public function generateCodeAid()
    {
        $year = now()->format('y') + 43; // Convert ค.ศ. เป็น พ.ศ. (เช่น 2025 => 2568 => 68)
        $month = now()->format('m');

        // ดึงรายการล่าสุดในเดือนปัจจุบัน
        $latest = DocumentAid::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->orderByDesc('id')
            ->first();

        $lastNumber = 1;

        if ($latest && preg_match('/^' . $year . $month . '(\d{3})$/', $latest->code_aid, $matches)) {
            $lastNumber = intval($matches[1]) + 1;
        }

        $this->code_aid = $year . $month . str_pad($lastNumber, 3, '0', STR_PAD_LEFT);
    }


    public function filterByDate()
    {
        if ($this->searchDateIn) {
            return DocumentAid::whereDate('date_in', $this->searchDateIn)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }
        // ถ้าไม่กรอกวันที่ ให้แสดงข้อมูลทั้งหมด
        return DocumentAid::orderBy('created_at', 'desc')->paginate(10);
    }



    public function render()
    {
        $depts = WebappDept::OrderBy('DeptName', 'asc')->get();
        $employees = Employee::OrderBy('EmpName', 'asc')->get();
        $aids = DocumentAid::orderBy('created_at', 'desc')->paginate(10);
        $aids = $this->filterByDate();
        return view('livewire.hre.document-aid-live', [
            'aids' => $aids,
            'employees' => $employees,
            'depts' => $depts
        ]);
    }

    public function saveDocAid()
    {
        $validatedData = $this->validate([
            'code_aid' => 'required',
            'date_in' => 'required',
            'date_doc' => 'required',
            'title_aid' => 'required',
            'list_aid' => 'required',
            'agency_aid' => 'required',
            'group_aid' => 'required',
            'amount_aid' => 'required',
            'date_out' => 'required',
            'file_aid' => 'nullable',
            'image_aid' => 'nullable',
            'user_receive' => 'required',
            'type_aid' => 'required',
            'status_aid' => 'required',
            'user_dept' => 'required',
            'dept_aid' => 'nullable',
            'remark' => 'nullable',
        ]);

        if ($this->image_aid) {
            if ($this->image_aid instanceof \Illuminate\Http\UploadedFile) {
                $fileName = $this->image_aid->getClientOriginalName();
                $filePath = $this->image_aid->storeAs('Image_document', $fileName, 'public');

                $validatedData['image_aid'] = $filePath;
            } else {
                $validatedData['image_aid'] = $this->image_aid;
            }
        }

        if ($this->file_aid) {
            if ($this->file_aid instanceof \Illuminate\Http\UploadedFile) {
                $fileName = $this->file_aid->getClientOriginalName();
                $filePath = $this->file_aid->storeAs('File_document', $fileName, 'public');

                $validatedData['file_aid'] = $filePath;
            } else {
                $validatedData['file_aid'] = $this->file_aid;
            }
        }

        DocumentAid::create($validatedData);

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

    public function editDocAid($id)
    {
        $this->edit = true;
        $this->showModal = true;

        $aid = DocumentAid::find($id);
        $this->code_aid = $aid->code_aid;
        $this->date_in =  \Carbon\Carbon::parse($aid->date_in)->format('Y-m-d');
        $this->date_doc = \Carbon\Carbon::parse($aid->date_doc)->format('Y-m-d');
        $this->title_aid = $aid->title_aid;
        $this->list_aid = $aid->list_aid;
        $this->agency_aid = $aid->agency_aid;
        $this->group_aid = $aid->group_aid;
        $this->amount_aid = $aid->amount_aid;
        $this->date_out = \Carbon\Carbon::parse($aid->date_out)->format('Y-m-d');
        $this->file_aid = $aid->file_aid;
        $this->image_aid = $aid->image_aid;
        $this->user_receive = $aid->user_receive;
        $this->type_aid = $aid->type_aid;
        $this->status_aid = $aid->status_aid;
        $this->user_dept = $aid->user_dept;
        $this->dept_aid = $aid->dept_aid;
        $this->remark = $aid->remark;

        $this->updateId = $id; // กำหนดค่าให้ updateId
        $this->created_at = $aid->created_at;
        $this->edit = true;  // ตั้งค่าว่าอยู่ในโหมดแก้ไข
        $this->showEdit = true; // เปิด Modal
    }

    public function updateDocAid()
    {
        $validatedData = $this->validate([
            'code_aid' => 'required',
            'date_in' => 'required',
            'date_doc' => 'required',
            'title_aid' => 'required',
            'list_aid' => 'required',
            'agency_aid' => 'required',
            'group_aid' => 'required',
            'amount_aid' => 'required',
            'date_out' => 'required',
            'file_aid' => 'nullable',
            'image_aid' => 'nullable',
            'user_receive' => 'required',
            'type_aid' => 'required',
            'status_aid' => 'required',
            'user_dept' => 'required',
            'dept_aid' => 'nullable',
            'remark' => 'nullable',
        ]);

        if ($this->image_aid) {
            if ($this->image_aid instanceof \Illuminate\Http\UploadedFile) {
                $fileName = $this->image_aid->getClientOriginalName();
                $filePath = $this->image_aid->storeAs('Image_document', $fileName, 'public');

                $validatedData['image_aid'] = $filePath;
            } else {
                $validatedData['image_aid'] = $this->image_aid;
            }
        }

        if ($this->file_aid) {
            if ($this->file_aid instanceof \Illuminate\Http\UploadedFile) {
                $fileName = $this->file_aid->getClientOriginalName();
                $filePath = $this->file_aid->storeAs('File_document', $fileName, 'public');

                $validatedData['file_aid'] = $filePath;
            } else {
                $validatedData['file_aid'] = $this->file_aid;
            }
        }

        $aid = DocumentAid::find($this->updateId);
        if ($aid) {
            $aid->update($validatedData);
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "แก้ไขข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

        $this->closeModal();
        } else {
            session()->flash('error', 'User not found.');
        }
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $aid = DocumentAid::find($id);
        $this->dispatch(
            'alertConfirmDelete',
            [
                'deleteId' => $this->deleteId,
            ]
        );
        if ($aid) {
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
        DocumentAid::findOrFail($this->deleteId)->delete();

        $this->dispatch(
            'alert',
            position: "center",
            icon: "success",
            title: "ลบข้อมูลสำเร็จ",
            showConfirmButton: false,
            timer: 1500
        );
    }
}
