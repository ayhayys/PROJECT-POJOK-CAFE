<?php

namespace Tests\Feature\Cafe;

use App\Models\Order;

class OrderStatusAndSoldOutTest extends CafeTestCase
{
    private function order(string $serveDate, string $status = 'pending'): Order
    {
        return Order::create([
            'order_number' => 'ORD-' . uniqid(), 'user_id' => $this->customer()->id,
            'serve_date' => $serveDate, 'subtotal' => 15000, 'tax' => 0, 'total' => 15000,
            'status' => $status, 'payment_status' => 'unpaid', 'payment_method' => 'cash',
        ]);
    }

    private function checkout(int $menuId, string $serveDate)
    {
        return $this->post('/checkout', [
            'cart_data' => json_encode([['id' => $menuId, 'qty' => 1]]),
            'serve_date' => $serveDate,
            'payment_method' => 'cash',
        ]);
    }

    public function test_pending_order_becomes_preparing_on_its_serve_date(): void
    {
        $today = $this->order('2026-11-26');
        $past = $this->order('2026-11-25');
        $future = $this->order('2026-11-27');
        $cancelled = $this->order('2026-11-26', 'cancelled');
        $ready = $this->order('2026-11-26', 'ready');

        $this->actingAs($this->cashier())->get('/cashier/pesanan?filter=tanggal_pesanan')->assertOk();

        $this->assertSame('preparing', $today->fresh()->status);
        $this->assertSame('preparing', $past->fresh()->status);
        $this->assertSame('pending', $future->fresh()->status);
        $this->assertSame('cancelled', $cancelled->fresh()->status);
        $this->assertSame('ready', $ready->fresh()->status);
    }

    public function test_customer_history_also_shows_preparing_on_serve_date(): void
    {
        $order = $this->order('2026-11-26');

        $this->actingAs($order->user)->get('/riwayat')->assertOk();

        $this->assertSame('preparing', $order->fresh()->status);
    }

    public function test_cashier_can_mark_menu_sold_out_for_today_and_undo(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->cashier());

        $this->post("/cashier/menu/{$menu->id}/sold-out")->assertSessionHas('success');
        $this->assertSame('2026-11-26', $menu->fresh()->sold_out_date->toDateString());
        $this->assertTrue($menu->fresh()->isSoldOutToday());

        $this->post("/cashier/menu/{$menu->id}/sold-out")->assertSessionHas('success');
        $this->assertNull($menu->fresh()->sold_out_date);
    }

    public function test_customer_cannot_order_sold_out_menu_for_today(): void
    {
        $menu = $this->menu();
        $menu->forceFill(['sold_out_date' => '2026-11-26'])->save();
        $this->actingAs($this->customer());

        $this->checkout($menu->id, '2026-11-26')->assertSessionHasErrors('error');

        $this->assertSame(0, Order::count());
    }

    public function test_sold_out_only_applies_to_that_day(): void
    {
        $menu = $this->menu();
        $menu->forceFill(['sold_out_date' => '2026-11-26'])->save();
        $this->actingAs($this->customer());

        $this->checkout($menu->id, '2026-11-27')->assertSessionHasNoErrors();
        $this->assertSame(1, Order::count());

        $menu->forceFill(['sold_out_date' => '2026-11-25'])->save();
        $this->assertFalse($menu->fresh()->isSoldOutToday());
    }

    public function test_sold_out_menu_shows_badge_on_customer_menu_page(): void
    {
        $menu = $this->menu(['name' => 'Menu Habis']);
        $menu->forceFill(['sold_out_date' => '2026-11-26'])->save();

        $this->get('/menu')->assertOk()->assertSee('Sold Out Hari Ini');
    }

    public function test_only_cashier_can_mark_sold_out(): void
    {
        $menu = $this->menu();

        $this->actingAs($this->customer())->post("/cashier/menu/{$menu->id}/sold-out")->assertForbidden();
        $this->actingAs($this->owner())->post("/cashier/menu/{$menu->id}/sold-out")->assertForbidden();

        $this->assertNull($menu->fresh()->sold_out_date);
    }
}
