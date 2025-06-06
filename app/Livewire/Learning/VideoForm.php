<?php

namespace App\Livewire\Learning;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class VideoForm extends Component
{
    use WithFileUploads;
    use WithPagination;
    public $file_path;
    public $existingVideo;


    public function saveVideo()
    {
        //
    }
    public function render()
    {
        return view('livewire.learning.video-form');
    }
}
