<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class GestionColaboradores extends Component
{
    use WithPagination;

    public bool $isOpen = false;

    public ?int $user_id = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $role_name = 'colaborador';

    public string $search = '';

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'email' => ['required', 'email', 'unique:users,email,'.$this->user_id],
            'password' => $this->user_id ? 'nullable|min:8|confirmed' : 'required|min:8|confirmed',
            'role_name' => 'required|in:visitante,colaborador,administrador',
        ];
    }

    public function abrirModal(): void
    {
        if (! auth()->user()->can('crear colaboradores')) {
            session()->flash('error', '❌ No tienes permiso');

            return;
        }

        $this->reset(['user_id', 'name', 'email', 'password', 'password_confirmation', 'role_name']);
        $this->role_name = 'colaborador';
        $this->isOpen = true;
    }

    public function crear(): void
    {
        if (! auth()->user()->can('crear colaboradores')) {
            session()->flash('error', '❌ No tienes permiso');

            return;
        }

        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($this->role_name);

        $this->isOpen = false;
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'role_name']);
        session()->flash('message', '✅ Colaborador creado exitosamente');
    }

    public function editar(int $id): void
    {
        if (! auth()->user()->can('actualizar colaboradores')) {
            session()->flash('error', '❌ No tienes permiso');

            return;
        }

        $user = User::findOrFail($id);

        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role_name = $user->roles->first()->name ?? 'colaborador';
        $this->password = '';
        $this->password_confirmation = '';
        $this->isOpen = true;
    }

    public function actualizar(): void
    {
        if (! auth()->user()->can('actualizar colaboradores')) {
            session()->flash('error', '❌ No tienes permiso');

            return;
        }

        $this->validate();

        $user = User::findOrFail($this->user_id);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        $user->update($data);
        $user->syncRoles([$this->role_name]);

        $this->isOpen = false;
        $this->reset(['user_id', 'name', 'email', 'password', 'password_confirmation', 'role_name']);
        session()->flash('message', '✅ Actualizado exitosamente');
    }

    public function eliminar(int $id): void
    {
        if (! auth()->user()->can('eliminar colaboradores')) {
            session()->flash('error', '❌ No tienes permiso');

            return;
        }

        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            session()->flash('error', '❌ No puedes eliminarte a ti mismo');

            return;
        }

        $user->delete();
        session()->flash('message', '✅ Eliminado exitosamente');
    }

    public function cerrarModal(): void
    {
        $this->isOpen = false;
        $this->reset(['user_id', 'name', 'email', 'password', 'password_confirmation', 'role_name']);
        $this->resetValidation();
    }

    public function render()
    {
        $query = User::with('roles');

        if ($this->search) {
            $query->where(function ($q): void {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }

        $usuarios = $query->latest()->paginate(10);
        $roles = Role::all();

        return view('livewire.gestion-colaboradores', compact('usuarios', 'roles'));
    }
}
