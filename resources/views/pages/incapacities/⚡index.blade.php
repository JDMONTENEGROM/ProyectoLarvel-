<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;
use App\Models\IncapacityRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Mary\Traits\Toast;

new class extends Component
{
    use WithPagination, Toast;

    #[Url(history: true)]
    public $search = '';

    #[Url(history: true)]
    public $filterType = '';

    #[Url(history: true)]
    public $filterStatus = '';

    #[Url(history: true)]
    public $filterStartDate = '';

    #[Url(history: true)]
    public $filterEndDate = '';

    public ?IncapacityRequest $selectedRequest = null;
    public bool $showDetailModal = false;
    public string $supervisorComment = '';
    public string $pendingStatus = '';
    public ?int $pendingRequestId = null;
    public bool $showCommentModal = false;

    protected $paginationTheme = 'tailwind';

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterType() { $this->resetPage(); }
    public function updatingFilterStatus() { $this->resetPage(); }
    public function updatingFilterStartDate() { $this->resetPage(); }
    public function updatingFilterEndDate() { $this->resetPage(); }

    public function resetFilters()
    {
        $this->search = '';
        $this->filterType = '';
        $this->filterStatus = '';
        $this->filterStartDate = '';
        $this->filterEndDate = '';
        $this->resetPage();
    }

    #[Computed]
    public function incapacityRequests()
    {
        return IncapacityRequest::query()
            ->when(Auth::user()->isEmpleado(), fn($q) => $q->where('user_id', Auth::id()))
            ->when($this->search, fn($q) => $q->where(fn($sq) => 
                $sq->where('employee_name', 'like', '%' . $this->search . '%')
                   ->orWhere('employee_id', 'like', '%' . $this->search . '%')
            ))
            ->when($this->filterType, fn($q) => $q->where('incapacity_type', $this->filterType))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterStartDate, fn($q) => $q->whereDate('start_date', '>=', $this->filterStartDate))
            ->when($this->filterEndDate, fn($q) => $q->whereDate('end_date', '<=', $this->filterEndDate))
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    #[Computed]
    public function stats()
    {
        if (Auth::user()->isEmpleado()) {
            return null;
        }

        $row = IncapacityRequest::query()
            ->selectRaw("COUNT(*) as total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected")
            ->first();

        return [
            'total' => (int) ($row?->total ?? 0),
            'pending' => (int) ($row?->pending ?? 0),
            'approved' => (int) ($row?->approved ?? 0),
            'rejected' => (int) ($row?->rejected ?? 0),
        ];
    }

    public function confirmStatusChange($id, $status)
    {
        $this->pendingRequestId = $id;
        $this->pendingStatus = $status;
        $this->supervisorComment = '';
        $this->showCommentModal = true;
    }

    public function processStatusChange()
    {
        if (! $this->pendingRequestId) {
            return;
        }

        if (! Auth::user()->hasRole('administrador')) {
            $this->error('No tienes permiso para actualizar esta solicitud.');

            return;
        }

        $request = IncapacityRequest::findOrFail($this->pendingRequestId);

        $request->update([
            'status' => $this->pendingStatus,
            'supervisor_comments' => $this->supervisorComment,
        ]);

        $this->showCommentModal = false;
        $this->pendingRequestId = null;
        $this->pendingStatus = '';
        $this->supervisorComment = '';

        $this->success('Estado actualizado exitosamente.');
    }

    public function showDetails($id)
    {
        $this->selectedRequest = IncapacityRequest::with('user')->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedRequest = null;
    }

    public function eliminar($id)
    {
        if (! Auth::user()->hasRole('administrador')) {
            $this->error('No tienes permiso para eliminar esta solicitud.');

            return;
        }

        $request = IncapacityRequest::findOrFail($id);

        if ($request->medical_support_file) {
            Storage::disk('public')->delete($request->medical_support_file);
        }

        $request->delete();

        $this->success('Solicitud eliminada exitosamente.');
    }

    public function export()
    {
        // ... tu lógica de exportación CSV (sin cambios) ...
        $requests = IncapacityRequest::query()
            ->when($this->search, fn($q) => $q->where(fn($sq) => 
                $sq->where('employee_name', 'like', '%' . $this->search . '%')
                   ->orWhere('employee_id', 'like', '%' . $this->search . '%')
            ))
            ->when($this->filterType, fn($q) => $q->where('incapacity_type', $this->filterType))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterStartDate, fn($q) => $q->whereDate('start_date', '>=', $this->filterStartDate))
            ->when($this->filterEndDate, fn($q) => $q->whereDate('end_date', '<=', $this->filterEndDate))
            ->get();

        $filename = 'solicitudes_incapacidad_' . now()->format('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w');
        fputcsv($handle, ['ID', 'Empleado', 'ID Empleado', 'Fecha Inicio', 'Fecha Fin', 'Tipo', 'Estado', 'Fecha Solicitud']);

        foreach ($requests as $request) {
            fputcsv($handle, [
                $request->id,
                $request->employee_name,
                $request->employee_id,
                $request->start_date,
                $request->end_date,
                $request->incapacity_type,
                $request->status,
                $request->created_at->format('Y-m-d H:i:s'),
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response()->streamDownload(fn() => print($content), $filename);
    }
}; ?>

<div class="p-6 space-y-6">
    <!-- Header -->
    <x-header title="Incapacidades Médicas" subtitle="Gestione las solicitudes de incapacidad médica de los empleados." separator progress-indicator>
        <x-slot:actions>
            @role('colaborador|administrador')
                <x-button
                    label="Nueva Solicitud"
                    icon="o-plus"
                    link="{{ route('incapacity-requests.create') }}"
                    class="btn-primary"
                    wire:navigate
                />
            @endrole

            @role('administrador')
                <x-button
                    label="Gestión de Colaboradores"
                    icon="o-users"
                    link="{{ route('colaboradores.index') }}"
                    class="btn-secondary"
                    wire:navigate
                />
            @endrole

            @if(Auth::user()->isSupervisor())
                <x-button label="Exportar CSV" icon="o-arrow-down-tray" wire:click="export" />
            @endif
        </x-slot:actions>
    </x-header>

    <!-- Mensajes según rol -->
    @role('administrador')
        <div class="alert alert-info shadow-lg">
            <span>Panel de Administrador</span>
        </div>
    @endrole

    @role('colaborador')
        <div class="alert alert-warning shadow-lg">
            <span>colaborador</span>
        </div>
    @endrole

    <!-- Estadísticas para Supervisor -->
    @if(Auth::user()->isSupervisor())
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <x-stat title="Total Solicitudes" value="{{ data_get($this->stats, 'total', 0) }}" icon="o-document-text" />
            <x-stat title="Pendientes" value="{{ data_get($this->stats, 'pending', 0) }}" icon="o-clock" color="text-warning" />
            <x-stat title="Aprobadas" value="{{ data_get($this->stats, 'approved', 0) }}" icon="o-check-circle" color="text-success" />
            <x-stat title="Rechazadas" value="{{ data_get($this->stats, 'rejected', 0) }}" icon="o-x-circle" color="text-error" />
        </div>
    @endif

    <!-- Filtros y Tabla -->
    <x-card>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
            <x-input label="Búsqueda" wire:model.live.debounce.300ms="search" placeholder="Nombre o ID..." icon="o-magnifying-glass" />
            
            <x-select label="Tipo" wire:model.live="filterType" :options="[
                ['id' => 'enfermedad_general', 'name' => 'Enfermedad General'],
                ['id' => 'accidente_trabajo', 'name' => 'Accidente de Trabajo'],
                ['id' => 'enfermedad_profesional', 'name' => 'Enfermedad Profesional'],
                ['id' => 'licencia_maternidad', 'name' => 'Licencia de Maternidad'],
                ['id' => 'licencia_paternidad', 'name' => 'Licencia de Paternidad'],
            ]" placeholder="Todos los tipos" />

            <x-select label="Estado" wire:model.live="filterStatus" :options="[
                ['id' => 'pending', 'name' => 'Pendiente'],
                ['id' => 'approved', 'name' => 'Aprobada'],
                ['id' => 'rejected', 'name' => 'Rechazada'],
            ]" placeholder="Todos los estados" />

            <x-input label="Desde" type="date" wire:model.live="filterStartDate" />
            <x-input label="Hasta" type="date" wire:model.live="filterEndDate" />
        </div>

        <div class="flex justify-end mb-4">
            <x-button label="Limpiar Filtros" icon="o-x-mark" wire:click="resetFilters" size="sm" variant="ghost" />
        </div>

        @php
            $headers = [
                ['key' => 'id', 'label' => 'ID', 'class' => 'w-1'],
                ['key' => 'employee_name', 'label' => 'Empleado'],
                ['key' => 'dates', 'label' => 'Fechas'],
                ['key' => 'incapacity_type', 'label' => 'Tipo'],
                ['key' => 'status', 'label' => 'Estado'],
                ['key' => 'created_at', 'label' => 'Fecha Solicitud'],
                ['key' => 'actions', 'label' => 'Acciones', 'class' => 'text-right'],
            ];
        @endphp

        <x-table :headers="$headers" :rows="$this->incapacityRequests" with-pagination>
            @scope('cell_employee_name', $request)
                <div>
                    <div class="font-bold">{{ $request->employee_name }}</div>
                    <div class="text-xs opacity-50">{{ $request->employee_id }}</div>
                </div>
            @endscope

            @scope('cell_dates', $request)
                <div class="text-sm">
                    <div>{{ \Carbon\Carbon::parse($request->start_date)->format('d/m/Y') }}</div>
                    <div class="opacity-50">{{ \Carbon\Carbon::parse($request->end_date)->format('d/m/Y') }}</div>
                </div>
            @endscope

            @scope('cell_incapacity_type', $request)
                <span class="text-xs">
                    {{ ucfirst(str_replace('_', ' ', $request->incapacity_type)) }}
                </span>
            @endscope

            @scope('cell_status', $request)
                @switch($request->status)
                    @case('pending')
                        <x-badge value="Pendiente" class="badge-warning" />
                        @break
                    @case('approved')
                        <x-badge value="Aprobada" class="badge-success" />
                        @break
                    @case('rejected')
                        <x-badge value="Rechazada" class="badge-error" />
                        @break
                @endswitch
            @endscope

            @scope('cell_created_at', $request)
                <span class="text-sm">{{ $request->created_at->format('d/m/Y H:i') }}</span>
            @endscope

            @scope('actions', $request)
                <div class="flex justify-end gap-2">
                    <x-button icon="o-eye" wire:click="showDetails({{ $request->id }})" spinner size="sm" variant="ghost" />

                    @can('actualizar incapacidades')
                        <x-button
                            icon="o-pencil-square"
                            link="{{ route('incapacity-requests.edit', $request) }}"
                            size="sm"
                            variant="ghost"
                            wire:navigate
                        />
                    @endcan

                    @can('eliminar incapacidades')
                        <x-button 
                            icon="o-trash" 
                            wire:click="eliminar({{ $request->id }})" 
                            class="text-error" 
                            size="sm" 
                            variant="ghost" 
                            confirm="¿Seguro que deseas eliminar esta solicitud de incapacidad?" 
                        />
                    @endcan

                    @if($request->status === 'pending')
                        @can('aprobar incapacidades')
                            <x-button icon="o-check" wire:click="confirmStatusChange({{ $request->id }}, 'approved')" class="text-success" size="sm" variant="ghost" />
                            <x-button icon="o-x-mark" wire:click="confirmStatusChange({{ $request->id }}, 'rejected')" class="text-error" size="sm" variant="ghost" />
                        @endcan
                    @endif
                </div>
            @endscope
        </x-table>
    </x-card>

    <!-- Modal de Detalles (sin cambios) -->
    <x-modal wire:model="showDetailModal" title="Detalles de la Solicitud #{{ $selectedRequest?->id }}" separator>
        @if($selectedRequest)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-stat title="Empleado" value="{{ $selectedRequest->employee_name }}" description="{{ $selectedRequest->employee_id }}" />
                <x-stat title="Tipo" value="{{ ucfirst(str_replace('_', ' ', $selectedRequest->incapacity_type)) }}" />
                <x-stat title="Desde" value="{{ \Carbon\Carbon::parse($selectedRequest->start_date)->format('d/m/Y') }}" />
                <x-stat title="Hasta" value="{{ \Carbon\Carbon::parse($selectedRequest->end_date)->format('d/m/Y') }}" />
                
                <div class="col-span-2">
                    <p class="text-sm font-bold">Estado</p>
                    <x-badge :value="ucfirst($selectedRequest->status)" class="{{ $selectedRequest->status === 'approved' ? 'badge-success' : ($selectedRequest->status === 'rejected' ? 'badge-error' : 'badge-warning') }}" />
                </div>

                @if($selectedRequest->additional_observations)
                    <div class="col-span-2">
                        <p class="text-sm font-bold">Observaciones del Empleado</p>
                        <p class="text-sm italic opacity-70">{{ $selectedRequest->additional_observations }}</p>
                    </div>
                @endif

                @if($selectedRequest->supervisor_comments)
                    <div class="col-span-2">
                        <p class="text-sm font-bold">Comentarios del Supervisor</p>
                        <p class="text-sm italic opacity-70">{{ $selectedRequest->supervisor_comments }}</p>
                    </div>
                @endif

                @if($selectedRequest->medical_support_file)
                    <div class="col-span-2">
                        <x-button label="Ver Soporte Médico" icon="o-paper-clip" link="{{ Storage::url($selectedRequest->medical_support_file) }}" target="_blank" class="btn-sm" />
                    </div>
                @endif
            </div>
        @endif
        <x-slot:actions>
            <x-button label="Cerrar" wire:click="closeDetailModal" />
        </x-slot:actions>
    </x-modal>

    <!-- Modal de Comentarios (sin cambios) -->
    <x-modal wire:model="showCommentModal" title="Confirmar {{ $pendingStatus === 'approved' ? 'Aprobación' : 'Rechazo' }}" separator>
        <x-form wire:submit="processStatusChange">
            <x-textarea label="Comentarios (opcional)" wire:model="supervisorComment" placeholder="Ingrese comentarios adicionales..." rows="3" />
            
            <x-slot:actions>
                <x-button label="Cancelar" wire:click="$set('showCommentModal', false)" />
                <x-button label="Confirmar" type="submit" class="{{ $pendingStatus === 'approved' ? 'btn-success' : 'btn-error' }}" spinner="processStatusChange" />
            </x-slot:actions>
        </x-form>
    </x-modal>

    <!-- Mensaje si no puede eliminar -->
    @cannot('eliminar incapacidades')
        <p class="text-sm text-gray-500 mt-4 italic text-center">
            No tienes permiso.
        </p>
    @endcannot
</div>
