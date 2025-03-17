<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\HRE\TimeLog;
use Livewire\WithFileUploads;

class TimeLogLive extends Component
{
    use WithFileUploads;

    protected $listeners = ['locationCaptured'];
    public $location;
    public $faceImage;
    public $employee_id;
    public function render()
    {
        return view('livewire.hre.time-log-live');
    }
    public function locationCaptured($latitude, $longitude)
    {
        dd($latitude, $longitude);
        // ทำการบันทึกพิกัดที่ได้รับจาก JavaScript
        $this->location = "Latitude: $latitude, Longitude: $longitude";
    }
    public function checkIn()
    {
        $this->validate([
            'location' => 'required|string',
            'faceImage' => 'image|max:1024', // Limit size to 1MB
        ]);

        // Save the image
        $imagePath = $this->faceImage->store('faces', 'public');

        // Log time and location
        TimeLog::create([
            'employee_id' => $this->employee_id,
            'check_in' => now(),
            'location' => $this->location,
            'face_image' => $imagePath,
        ]);

        session()->flash('message', 'Clock-in successful!');
    }

    public function checkOut()
    {
        $timeLog = TimeLog::where('employee_id', $this->employee_id)
                          ->whereNull('check_out')
                          ->latest()
                          ->first();

        if ($timeLog) {
            $timeLog->check_out = now();
            $timeLog->save();

            session()->flash('message', 'Clock-out successful!');
        } else {
            session()->flash('error', 'No active clock-in found!');
        }
    }
}
