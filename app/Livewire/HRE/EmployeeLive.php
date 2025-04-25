<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\HRE\Employee;
use App\Models\WIN\EmpTitle;
use App\Models\WIN\Religion;
use Livewire\WithPagination;
use App\Models\WIN\Education;
use Livewire\WithFileUploads;
use App\Models\WIN\WebappDept;
use App\Models\Location\WebCity;
use App\Models\Location\Province;
use Illuminate\Support\Facades\Storage;

class EmployeeLive extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $perPage = 10;
    public $search = '';
    public $sortField = 'EmpID';
    public $sortDirection = 'asc';

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $edit = false;
    public $showModal = false;
    public Employee $employee;
    public $deleteId;
    public $updateId;
    public $ProvinceID;
    public $EmpID;
    public $viewEmployee_id = "";
    public $IDCardNumber;
    public $EmpCode;
    public $EmpTitle;
    public $sex;
    public $EmpName;
    public $Position;
    public $DeptID;
    public $DeptName;
    public $BeginWorkDate;
    public $BirthDay;
    public $EduID;
    public $EduName;
    public $ReligionID;
    public $ReligionName;
    public $Address;
    public $SubDistID;
    public $SubDistName;
    public $DistID;
    public $DistrictID = "";
    public $DistName;
    public $ProvinceName;
    public $ZipCode;
    public $Image;
    public $Status = 1;
    public $Email;
    public $Title;
    public $age;
    public $Yearofservice;
    public $CodeDistricts;
    public $CodeSubDistricts;
    public $FilterEmp;
    public $Company;
    public $FilterCompany;
    public $FilterStatus;
    public $Tel;
    public $provinceID;
    public $districtID;
    public $Ban;
    public $Ethnicity;
    public $Nationality;
    public $BloodGroup;
    public $FamilyMembers;
    public $Latitude;
    public $Longitude;
    public $Out;
    public $FamilyName;
    public $oldImage;

    public $currentStep = 1;
    public $activeTab = 'working';
    public $CompanySelect = '';
    public $DeptSelect = 'all';

    public function prevStep()
    {
        $this->currentStep--;
    }

    public function goToStep($step)
    {
        $this->currentStep = $step;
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
    public function addEmployee()
    {
        $this->edit = false;
    }


    protected $rules = [
        'EmpID' => 'required',
        'IDCardNumber' => 'required',
        'EmpCode' => 'required',
        'EmpTitle' => 'required',
        'EmpName' => 'required',
        'Position' => 'required',
        'DeptID' => 'required',
        'BeginWorkDate' => 'required',
        'BirthDay' => 'required',
        'EduID' => 'required',
        'ReligionID' => 'required',
        'Address' => 'required',
        'SubDistID' => 'required',
        'DistID' => 'required',
        'ProvinceID' => 'required',
        'ZipCode' => 'required',
        // 'Image' => 'required',
        'Status' => 'boolean',
        'Email' => 'required',
        'Tel' => 'required',
        'Company' => 'required',
        'Ban' => 'required',
        'Ethnicity' => 'required',
        'Nationality' => 'required',
        'BloodGroup' => 'required',
    ];

    public function changeTab($tab)
    {
        $this->activeTab = $tab;
        $this->getEmployeesProperty();
        $this->resetPage();
    }

    public function mount()
    {
        $this->activeTab = 'working'; // ตั้งค่าเริ่มต้นให้แสดงแท็บ "working"
        $this->CompanySelect = session('CompanySelect', 'ISP'); // กำหนดค่าเริ่มต้นให้กับ CompanySelect
    }

    public function getEmployeesProperty()
    {
        return Employee::query()
            ->with(['empTitle', 'webDept', 'education']) // โหลดความสัมพันธ์ล่วงหน้า
            ->when($this->activeTab === 'working', function ($query) {
                return $query->where('Status', 1); // กรองเฉพาะพนักงานปฏิบัติงาน
            })
            ->when($this->activeTab === 'resigned', function ($query) {
                return $query->where('Status', 2); // กรองเฉพาะพนักงานที่ลาออก
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);
    }
    public function validateStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([

                'EmpTitle' => 'required',
                'EmpName' => 'required',
                'IDCardNumber' => 'required',
                'BirthDay' => 'required|date',
                'EduID' => 'required',
                'ReligionID' => 'required',
                'Ethnicity' => 'required',
                'Nationality' => 'required',
                'BloodGroup' => 'required',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'Company' => 'required',
                'EmpCode' => 'required',
                'BeginWorkDate' => 'required',
                'Position' => 'required',
                'DeptID' => 'required',
            ]);
        } elseif ($this->currentStep === 3) {
            $this->validate([
                'Ban' => 'required',
                'Address' => 'required',
                'ProvinceID' => 'required',
                'DistID' => 'required',
                'SubDistID' => 'required',
                'ZipCode' => 'required',
            ]);
        }
    }
    public function nextStep()
    {
        $this->validateStep();
        $this->currentStep++;
    }

    public function updated()
    {
        $ProvinceID = $this->ProvinceID;
        if ($ProvinceID) {
            $Districts = WebCity::where('ProvinceID', $this->ProvinceID)
                ->select('DistrictID', 'DistrictName')
                ->groupBy('DistrictID', 'DistrictName')
                ->get();
        }
        $DistrictID = $this->DistID;
        if ($DistrictID) {
            $SubDistricts = WebCity::where('DistrictID', $this->DistID)
                ->select('SubDistrictID', 'SubDistrictName')
                ->groupBy('SubDistrictID', 'SubDistrictName')
                ->get();
        }
        $Status = $this->Status;
    }

    public function getProvinces()
    {
        $Province = Province::where('ProvinceID', $this->ProvinceID)->first();
        $ProvinceID = $Province->ProvinceID;
    }

    public function getDistricts()
    {
        //
    }

    public function changeCompany()
    {
        $this->resetPage();
    }
    public function render()
    {
        Carbon::setLocale('th');
        // try {
        $ProvinceID = $this->ProvinceID;

        $query = Employee::query()
            ->with(['empTitle', 'webDept', 'education'])
            ->when($this->CompanySelect, function ($query) {
                return $query->where('Company', $this->CompanySelect);
            })
            ->when($this->DeptSelect && $this->DeptSelect !== 'all', function ($query) {
                return $query->where('DeptID', $this->DeptSelect);
            })
            ->when($this->activeTab === 'working', function ($query) {
                return $query->where('Status', 1);
            })
            ->when($this->activeTab === 'resigned', function ($query) {
                return $query->where('Status', 0);
            })
            ->when($this->search, function ($query) {
                return $query->where(function ($q) {
                    $q->where('EmpName', 'like', '%' . $this->search . '%')
                        ->orWhere('EmpCode', 'like', '%' . $this->search . '%')
                        ->orWhere('Position', 'like', '%' . $this->search . '%')
                        ->orWhere('IDCardNumber', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection);

        if ($this->FilterEmp == "") {
            $query->whereIn("EmpTitle", ["1000", "1001", "1002"]);
        } else if ($this->FilterEmp != "1000") {
            $query->whereIn("EmpTitle", ["1001", "1002"]);
        } else {
            $query->where("EmpTitle", "1000");
        }

        if ($this->FilterStatus == "5") {
            $query->where(function ($q) {
                $q->whereNull('Status')
                    ->orWhere('Status', "");
            });
        }

        // $employees = $query->orderBy('EmpID', 'ASC')->paginate(10);


        $employees = $query->paginate($this->perPage);
        $workingCount = Employee::where('Status', 1)->where('Company', $this->CompanySelect)->count();
        $resignedCount = Employee::where('Status', 0)->where('Company', $this->CompanySelect)->count();
        $totalCount = Employee::count();

        $depts = WebappDept::orderBy('DeptID', 'ASC')->get();
        $EmpTitles = EmpTitle::orderBy('EmpTitleID', 'ASC')->get();
        $Educations = Education::orderBy('EduID', 'ASC')->get();
        $Religions = Religion::orderBy('ReligionID', 'ASC')->get();

        $Cities = WebCity::where('ProvinceID', $ProvinceID)
            ->distinct('DistrictName')
            ->get();
        $Provinces = Province::orderBy('ProvinceID', 'ASC')->get();

        $Districts = WebCity::where('ProvinceID', $this->ProvinceID)
            ->select('DistrictID', 'DistrictName')
            ->groupBy('DistrictID', 'DistrictName')
            ->get();
        $subDists = WebCity::where('ProvinceID', $this->ProvinceID)
            ->where('DistrictID', $this->DistID)
            ->distinct('DistrictName')
            ->get();

        // นับจำนวนพนักงานแยกตามเพศ
        $MaleCount = $query->where("EmpTitle", "1000")->count();
        $OutEmps = $query->where(function ($q) {
            $q->whereNull('Status')
                ->orWhere('Status', "");
        })->count();

        $TotalEmps = $employees->total();
        $FemaleCount = $TotalEmps - $MaleCount;



        return view('livewire.hre.employee-live', [
            'employees' => $employees,
            'depts' => $depts,
            'EmpTitles' => $EmpTitles,
            'Educations' => $Educations,
            'Religions' => $Religions,
            'Cities' => $Cities,
            'Provinces' => $Provinces,
            'Districts' => $Districts,
            'SubDistricts' => $subDists,
            'MaleCount' => ($MaleCount == 0 ? "-" : number_format($MaleCount, 0)),
            'FemaleCount' => ($FemaleCount == 0 ? "-" : number_format($FemaleCount, 0)),
            'TotalEmps' => ($TotalEmps == 0 ? "-" : number_format($TotalEmps, 0)),
            'workingCount' => $workingCount,
            'resignedCount' => $resignedCount,
            'totalCount' => $totalCount,

        ]);
    }
    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
    }

    public function updateStatus()
    {
        //
    }
    public function resetInputFields()
    {
        $this->EmpID = '';
        $this->IDCardNumber = '';
        $this->EmpCode = '';
        $this->EmpTitle = '';
        $this->sex = '';
        $this->EmpName = '';
        $this->Position = null;
        $this->DeptID = '';
        $this->DeptName = '';
        $this->BeginWorkDate = '';
        $this->BirthDay = '';
        $this->EduID = '';
        $this->ReligionID = '';
        $this->Address = '';
        $this->ProvinceID = '';
        $this->DistID = '';
        $this->SubDistID = '';
        $this->ZipCode = '';
        $this->Email = '';
        $this->Tel = '';
        $this->Ban = '';
        $this->Nationality = '';
        $this->Ethnicity = '';
        $this->BloodGroup = '';
        $this->FamilyMembers = '';
        $this->Latitude = '';
        $this->Longitude = '';
        $this->Out = '';
        $this->FamilyName = '';
        $this->oldImage = '';
        $this->Image = '';

    }
    public function saveEmployee()
    {
        // try {
        $validatedData = $this->validate(
            [
                'EmpCode' => 'required',
                'EmpTitle' => 'required',
                'EmpName' => 'required',
                'IDCardNumber' => 'required|digits:13',
                'BirthDay' => 'required',
                'EduID' => 'required',
                'ReligionID' => 'required',
                'Company' => 'required',
                'Position' => 'required',
                'DeptID' => 'required',
                'BeginWorkDate' => 'required',
                'Address' => 'required',
                'ProvinceID' => 'required',
                'DistID' => 'required',
                'SubDistID' => 'required',
                'ZipCode' => 'required',
                'Ban' => 'required',
                'Nationality' => 'required',
                'Ethnicity' => 'required',
                'BloodGroup' => 'nullable',
                'FamilyMembers' => 'nullable',
                'Latitude' => 'nullable',
                'Longitude' => 'nullable',
                'Out' => 'nullable',
                'FamilyName' => 'nullable',
                'Email' => 'nullable',
                'Tel' => 'nullable',
                'Image' => 'image|max:2048',
                'Status' => 'boolean',
            ]
        );

        // $lastEmpID = Employee::max('EmpID');
        // $validatedData['EmpID'] = $lastEmpID ? $lastEmpID + 1 : 1001; // ถ้ายังไม่มีข้อมูลเริ่มที่ 1001
        if ($this->Image) {
            if ($this->Image instanceof \Illuminate\Http\UploadedFile) {
                // ดึงชื่อไฟล์และส่วนขยาย
                $fileName = pathinfo($this->Image->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $this->Image->getClientOriginalExtension();

                // ป้องกันชื่อซ้ำ
                $fileName =  $this->Image->getClientOriginalName();

                // บันทึกไฟล์ไปยัง storage/app/public/Image_car
                $filePath = $this->Image->storeAs('Image_user', $fileName, 'public');

                // เก็บ path เพื่อบันทึกลงฐานข้อมูล
                $validatedData['Image'] = $filePath;
            } else {
                // กรณีไม่ได้อัปโหลดไฟล์ใหม่ ใช้ path เดิม
                $validatedData['Image'] = $this->Image;
            }
        }

        Employee::create($validatedData);

        $this->dispatch(
            'alert',
            position: "center",
            icon: "success",
            title: "บันทึกข้อมูลสำเร็จ",
            showConfirmButton: false,
            timer: 1500
        );

        $this->closeModal();
        // } catch (\Throwable $th) {
        //     $this->dispatch(
        //         'alert',
        //         position: "center",
        //         icon: "error",
        //         title: "เกิดข้อผิดพลาด",
        //         showConfirmButton: false,
        //         timer: 1600
        //     );
        // }
    }


    public function confirmEdit($id)
    {
        $this->updateId = $id;
        $this->showModal = true;
        $this->edit = true;
        $this->resetInputFields();
        $this->updated();
        $employee = Employee::where('EmpID', $id)->first();
        $this->EmpCode = $employee->EmpCode;
        $this->EmpTitle = $employee->EmpTitle;
        $this->EmpName = $employee->EmpName;
        $this->IDCardNumber = $employee->IDCardNumber;
        if ($employee) {
            $this->BirthDay = date_format(date_create($employee->BirthDay), "Y-m-d");
        }
        $this->EduID = $employee->EduID;
        $this->ReligionID = $employee->ReligionID;
        $this->Position = $employee->Position;
        $this->DeptID = $employee->DeptID;
        if ($employee) {
            $this->BeginWorkDate = date_format(date_create($employee->BeginWorkDate), "Y-m-d");
        }
        $this->Address = $employee->Address;

        if ($employee) {
            $this->ProvinceID = $employee->ProvinceID;

            if ($employee->DistID) {
                $this->DistID = $employee->DistID;
            }

            if ($employee->SubDistID) {
                $this->SubDistID = $employee->SubDistID;
            }
        }

        $this->ZipCode = $employee->ZipCode;
        $this->Status = $employee->Status;
        $this->Email = $employee->Email;
        $this->Tel = $employee->Tel;
        $this->Company = $employee->Company;
        $this->Ban = $employee->Ban;
        $this->Nationality = $employee->Nationality;
        $this->Ethnicity = $employee->Ethnicity;
        $this->BloodGroup = $employee->BloodGroup;
        $this->FamilyMembers = $employee->FamilyMembers;
        $this->Latitude = $employee->Latitude;
        $this->Longitude = $employee->Longitude;
        $this->Out = $employee->Out;
        $this->FamilyName = $employee->FamilyName;
        $this->oldImage = $employee->Image;
    }
    public function updateEmployee()
    {
        $validatedData = $this->validate(
            [
                'EmpCode' => 'required',
                'EmpTitle' => 'required',
                'EmpName' => 'required',
                'IDCardNumber' => 'required|digits:13',
                'BirthDay' => 'required',
                'EduID' => 'required',
                'ReligionID' => 'required',
                'Company' => 'required',
                'Position' => 'required',
                'DeptID' => 'required',
                'BeginWorkDate' => 'required',
                'Address' => 'required',
                'ProvinceID' => 'required',
                'DistID' => 'required',
                'SubDistID' => 'required',
                'ZipCode' => 'required',
                'Ban' => 'required',
                'Nationality' => 'required',
                'Ethnicity' => 'required',
                'BloodGroup' => 'nullable',
                'FamilyMembers' => 'nullable',
                'Latitude' => 'nullable',
                'Longitude' => 'nullable',
                'Out' => 'nullable',
                'FamilyName' => 'nullable',
                'Email' => 'nullable',
                'Tel' => 'nullable',
                // 'Image' => 'image|max:4096',
                'Status' => 'boolean',
            ]
        );
        $employee = Employee::findOrFail($this->updateId);
        $validatedData['EmpID'] = $employee->EmpID;

        // $validatedData['Image'] = $this->Image;
        if ($this->Image instanceof \Illuminate\Http\UploadedFile) {
            // หาชื่อไฟล์เดิม
            $oldImagePath = $this->oldImage;

            // ตรวจสอบและลบไฟล์เดิม ถ้าไฟล์มีอยู่จริง
            if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }

            // สร้างชื่อไฟล์ใหม่ให้ไม่ซ้ำ
            $fileName =  $this->Image->getClientOriginalName();

            // บันทึกไฟล์ใหม่ (จะเก็บที่ storage/app/public/file_upload/)
            $filePath = $this->Image->storeAs('Image_user', $fileName, 'public');

            // บันทึก path ใหม่
            $validatedData['Image'] = $filePath;
        } else {
            // ใช้ไฟล์เดิม
            $validatedData['Image'] = $this->oldImage;
        }

        $employee->update($validatedData);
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

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $employee = Employee::find($id);
        $this->dispatch(
            'alertConfirmDelete',
            [
                'deleteId' => $this->deleteId,
            ]
        );
        if ($employee) {
            $this->dispatch(
                'alertConfirmDelete',
                [
                    'deleteId' => $this->deleteId,
                ]
            );
        } else {
            // จัดการกรณีที่ไม่พบผู้ใช้
            session()->flash('error', 'User not found.');
        }
    }

    public function deleteItem()
    {
        $employee = Employee::find($this->deleteId);
        if ($employee) {
            if ($employee->Image && Storage::disk('public')->exists($employee->Image)) {
                Storage::disk('public')->delete($employee->Image);
            }
            $employee->delete();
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
}
