<?php

namespace App\Livewire\Layout;

use Livewire\Component;
use App\Models\HRE\Employee;
use Illuminate\Support\Facades\Auth;

class TopBar extends Component
{
    public function logout(): void
    {
        Auth::guard('web')->logout();
        session()->invalidate();
        session()->regenerateToken();

        $this->redirect('/');
    }

    public function render()
    {
        $employee = null;

        if (Auth::guard('web')->check()) {
            $employee = Auth::guard('web')->user()->emp;
        }

        return view('livewire.layout.top-bar', compact('employee'));
    }
}
