<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_created_updated_and_deleted_with_related_records(): void
    {
        $user = User::factory()->create([
            'username' => 'product-'.uniqid(),
        ]);
        $this->actingAs($user);

        $supplier = Supplier::create(['name' => 'Supplier One']);
        $unit = Unit::create(['name' => 'Piece', 'status' => 1]);
        $category = Category::create(['name' => 'General', 'status' => 1]);

        $this->get(route('product.add'))->assertOk();

        $this->post(route('product.store'), [
            'supplier_id' => $supplier->id,
            'unit_id' => $unit->id,
            'category_id' => $category->id,
            'name' => 'Test Product',
            'quantity' => '12.5',
            'status' => '1',
        ])->assertRedirect(route('product.all'));

        $product = Product::where('name', 'Test Product')->firstOrFail();
        $this->assertSame($user->id, $product->created_by);
        $this->assertSame('Supplier One', $product->supplier->name);
        $this->assertSame('Piece', $product->unit->name);
        $this->assertSame('General', $product->category->name);
        $this->get(route('product.all'))->assertOk()->assertSee('Test Product');
        $this->get(route('product.edit', $product->id))->assertOk();

        $this->post(route('product.update'), [
            'id' => $product->id,
            'supplier_id' => $supplier->id,
            'unit_id' => $unit->id,
            'category_id' => $category->id,
            'name' => 'Updated Product',
            'quantity' => '8',
            'status' => '0',
        ])->assertRedirect(route('product.all'));

        $product->refresh();
        $this->assertSame('Updated Product', $product->name);
        $this->assertSame(8.0, $product->quantity);
        $this->assertSame(0, $product->status);
        $this->assertSame($user->id, $product->updated_by);

        $this->delete(route('product.delete', $product->id))
            ->assertRedirect(route('product.all'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_requires_existing_related_records_and_non_negative_quantity(): void
    {
        $this->actingAs(User::factory()->create([
            'username' => 'product-'.uniqid(),
        ]));

        $this->post(route('product.store'), [
            'supplier_id' => 999,
            'unit_id' => 999,
            'category_id' => 999,
            'name' => 'Invalid Product',
            'quantity' => '-1',
            'status' => '1',
        ])->assertSessionHasErrors([
            'supplier_id',
            'unit_id',
            'category_id',
            'quantity',
        ]);

        $this->assertDatabaseMissing('products', ['name' => 'Invalid Product']);
    }
}
