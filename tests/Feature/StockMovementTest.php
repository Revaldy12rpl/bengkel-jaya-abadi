<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_stock_movement_only_adds_stock_and_records_the_migration_columns(): void
    {
        $cashier = $this->userWithRole(User::ROLE_KASIR);
        $product = $this->product(8);

        $this->actingAs($cashier)->post(route('stock-movements.store'), [
            'product_id' => $product->id,
            'type' => 'masuk',
            'jumlah' => 4,
            'reference' => 'PO-44',
            'notes' => 'Restok',
        ])->assertRedirect(route('stock-movements.index'));

        $this->assertSame(12.0, (float) $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'masuk',
            'qty' => 4,
            'created_by' => $cashier->id,
            'work_order_id' => null,
            'work_order_part_id' => null,
            'notes' => 'Referensi: PO-44 | Restok | Input stok masuk manual',
        ]);

        foreach (['keluar', 'adjustment'] as $type) {
            $this->from(route('stock-movements.index'))->post(route('stock-movements.store'), [
                'product_id' => $product->id,
                'type' => $type,
                'jumlah' => 2,
            ])->assertRedirect(route('stock-movements.index'))
                ->assertSessionHasErrors('type');
        }

        $this->assertSame(12.0, (float) $product->fresh()->quantity);
        $this->assertSame(1, StockMovement::count());
    }

    public function test_marking_and_removing_a_used_part_records_outgoing_and_cancelled_movements(): void
    {
        $mechanicUser = $this->userWithRole(User::ROLE_MEKANIK);
        $mechanic = Mechanic::create([
            'user_id' => $mechanicUser->id,
            'nama' => 'Mekanik Test',
        ]);
        $customer = Customer::create(['name' => 'Pelanggan Test']);
        $vehicle = Vehicle::create([
            'customer_id' => $customer->id,
            'plat_nomor' => 'B 1234 TEST',
            'merek' => 'Test',
            'model' => 'Test',
        ]);
        $workOrder = WorkOrder::create([
            'nomor_wo' => 'WO-TEST-0001',
            'vehicle_id' => $vehicle->id,
            'mechanic_id' => $mechanic->id,
            'tanggal_masuk' => now(),
            'keluhan' => 'Test',
            'status' => WorkOrder::STATUS_WAITING,
        ]);
        $product = $this->product(10);
        $part = WorkOrderPart::create([
            'work_order_id' => $workOrder->id,
            'product_id' => $product->id,
            'jumlah' => 3,
            'harga' => 20,
            'subtotal' => 60,
            'terpakai' => false,
        ]);

        $this->actingAs($mechanicUser)
            ->post(route('work-order.part.used', $part->id))
            ->assertSessionHas('alert-type', 'success');

        $this->assertSame(7.0, (float) $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'work_order_id' => $workOrder->id,
            'work_order_part_id' => $part->id,
            'type' => 'keluar',
            'qty' => 3,
            'created_by' => $mechanicUser->id,
        ]);

        $cashier = $this->userWithRole(User::ROLE_KASIR);
        $this->actingAs($cashier)
            ->delete(route('work-order.part.remove', $part->id))
            ->assertSessionHas('alert-type', 'success');

        $this->assertSame(10.0, (float) $product->fresh()->quantity);
        $this->assertDatabaseMissing('work_order_parts', ['id' => $part->id]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'work_order_id' => $workOrder->id,
            'work_order_part_id' => $part->id,
            'type' => 'batal_pakai',
            'qty' => 3,
            'created_by' => $cashier->id,
        ]);
    }

    public function test_stock_movement_routes_are_limited_to_cashier_role(): void
    {
        $product = $this->product(5);

        foreach ([
            User::ROLE_KASIR => 200,
            User::ROLE_MEKANIK => 403,
            User::ROLE_KEPALA_BENGKEL => 403,
        ] as $role => $expectedStatus) {
            $user = $this->userWithRole($role);

            $this->actingAs($user)->get(route('stock-movements.index'))
                ->assertStatus($expectedStatus);

            if ($role !== User::ROLE_KASIR) {
                $this->post(route('stock-movements.store'), [
                    'product_id' => $product->id,
                    'type' => 'masuk',
                    'jumlah' => 1,
                ])->assertForbidden();
            }
        }
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create([
            'username' => $role.'-'.uniqid(),
            'role' => $role,
        ]);
    }

    private function product(int $quantity): Product
    {
        return Product::create([
            'supplier_id' => 1,
            'unit_id' => 1,
            'category_id' => 1,
            'name' => 'Sparepart Test',
            'quantity' => $quantity,
        ]);
    }
}
