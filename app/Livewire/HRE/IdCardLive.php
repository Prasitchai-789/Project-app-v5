<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\HRE\IdCard;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class IdCardLive extends Component
{
    use WithFileUploads;
    use WithPagination;
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $edit = false;
    public $showModal = false;
    public IdCard $idCard;
    public $deleteId;
    public $updateId;

    public $citizen_id, $prefix, $first_name, $last_name, $dob, $gender;
    public $house_no, $village, $alley, $street, $subdistrict, $district, $province;
    public $issue_date, $expiry_date, $religion, $age, $phone, $photo, $latitude, $longitude;
    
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
        $this->citizen_id = '';
        $this->prefix = '';
        $this->first_name = '';
        $this->last_name = '';
        $this->dob = '';
        $this->gender = '';
        $this->house_no = '';
        $this->village = '';
        $this->alley = '';
        $this->street = '';
        $this->subdistrict = '';
        $this->district = '';
        $this->province = '';
        $this->issue_date = ''; 
        $this->expiry_date = '';
        $this->religion = '';
        $this->age = '';
        $this->phone = '';
        $this->photo = '';
        $this->latitude = '';
        $this->longitude = '';
    }
    public function render()
    {
        return view('livewire.hre.id-card-live');
    }

    public function save()
    {
        dd('save');
        $this->validate([
            'citizen_id' => 'required|unique:id_cards',
            'first_name' => 'required',
            'last_name' => 'required',
            'dob' => 'required',
            'phone' => 'nullable',
            'photo' => 'nullable|image|max:1024',
        ]);

        // $photoPath = $this->photo ? $this->photo->store('photos', 'public') : null;

        IdCard::create([
            'citizen_id' => $this->citizen_id,
            'prefix' => $this->prefix,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'dob' => $this->dob,
            'gender' => $this->gender,
            'house_no' => $this->house_no,
            'village' => $this->village,
            'alley' => $this->alley,
            'street' => $this->street,
            'subdistrict' => $this->subdistrict,
            'district' => $this->district,
            'province' => $this->province,
            'issue_date' => $this->issue_date,
            'expiry_date' => $this->expiry_date,
            'religion' => $this->religion,
            'age' => $this->age,
            'phone' => $this->phone,
            // 'photo' => $photoPath,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ]);

        session()->flash('message', 'บันทึกข้อมูลเรียบร้อย');
    }

}
