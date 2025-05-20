<?php

namespace App\Livewire\Technician;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Technician\SparePart;

class SparePartLive extends Component
{
    public $sparePart;
    public $sparePartId;

    public function mount()
    {
        $this->sparePartId = session('sparePartId');

        if (!$this->sparePartId) {
            abort(404, 'Machinery ID not found in session.');
        }

        $this->sparePart = SparePart::find($this->sparePartId);

        if (!$this->sparePart) {
            abort(404, 'Machinery not found.');
        }
    }

    public function render()
    {
        Carbon::setLocale('th');
        return view('livewire.technician.spare-part-live', [
            'sparePart' => $this->sparePart,
        ]);
    }
}
