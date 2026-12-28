<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CustomerCrudTest extends TestCase
{
    use RefreshDatabase;

    private array $customerPhotoPaths = [];

    protected function tearDown(): void
    {
        foreach ($this->customerPhotoPaths as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }

        parent::tearDown();
    }

    public function test_customer_can_be_created_updated_and_deleted_with_validated_resized_photos(): void
    {
        $email = 'customer-'.uniqid().'@example.test';
        $this->actingAs(User::factory()->create([
            'username' => 'customer-'.uniqid(),
        ]));

        $this->get(route('customer.add'))->assertOk();

        $this->post(route('customer.store'), [
            'name' => 'Customer Acceptance',
            'mobile_no' => '08123456789',
            'email' => $email,
            'address' => 'Test Address',
            'status' => '1',
            'customer_image' => UploadedFile::fake()->image('customer.png', 600, 300),
        ])->assertRedirect(route('customer.all'));

        $customer = Customer::where('email', $email)->firstOrFail();
        $firstPhoto = public_path('upload/customer_images/'.$customer->customer_image);
        $this->customerPhotoPaths[] = $firstPhoto;
        $this->assertSame([300, 150], array_slice(getimagesize($firstPhoto), 0, 2));

        $this->get(route('customer.edit', $customer->id))->assertOk();

        $this->post(route('customer.update'), [
            'id' => $customer->id,
            'name' => 'Customer Updated',
            'mobile_no' => '08123456789',
            'email' => $email,
            'address' => 'Updated Address',
            'status' => '0',
            'customer_image' => UploadedFile::fake()->image('customer-updated.png', 120, 240),
        ])->assertRedirect(route('customer.all'));

        $customer->refresh();
        $secondPhoto = public_path('upload/customer_images/'.$customer->customer_image);
        $this->customerPhotoPaths[] = $secondPhoto;
        $this->assertSame('Customer Updated', $customer->name);
        $this->assertSame(0, $customer->status);
        $this->assertSame([120, 240], array_slice(getimagesize($secondPhoto), 0, 2));
        $this->assertFileDoesNotExist($firstPhoto);

        $this->post(route('customer.store'), [
            'email' => 'invalid-'.uniqid().'@example.test',
            'status' => '1',
            'customer_image' => UploadedFile::fake()->create('document.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('customer_image');

        $this->delete(route('customer.delete', $customer->id))
            ->assertRedirect(route('customer.all'));

        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
        $this->assertFileDoesNotExist($secondPhoto);
    }
}