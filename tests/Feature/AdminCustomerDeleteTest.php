<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCustomerDeleteTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    private function createOrder(string $name, string $phone): Order
    {
        return Order::create([
            'order_number' => 'AR-CUST-' . random_int(1000, 99999),
            'customer_name' => $name,
            'customer_phone' => $phone,
            'city' => 'Lahore',
            'shipping_address' => 'Test Address',
            'payment_method' => 'COD',
            'subtotal' => 1450,
            'shipping_fee' => 0,
            'total' => 1450,
            'status' => 'Pending',
            'items' => [
                [
                    'title' => "Amber's Roots 100% Khalis Herbal Hair Oil",
                    'qty' => 1,
                    'price' => 1450,
                    'total' => 1450,
                ],
            ],
        ]);
    }

    public function test_admin_can_delete_customer_and_their_orders(): void
    {
        $admin = $this->createAdmin();
        $targetOrder1 = $this->createOrder('Waleed', '03314847523');
        $targetOrder2 = $this->createOrder('Waleed', '03314847523');
        $otherOrder = $this->createOrder('Ayesha', '03009998877');

        $response = $this->actingAs($admin)->delete('/admin/customers', [
            'customer_phone' => '03314847523',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('orders', ['id' => $targetOrder1->id]);
        $this->assertDatabaseMissing('orders', ['id' => $targetOrder2->id]);
        $this->assertDatabaseHas('orders', ['id' => $otherOrder->id]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'customer_deleted',
            'user_id' => $admin->id,
        ]);
    }

    public function test_deleting_nonexistent_customer_returns_error(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->delete('/admin/customers', [
            'customer_phone' => '03000000000',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_guest_cannot_delete_customer(): void
    {
        $order = $this->createOrder('Waleed', '03314847523');

        $response = $this->delete('/admin/customers', [
            'customer_phone' => '03314847523',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('orders', ['id' => $order->id]);
    }
}
