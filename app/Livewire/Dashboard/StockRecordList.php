<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Dashboard\StockRecord;

class StockRecordList extends Component
{
    public $search = '';
    public $perPage = 10;

    protected $listeners = ['recordAdded' => '$refresh'];
    public function render()
    {
        return view('livewire.dashboard.stock-record-list', [
            'records' => StockRecord::when($this->search, function($query) {
                $query->where('record_date', 'like', '%'.$this->search.'%');
            })
            ->orderBy('record_date', 'desc')
            ->paginate($this->perPage)
        ]);
    }

    public function delete($id)
    {
        StockRecord::find($id)->delete();
        session()->flash('message', 'ลบข้อมูลเรียบร้อยแล้ว');
    }
}
