<?php

namespace App\Livewire\Asset;

use Livewire\Component;
use App\Models\Asset\Computer;

class ComputerViewLive extends Component
{
     public $computer;
    public $comId;
    public function mount(Computer $comId)
    {
        $this->comId = session('comId');

        if (!$this->comId) {
            abort(404, 'Machinery ID not found in session.');
        }

        $this->computer = Computer::find($this->comId);

        if (!$this->computer) {
            abort(404, 'Machinery not found.');
        }
    }
    public function render()
    {
        return view('livewire.asset.computer-view-live');
    }
}
