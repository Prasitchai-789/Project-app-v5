<?php

namespace App\Livewire\Learning;

use Livewire\Component;
use App\Models\Learning\Video;

class VideoList extends Component
{
     public $search = '';
    public $perPage = 12;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function loadMore()
    {
        // $this->perPage += 12;
    }

    public function render()
    {
        $videos = Video::query()
            ->when($this->search, function($query) {
                $query->where('title', 'like', '%'.$this->search.'%')
                      ->orWhere('description', 'like', '%'.$this->search.'%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);
        return view('livewire.learning.video-list', [
            'videos' => $videos
        ]);
    }
}
