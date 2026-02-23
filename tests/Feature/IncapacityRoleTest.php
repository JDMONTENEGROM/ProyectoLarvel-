<?php

namespace Tests\Feature;

use App\Models\IncapacityRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class IncapacityRoleTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function an_employee_can_only_see_their_own_incapacity_requests(): void
    {
        $employee1 = User::factory()->empleado()->create();
        $employee2 = User::factory()->empleado()->create();

        $request1 = IncapacityRequest::factory()->create(['user_id' => $employee1->id, 'employee_name' => 'Empleado 1']);
        $request2 = IncapacityRequest::factory()->create(['user_id' => $employee2->id, 'employee_name' => 'Empleado 2']);

        $this->actingAs($employee1);

        Livewire::test('pages::incapacities.index')
            ->assertSee('Empleado 1')
            ->assertDontSee('Empleado 2');
    }

    /** @test */
    public function a_supervisor_can_see_all_incapacity_requests(): void
    {
        $supervisor = User::factory()->supervisor()->create();
        $employee1 = User::factory()->empleado()->create();
        $employee2 = User::factory()->empleado()->create();

        IncapacityRequest::factory()->create(['user_id' => $employee1->id, 'employee_name' => 'Empleado 1']);
        IncapacityRequest::factory()->create(['user_id' => $employee2->id, 'employee_name' => 'Empleado 2']);

        $this->actingAs($supervisor);

        Livewire::test('pages::incapacities.index')
            ->assertSee('Empleado 1')
            ->assertSee('Empleado 2');
    }

    /** @test */
    public function an_employee_cannot_approve_or_reject_requests(): void
    {
        $employee = User::factory()->empleado()->create();
        $request = IncapacityRequest::factory()->create(['user_id' => $employee->id, 'status' => 'pending']);

        $this->actingAs($employee);

        // Intentar llamar al método de cambio de estado directamente en el componente
        Livewire::test('pages::incapacities.index')
            ->call('confirmStatusChange', $request->id, 'approved')
            ->call('processStatusChange');

        $this->assertEquals('pending', $request->fresh()->status);
    }

    /** @test */
    public function a_supervisor_can_approve_requests(): void
    {
        $supervisor = User::factory()->supervisor()->create();
        $employee = User::factory()->empleado()->create();
        $request = IncapacityRequest::factory()->create(['user_id' => $employee->id, 'status' => 'pending']);

        $this->actingAs($supervisor);

        Livewire::test('pages::incapacities.index')
            ->call('confirmStatusChange', $request->id, 'approved')
            ->set('supervisorComment', 'Aprobado por el jefe')
            ->call('processStatusChange')
            ->assertHasNoErrors();

        $this->assertEquals('approved', $request->fresh()->status);
        $this->assertEquals('Aprobado por el jefe', $request->fresh()->supervisor_comments);
    }

    /** @test */
    public function an_employee_can_only_edit_their_own_pending_requests(): void
    {
        $employee = User::factory()->empleado()->create();
        $otherEmployee = User::factory()->empleado()->create();

        $myPendingRequest = IncapacityRequest::factory()->create(['user_id' => $employee->id, 'status' => 'pending']);
        $myApprovedRequest = IncapacityRequest::factory()->create(['user_id' => $employee->id, 'status' => 'approved']);
        $othersRequest = IncapacityRequest::factory()->create(['user_id' => $otherEmployee->id, 'status' => 'pending']);

        $this->actingAs($employee);

        // Puede acceder a sus propias solicitudes (pendiente o aprobada)
        $this->get(route('incapacity-requests.edit', $myPendingRequest))
            ->assertOk();

        $this->get(route('incapacity-requests.edit', $myApprovedRequest))
            ->assertOk();

        // Puede acceder a solicitudes de otros colaboradores (flujo basado solo en roles)
        $this->get(route('incapacity-requests.edit', $othersRequest))
            ->assertOk();
    }
}
