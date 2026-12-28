<?php

namespace Tests\Feature;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_unit_can_be_created_updated_and_deleted(): void
    {
        $user = User::factory()->create([
            'username' => 'unit-'.uniqid(),
        ]);
        $this->actingAs($user);

        $this->get(route('unit.add'))->assertOk();

        $this->post(route('unit.store'), [
            'name' => 'Piece',
            'status' => '1',
        ])->assertRedirect(route('unit.all'));

        $unit = Unit::where('name', 'Piece')->firstOrFail();
        $this->assertSame($user->id, $unit->created_by);
        $this->assertSame(1, $unit->status);

        $this->get(route('unit.edit', $unit->id))->assertOk();

        $this->post(route('unit.update'), [
            'id' => $unit->id,
            'name' => 'Box',
            'status' => '0',
        ])->assertRedirect(route('unit.all'));

        $unit->refresh();
        $this->assertSame('Box', $unit->name);
        $this->assertSame(0, $unit->status);
        $this->assertSame($user->id, $unit->updated_by);

        $this->delete(route('unit.delete', $unit->id))
            ->assertRedirect(route('unit.all'));

        $this->assertDatabaseMissing('units', ['id' => $unit->id]);
    }

    public function test_unit_status_must_be_active_or_inactive(): void
    {
        $this->actingAs(User::factory()->create([
            'username' => 'unit-'.uniqid(),
        ]));

        $this->post(route('unit.store'), [
            'name' => 'Invalid Unit',
            'status' => '2',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('units', ['name' => 'Invalid Unit']);
    }
}
