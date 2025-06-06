<?php

namespace App\Livewire\Learning;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Learning\Video;

class VideoPalm extends Component
{
    use WithPagination;
    public $title;
    public $embed_id;
    public $description;
    public $videos;


    public function mount()
    {
        $this->videos = Video::orderBy('created_at', 'desc')->get();
    }
    public function render()
    {
        return view(
            'livewire.learning.video-palm',
            [
                'videos' => $this->videos,
            ]
        );
    }
}
