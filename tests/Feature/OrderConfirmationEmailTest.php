<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmedMail;
use App\Mail\OrderDeliveredMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderConfirmationEmailTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(): Product
    {
        return Product::create([
            'slug' => 'ambers-roots-hair-oil',
            'title' => "Amber's Roots 100% Khalis Herbal Hair Oil",
            'category' => 'hair-oil',
            'category_name' => 'Hair Oil',
            'volume' => '200ml',
            'price' => 1450,
            'original_price' => 2000,
            'stock' => 25,
            'is_active' => true,
            'is_featured' => true,
        ]);
    }

    private function createUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role) . ' User',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => $role,
            'status' => 'active',
        ]);
    }

    private function createOrder(?string $email, string $status = 'Pending'): Order
    {
        return Order::create([
            'order_number' => 'AR-TEST-' . random_int(1000, 9999),
            'customer_name' => 'Ayesha Khan',
            'customer_phone' => '03001234567',
            'customer_email' => $email,
            'city' => 'Lahore',
            'shipping_address' => 'House 12, Street 5, Model Town',
            'payment_method' => 'COD',
            'subtotal' => 1450,
            'shipping_fee' => 0,
            'total' => 1450,
            'status' => $status,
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

    public function test_placing_order_with_email_sends_confirmation_mail(): void
    {
        Mail::fake();
        $product = $this->createProduct();

        $response = $this->postJson('/orders/place', [
            'customer_name' => 'Fatima Ali',
            'customer_phone' => '03001112233',
            'customer_email' => 'fatima@example.com',
            'shipping_address' => 'House 10, Gulberg III',
            'city' => 'Lahore',
            'items' => [
                [
                    'product_id' => $product->id,
                    'slug' => $product->slug,
                    'title' => $product->title,
                    'price' => 1450,
                    'qty' => 1,
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'email_sent' => true,
                'customer_email' => 'fatima@example.com',
            ]);

        Mail::assertSent(OrderConfirmedMail::class, function (OrderConfirmedMail $mail): bool {
            return $mail->hasTo('fatima@example.com');
        });
    }

    public function test_placing_order_without_email_sends_no_mail(): void
    {
        Mail::fake();
        $product = $this->createProduct();

        $response = $this->postJson('/orders/place', [
            'customer_name' => 'Usman Ahmed',
            'customer_phone' => '03004445566',
            'shipping_address' => 'Street 7, Clifton',
            'city' => 'Karachi',
            'items' => [
                [
                    'product_id' => $product->id,
                    'slug' => $product->slug,
                    'title' => $product->title,
                    'price' => 1450,
                    'qty' => 1,
                ],
            ],
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'email_sent' => false,
                'customer_email' => null,
            ]);

        Mail::assertNothingSent();
    }

    public function test_admin_marking_order_delivered_sends_delivery_email(): void
    {
        Mail::fake();
        $admin = $this->createUser('admin', 'admin@example.com');
        $order = $this->createOrder('customer@example.com', 'Shipped');

        $response = $this->actingAs($admin)->post("/admin/orders/{$order->id}/update", [
            'status' => 'Delivered',
            'courier_service' => 'TCS',
            'tracking_number' => 'TCS-998877',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Mail::assertSent(OrderDeliveredMail::class, function (OrderDeliveredMail $mail) use ($order): bool {
            return $mail->hasTo('customer@example.com') && $mail->order->id === $order->id;
        });
    }

    public function test_admin_updating_already_delivered_order_does_not_resend_email(): void
    {
        Mail::fake();
        $admin = $this->createUser('admin', 'admin2@example.com');
        $order = $this->createOrder('customer@example.com', 'Delivered');

        $response = $this->actingAs($admin)->post("/admin/orders/{$order->id}/update", [
            'status' => 'Delivered',
            'notes' => 'Updated internal note',
        ]);

        $response->assertRedirect();
        Mail::assertNotSent(OrderDeliveredMail::class);
    }

    public function test_employee_marking_order_delivered_sends_delivery_email(): void
    {
        Mail::fake();
        $employee = $this->createUser('employee', 'staff@example.com');
        $order = $this->createOrder('buyer@example.com', 'Processing');

        $response = $this->actingAs($employee)->post("/employee/orders/{$order->id}/update", [
            'status' => 'Delivered',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        Mail::assertSent(OrderDeliveredMail::class, function (OrderDeliveredMail $mail) use ($order): bool {
            return $mail->hasTo('buyer@example.com') && $mail->order->id === $order->id;
        });
    }
}
