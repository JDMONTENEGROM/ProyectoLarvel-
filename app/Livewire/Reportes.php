<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class Reportes extends Component
{
    public function mount(): void
    {
        if (! auth()->user()->can('ver reportes')) {
            abort(403);
        }
    }

    public function render(): View
    {
        return view('livewire.reportes');
    }
}
