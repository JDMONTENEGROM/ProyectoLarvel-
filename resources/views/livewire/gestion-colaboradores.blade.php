<div class="p-6 space-y-6">
    <x-header title="Gestión de Colaboradores" subtitle="Administra usuarios y roles" separator />

    <x-card>
        <div class="flex justify-between items-center mb-6">
            <x-input 
                label="Buscar" 
                wire:model.live.debounce.300ms="search" 
                placeholder="Nombre o email..." 
                icon="o-magnifying-glass" 
                class="w-64"
            />

            @can('crear colaboradores')
                <x-button 
                    label="Nuevo Colaborador" 
                    icon="o-plus" 
                    wire:click="abrirModal" 
                    class="btn-primary"
                />
            @endcan

        </div>

        @php
            $headers = [
                ['key' => 'name', 'label' => 'Nombre'],
                ['key' => 'email', 'label' => 'Email'],
                ['key' => 'role', 'label' => 'Rol'],
                ['key' => 'actions', 'label' => 'Acciones', 'class' => 'text-right'],
            ];
        @endphp

        <x-table :headers="$headers" :rows="$usuarios" with-pagination>
            @scope('cell_role', $usuario)
                <span class="text-sm">
                    {{ $usuario->roles->pluck('name')->implode(', ') ?: '—' }}
                </span>
            @endscope
            <!-- Tus columnas: nombre, email, rol, acciones -->
            @scope('actions', $usuario)
                <div class="flex gap-2 justify-end">
                    @can('actualizar colaboradores')
                        <x-button 
                            icon="o-pencil" 
                            size="sm" 
                            variant="ghost" 
                            wire:click="editar({{ $usuario->id }})" 
                        />
                    @endcan

                    @can('eliminar colaboradores')
                        <x-button 
                            icon="o-trash" 
                            size="sm" 
                            variant="ghost" 
                            class="text-error" 
                            wire:click="eliminar({{ $usuario->id }})" 
                            confirm="¿Seguro eliminar este usuario?" 
                        />
                    @endcan
                </div>
            @endscope
        </x-table>
    </x-card>

    <x-modal wire:model="isOpen" title="{{ $user_id ? 'Editar' : 'Nuevo' }} Colaborador">
        <x-form wire:submit="{{ $user_id ? 'actualizar' : 'crear' }}">
            <x-input label="Nombre" wire:model="name" required />
            <x-input label="Email" wire:model="email" type="email" required />
            <x-input label="Contraseña" wire:model="password" type="password" :required="!$user_id" />
            <x-input label="Confirmar contraseña" wire:model="password_confirmation" type="password" :required="!$user_id" />
            
            <x-select 
                label="Rol" 
                wire:model="role_name" 
                :options="$roles->map(fn ($role) => ['id' => $role->name, 'name' => ucfirst($role->name)])->toArray()" 
                placeholder="Selecciona rol" 
            />

            <x-slot:actions>
                <x-button label="Cancelar" wire:click="cerrarModal" variant="ghost" />
                <x-button label="Guardar" type="submit" class="btn-primary" spinner />
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
