<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ManageDiscount;
use App\Models\MasterDiscount;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscountCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_manage_discount_can_be_created_updated_and_deleted_and_master_delete_is_protected(): void
    {
        $this->actingAs(User::factory()->create(['username' => 'discount-'.uniqid()]));

        $master = MasterDiscount::create(['nama_diskon' => 'Promo UTS', 'status' => 'aktif']);
        $category = Category::create(['name' => 'Umum', 'status' => 1]);
        $supplier = Supplier::create(['name' => 'Supplier']);
        $unit = Unit::create(['name' => 'Pcs', 'status' => 1]);
        $product = Product::create([
            'supplier_id' => $supplier->id,
            'unit_id' => $unit->id,
            'category_id' => $category->id,
            'name' => 'Produk Uji',
        ]);

        $payload = [
            'master_discount_id' => $master->id,
            'product_id' => $product->id,
            'nama' => 'Diskon Produk',
            'jenis_diskon' => 'persentase',
            'jumlah_diskon' => '10',
            'tanggal' => '2026-11-01',
            'status' => 'aktif',
        ];

        $this->get(route('master-discounts.index'))->assertOk();
        $this->get(route('manage-discounts.create'))->assertOk();
        $this->post(route('manage-discounts.store'), $payload)
            ->assertRedirect(route('manage-discounts.index'));

        $discount = ManageDiscount::where('nama', 'Diskon Produk')->firstOrFail();
        $this->assertSame('Promo UTS', $discount->masterDiscount->nama_diskon);
        $this->assertSame('Produk Uji', $discount->product->name);
        $this->get(route('manage-discounts.index'))->assertOk()->assertSee('Diskon Produk');

        $this->delete(route('master-discounts.destroy', $master))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('master_discounts', ['id' => $master->id]);

        $payload['nama'] = 'Diskon Diperbarui';
        $this->put(route('manage-discounts.update', $discount), $payload)
            ->assertRedirect(route('manage-discounts.index'));
        $this->assertDatabaseHas('manage_discounts', ['id' => $discount->id, 'nama' => 'Diskon Diperbarui']);

        $this->delete(route('manage-discounts.destroy', $discount))
            ->assertRedirect(route('manage-discounts.index'));
        $this->assertDatabaseMissing('manage_discounts', ['id' => $discount->id]);

        $this->delete(route('master-discounts.destroy', $master))
            ->assertRedirect(route('master-discounts.index'));
        $this->assertDatabaseMissing('master_discounts', ['id' => $master->id]);
    }

    public function test_manage_discount_requires_valid_required_fields_and_relations(): void
    {
        $this->actingAs(User::factory()->create(['username' => 'discount-'.uniqid()]));

        $this->post(route('manage-discounts.store'), [
            'master_discount_id' => 999,
            'product_id' => 999,
            'nama' => '',
            'jenis_diskon' => '',
            'jumlah_diskon' => 0,
            'tanggal' => '',
            'status' => 'Invalid',
        ])->assertSessionHasErrors([
            'master_discount_id',
            'product_id',
            'nama',
            'jenis_diskon',
            'jumlah_diskon',
            'tanggal',
            'status',
        ]);

        $this->assertDatabaseCount('manage_discounts', 0);
    }
}
