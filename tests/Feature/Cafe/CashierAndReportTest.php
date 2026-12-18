<?php

namespace Tests\Feature\Cafe;

use App\Models\Order;
use Illuminate\Support\Carbon;

class CashierAndReportTest extends CafeTestCase
{
    private function order(array $attributes = []): Order
    {
        return Order::create(array_merge([
            'order_number' => 'ORD-' . uniqid(), 'user_id' => $this->customer()->id,
            'serve_date' => '2026-11-27', 'subtotal' => 15000, 'tax' => 0, 'total' => 15000,
            'status' => 'pending', 'payment_status' => 'unpaid', 'payment_method' => 'cash',
        ], $attributes));
    }

    public function test_cashier_can_confirm_and_cancel_payment(): void
    {
        $order = $this->order();
        $this->actingAs($this->cashier());

        $this->post("/cashier/pesanan/{$order->id}/pay")->assertSessionHas('success');
        $this->assertSame('paid', $order->fresh()->payment_status);

        $this->post("/cashier/pesanan/{$order->id}/unpay")->assertSessionHas('success');
        $this->assertSame('unpaid', $order->fresh()->payment_status);
    }

    public function test_cashier_can_cancel_an_order(): void
    {
        $order = $this->order();
        $this->actingAs($this->cashier());

        $this->post("/cashier/pesanan/{$order->id}/status", ['status' => 'cancelled'])->assertSessionHas('success');

        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_revenue_report_uses_wib_day_and_excludes_cancelled_orders(): void
    {
        $createdAt = Carbon::parse('2026-11-25 17:30:00', 'UTC');
        $this->order(['payment_status' => 'paid', 'total' => 15000])->forceFill(['created_at' => $createdAt])->save();
        $this->order(['payment_status' => 'paid', 'total' => 99000, 'status' => 'cancelled'])->forceFill(['created_at' => $createdAt])->save();
        $this->order(['payment_status' => 'paid', 'total' => 20000])->forceFill(['created_at' => Carbon::parse('2026-11-25 10:00:00', 'UTC')])->save();

        $this->actingAs($this->owner());

        $this->get('/owner/laporan-pemesanan?period=today')
            ->assertOk()
            ->assertViewHas('totalRevenue', 15000)
            ->assertViewHas('totalOrders', 1);

        $this->get('/owner/laporan-pemesanan?period=yesterday')
            ->assertViewHas('totalRevenue', 20000);

        $this->get('/owner/laporan-pemesanan?period=today')
            ->assertViewHas('chartData', fn ($data) => count($data) === 7
                && $data[6]['total'] === 15000.0
                && $data[5]['total'] === 20000.0
                && $data[0]['total'] === 0.0);
    }

    public function test_each_role_can_only_open_its_own_pages(): void
    {
        $this->actingAs($this->customer());
        $this->get('/owner/menu')->assertForbidden();
        $this->get('/cashier/reservasi')->assertForbidden();

        $this->actingAs($this->cashier());
        $this->get('/owner/menu')->assertForbidden();
        $this->post('/checkout')->assertForbidden();

        $this->actingAs($this->owner());
        $this->get('/cashier/reservasi')->assertForbidden();
        $this->get('/riwayat')->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/riwayat')->assertRedirect(route('login'));
        $this->get('/owner/menu')->assertRedirect(route('login'));
    }
}
