<?php

namespace App\Livewire;

use App\Models\IncapacityRequest;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class AprobacionIncapacidades extends Component
{
    use WithPagination;

    public string $search = '';

    public string $supervisor_comments = '';

    public ?int $selected_request_id = null;

    public function aprobar(int $id): void
    {
        if (! auth()->user()->can('aprobar incapacidades')) {
            session()->flash('error', '❌ No tienes permiso para aprobar incapacidades');

            return;
        }

        $request = IncapacityRequest::findOrFail($id);
        $request->update([
            'status' => 'Aprobada',
            'supervisor_comments' => $this->supervisor_comments ?: null,
        ]);

        $this->reset(['supervisor_comments', 'selected_request_id']);
        session()->flash('message', '✅ Incapacidad aprobada');
    }

    public function rechazar(int $id): void
    {
        if (! auth()->user()->can('rechazar incapacidades')) {
            session()->flash('error', '❌ No tienes permiso para rechazar incapacidades');

            return;
        }

        $request = IncapacityRequest::findOrFail($id);
        $request->update([
            'status' => 'Rechazada',
            'supervisor_comments' => $this->supervisor_comments ?: null,
        ]);

        $this->reset(['supervisor_comments', 'selected_request_id']);
        session()->flash('message', '✅ Incapacidad rechazada');
    }

    public function render(): View
    {
        $query = IncapacityRequest::query()->with('user');

        if ($this->search !== '') {
            $query->where(function ($q): void {
                $q->where('employee_name', 'like', '%'.$this->search.'%')
                    ->orWhere('employee_id', 'like', '%'.$this->search.'%')
                    ->orWhere('status', 'like', '%'.$this->search.'%');
            });
        }

        $requests = $query->latest()->paginate(10);

        return view('livewire.aprobacion-incapacidades', [
            'requests' => $requests,
        ]);
    }
}
