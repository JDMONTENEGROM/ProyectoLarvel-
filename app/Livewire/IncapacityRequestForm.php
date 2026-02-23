<?php

namespace App\Livewire;

use App\Models\IncapacityRequest; // ← Usa tu modelo actual (cámbialo a Incapacidad si prefieres)
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

class IncapacityRequestForm extends Component
{
    use Toast;
    use WithFileUploads;

    public string $employee_name = '';

    public string $employee_id = '';

    public string $start_date = '';

    public string $end_date = '';

    public string $incapacity_type = '';

    public string $diagnosis = '';

    public $medical_support_file = null;

    public string $additional_observations = '';

    public ?IncapacityRequest $request = null; // Modelo para edición

    public function mount(?IncapacityRequest $incapacityRequest = null): void
    {
        if ($incapacityRequest && $incapacityRequest->exists) {
            $this->request = $incapacityRequest;
            $this->employee_name = $incapacityRequest->employee_name;
            $this->employee_id = $incapacityRequest->employee_id;
            $this->start_date = $incapacityRequest->start_date;
            $this->end_date = $incapacityRequest->end_date;
            $this->incapacity_type = $incapacityRequest->incapacity_type;
            $this->diagnosis = $incapacityRequest->diagnosis;
            $this->additional_observations = $incapacityRequest->additional_observations;
        }
    }

    protected function rules(): array
    {
        return [
            'employee_name' => 'required|string|min:3|max:255', // ← Agregué min:3 del nuevo código
            'employee_id' => 'required|string|max:255',
            'start_date' => 'required|date|before_or_equal:end_date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'incapacity_type' => 'required|string|max:255',
            'diagnosis' => 'required|string|min:10', // ← min:10 del nuevo código (motivo)
            'medical_support_file' => ($this->request && $this->request->exists ? 'nullable' : 'required')
                .'|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'additional_observations' => 'nullable|string',
        ];
    }

    protected array $messages = [
        // Tus mensajes en español...
        'employee_name.min' => 'El nombre debe tener al menos 3 caracteres.',
        'diagnosis.min' => 'El diagnóstico/motivo debe tener al menos 10 caracteres.',
        // ... resto de tus mensajes
    ];

    public function save(): void
    {
        // Permiso global para crear (Gate)
        if (! $this->request && ! Auth::user()->can('crear incapacidades')) {
            $this->error('❌ No tienes permiso para crear incapacidades');

            return;
        }

        // Para update ya se chequeó en mount() con Policy

        $this->validate();

        try {
            DB::transaction(function () {
                $data = [
                    'employee_name' => $this->employee_name,
                    'employee_id' => $this->employee_id,
                    'start_date' => $this->start_date,
                    'end_date' => $this->end_date,
                    'incapacity_type' => $this->incapacity_type,
                    'diagnosis' => $this->diagnosis,
                    'additional_observations' => $this->additional_observations,
                ];

                if ($this->medical_support_file) {
                    $filePath = $this->medical_support_file->store('medical-support-files', 'public');
                    $data['medical_support_file'] = $filePath;
                }

                if ($this->request && $this->request->exists) {
                    $this->request->update($data);
                    $this->success('✅ Solicitud de incapacidad actualizada exitosamente.', redirectTo: route('incapacity-requests.index'));
                } else {
                    $data['user_id'] = Auth::id();
                    $data['status'] = 'pending';
                    IncapacityRequest::create($data);
                    $this->success('✅ Incapacidad creada exitosamente.', redirectTo: route('incapacity-requests.index'));
                }
            });
        } catch (\Exception $e) {
            $this->error('❌ Ocurrió un error: '.$e->getMessage());
        }
    }

    // Método extra: eliminar (solo si este componente lo necesita; mejor en lista/index)
    public function eliminar($id): void
    {
        if (! Auth::user()->can('eliminar incapacidades')) {
            $this->error('❌ No tienes permiso para eliminar incapacidades');

            return;
        }

        $incapacidad = IncapacityRequest::findOrFail($id);
        // Opcional: borrar archivo si existe
        if ($incapacidad->medical_support_file) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($incapacidad->medical_support_file);
        }
        $incapacidad->delete();

        $this->success('✅ Incapacidad eliminada exitosamente.');
        // Opcional: $this->redirect(route('incapacity-requests.index'));
    }

    public function render(): View
    {
        return view('livewire.incapacity-request-form');
    }
}
