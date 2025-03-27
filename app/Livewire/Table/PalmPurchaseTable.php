<?php

namespace App\Livewire\Table;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\WIN\WebappPOInv;

class PalmPurchaseTable extends Component
{
    use WithPagination;

    public $searchInput = ''; // ช่องค้นหา
    public $searchQuery = ''; // ใช้จริงในการค้นหา
    public $sortBy = 'id';
    public $sortDirection = 'asc';

    public function mount()
    {
        $this->resetFilters(); // เรียกใช้เมธอด reset เมื่อโหลดใหม่
    }

    public function resetFilters()
    {
        $this->searchInput = '';
        $this->searchQuery = '';
        $this->sortBy = 'POInvID';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    public function search()
    {
        $this->searchQuery = $this->searchInput;
        $this->resetPage();
    }
    public function render()
    {
        $webappPOInvs = WebappPOInv::where('VendorCode', 'like', '%' . $this->searchQuery . '%')
                     ->orderBy($this->sortBy, $this->sortDirection)
                     ->paginate(10);

        return view('livewire.table.palm-purchase-table', [
            'webappPOInvs' => $webappPOInvs,
        ]);
    }

    public function sortBy($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }
}
