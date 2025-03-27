<?php

namespace App\Livewire\Test;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class DataTable extends Component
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
        $this->sortBy = 'id';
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
        $users = User::where('name', 'like', '%' . $this->searchQuery . '%')
                     ->orderBy($this->sortBy, $this->sortDirection)
                     ->paginate(10);

        return view('livewire.test.data-table', compact('users'));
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
