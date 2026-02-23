<div class="max-w-4xl mx-auto p-6">
    <x-header
        title="{{ $request ? 'Editar Solicitud' : 'Nueva Solicitud' }}"
        subtitle="Complete el formulario para {{ $request ? 'actualizar la' : 'solicitar una' }} incapacidad médica."
        separator
    />

    <x-card shadow>
        <x-form wire:submit="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input 
                    label="Nombre del Empleado" 
                    wire:model="employee_name" 
                    icon="o-user" 
                    placeholder="Nombre completo del empleado"
                    required
                />
                <x-input 
                    label="Identificación" 
                    wire:model="employee_id" 
                    icon="o-identification" 
                    placeholder="Cédula o documento"
                    required
                />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-input 
                    label="Fecha de Inicio" 
                    type="date" 
                    wire:model="start_date" 
                    icon="o-calendar" 
                    required
                />
                <x-input 
                    label="Fecha de Finalización" 
                    type="date" 
                    wire:model="end_date" 
                    icon="o-calendar" 
                    required
                />
            </div>

            <x-select
                label="Tipo de Incapacidad"
                wire:model="incapacity_type"
                :options="[
                    ['id' => 'enfermedad_general', 'name' => 'Enfermedad General'],
                    ['id' => 'accidente_trabajo', 'name' => 'Accidente de Trabajo'],
                    ['id' => 'enfermedad_profesional', 'name' => 'Enfermedad Profesional'],
                    ['id' => 'licencia_maternidad', 'name' => 'Licencia de Maternidad'],
                    ['id' => 'licencia_paternidad', 'name' => 'Licencia de Paternidad'],
                ]"
                placeholder="Seleccione un tipo"
                icon="o-briefcase"
                required
            />

            <x-textarea
                label="Diagnóstico"
                wire:model="diagnosis"
                placeholder="Describa el diagnóstico médico..."
                rows="3"
                icon="o-document-text"
                required
            />

            <x-file
                label="Archivo de Soporte Médico (PDF o Imagen)"
                wire:model="medical_support_file"
                accept="application/pdf,image/*"
                icon="o-paper-clip"
                :required="!$request || !$request->exists"
                help="Máximo 10MB. Obligatorio al crear, opcional al editar."
            />

            <!-- Vista previa del archivo existente (si estás editando) -->
            @if($request && $request->exists && $request->medical_support_file)
                <div class="mt-4">
                    <label class="label">
                        <span class="label-text">Archivo actual cargado</span>
                    </label>
                    <a 
                        href="{{ Storage::url($request->medical_support_file) }}" 
                        target="_blank" 
                        class="link link-primary flex items-center gap-2"
                    >
                        <x-icon name="o-paper-clip" class="w-5 h-5" />
                        Ver / Descargar soporte médico actual
                    </a>
                    <p class="text-xs text-base-content/60 mt-1">
                        Si subes un nuevo archivo, reemplazará este.
                    </p>
                </div>
            @endif

            <x-textarea
                label="Observaciones Adicionales"
                wire:model="additional_observations"
                placeholder="Cualquier información adicional relevante..."
                rows="3"
                icon="o-chat-bubble-bottom-center-text"
            />

            <x-slot:actions>
                <x-button
                    label="Cancelar"
                    link="{{ route('incapacity-requests.index') }}"
                    variant="ghost"
                    wire:navigate
                />
                <x-button 
                    label="Guardar Solicitud" 
                    type="submit" 
                    class="btn-primary" 
                    spinner="save" 
                />
            </x-slot:actions>
        </x-form>
    </x-card>
</div>