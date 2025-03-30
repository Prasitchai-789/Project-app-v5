<?php

namespace App\Livewire\Test;

use Livewire\Component;
use App\Models\HRE\Employee;
use Livewire\WithPagination;

class EmployeeTable extends Component
{
    use WithPagination;
    
    public $perPage = 10;
    public $search = '';
    public $sortField = 'EmpName';
    public $sortDirection = 'asc';

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
    public function render()
    {
        return view('livewire.test.employee-table', [
            'employees' => Employee::query()
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('EmpName', 'like', '%'.$this->search.'%')
                            ->orWhere('EmpCode', 'like', '%'.$this->search.'%')
                            ->orWhere('Position', 'like', '%'.$this->search.'%')
                            ->orWhere('IDCardNumber', 'like', '%'.$this->search.'%');
                    });
                })
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage)
        ]);
    }
}
