<?php

namespace App\Livewire\Learning;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Learning\Video;

class VideoForm extends Component
{
    use WithFileUploads;
    use WithPagination;
    public $title;
    public $embed_id;
    public $description;
    public $thumbnail_url = 'youtube';


    public function saveVideo()
    {
        try {
            $validatedData = $this->validate(
                [
                    'title' => 'required|string|max:255',
                    'embed_id' => 'required|string|max:255',
                    'description' => 'nullable',
                    'thumbnail_url' => 'nullable',
                ]
            );

             Video::create($validatedData);

            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "บันทึกข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );

            $this->reset(['title', 'embed_id', 'description', 'thumbnail_url']);

        } catch (\Exception $e) {
            dd($e);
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
    public function render()
    {
        return view('livewire.learning.video-form');
    }
}
