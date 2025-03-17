<?php

namespace App\Livewire;

use Livewire\Component;

class Charts extends Component
{
    public $chartData = [];

    public function mount()
    {
        $this->chartData = [
            'labels' => ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.'],
            'data' => [10, 40, 30, 50, 90, 100, 70]
        ];
    }
    public function render()
    {
        return view('livewire.charts');
    }
}
