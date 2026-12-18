<?php

namespace Tests\Feature\Cafe;

use App\Models\Order;
use App\Models\Reservation;

class CustomerCheckoutTest extends CafeTestCase
{
    private function checkout(array $cart, string $serveDate = '2026-11-27')
    {
        return $this->post('/checkout', [
            'cart_data' => json_encode($cart),
            'serve_date' => $serveDate,
            'payment_method' => 'cash',
        ]);
    }

    public function test_checkout_uses_menu_price_from_database_not_from_browser(): void
    {
        $menu = $this->menu(['price' => 17700]);
        $this->actingAs($this->customer());

        $this->checkout([['id' => $menu->id, 'name' => $menu->name, 'price' => 1, 'qty' => 2]])
            ->assertRedirect(route('history'))
            ->assertSessionHas('success');

        $order = Order::with('orderItems')->sole();
        $this->assertEquals(35400, $order->total);
        $this->assertEquals(17700, $order->orderItems->sole()->price);
    }

    public function test_checkout_rejects_inactive_menu(): void
    {
        $menu = $this->menu(['is_active' => false]);
        $this->actingAs($this->customer());

        $this->checkout([['id' => $menu->id, 'qty' => 1]])->assertSessionHasErrors('error');

        $this->assertSame(0, Order::count());
    }

    public function test_checkout_rejects_invalid_quantity(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->customer());

        $this->checkout([['id' => $menu->id, 'qty' => -3]])->assertSessionHasErrors('error');

        $this->assertSame(0, Order::count());
    }

    public function test_serve_date_minimum_is_today_in_wib(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->customer());

        $this->checkout([['id' => $menu->id, 'qty' => 1]], '2026-11-25')->assertSessionHasErrors('serve_date');
        $this->checkout([['id' => $menu->id, 'qty' => 1]], '2026-11-26')->assertSessionHasNoErrors();
    }

    public function test_order_links_only_to_active_reservation_on_the_same_date(): void
    {
        $menu = $this->menu();
        $customer = $this->customer();
        $table = $this->table();

        $sameDay = Reservation::create([
            'booking_code' => 'RES-A', 'user_id' => $customer->id, 'table_id' => $table->id,
            'date' => '2026-11-28', 'time' => '17:00', 'pax' => 2, 'status' => 'pending',
        ]);
        Reservation::create([
            'booking_code' => 'RES-B', 'user_id' => $customer->id, 'table_id' => $table->id,
            'date' => '2026-11-29', 'time' => '17:00', 'pax' => 2, 'status' => 'confirmed',
        ]);

        $this->actingAs($customer);

        $this->checkout([['id' => $menu->id, 'qty' => 1]], '2026-11-28');
        $this->checkout([['id' => $menu->id, 'qty' => 1]], '2026-11-30');

        $this->assertSame($sameDay->id, Order::where('serve_date', '2026-11-28')->value('reservation_id'));
        $this->assertNull(Order::where('serve_date', '2026-11-30')->value('reservation_id'));
    }
}
