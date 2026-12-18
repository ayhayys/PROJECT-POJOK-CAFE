<?php

namespace Tests\Feature\Cafe;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class QrisPaymentTest extends CafeTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
    }

    private function transferCheckout($customer, string $serveDate = '2026-11-27'): Order
    {
        $menu = $this->menu();
        $this->actingAs($customer)->post('/checkout', [
            'cart_data' => json_encode([['id' => $menu->id, 'qty' => 1]]),
            'serve_date' => $serveDate,
            'payment_method' => 'transfer',
        ]);

        return Order::latest('id')->firstOrFail();
    }

    private function proof(): UploadedFile
    {
        return UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg');
    }

    public function test_transfer_checkout_redirects_to_payment_page_with_60_minute_deadline(): void
    {
        $customer = $this->customer();
        $menu = $this->menu();

        $this->actingAs($customer)->post('/checkout', [
            'cart_data' => json_encode([['id' => $menu->id, 'qty' => 1]]),
            'serve_date' => '2026-11-27',
            'payment_method' => 'transfer',
        ])->assertRedirect(route('payment.show', Order::sole()));

        $order = Order::sole();
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertEquals(now()->addMinutes(60)->timestamp, $order->payment_due_at->timestamp);

        $this->get(route('payment.show', $order))->assertOk()->assertSee('qris-contoh.svg')->assertSee('Unggah Bukti Bayar');
    }

    public function test_cash_checkout_still_goes_to_history_without_deadline(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->customer())->post('/checkout', [
            'cart_data' => json_encode([['id' => $menu->id, 'qty' => 1]]),
            'serve_date' => '2026-11-27',
            'payment_method' => 'cash',
        ])->assertRedirect(route('history'));

        $this->assertNull(Order::sole()->payment_due_at);
    }

    public function test_customer_uploads_proof_and_order_awaits_verification(): void
    {
        $customer = $this->customer();
        $order = $this->transferCheckout($customer);

        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()])
            ->assertRedirect(route('history'));

        $order->refresh();
        $this->assertSame('awaiting_verification', $order->payment_status);
        Storage::disk('local')->assertExists($order->payment_proof);
        Storage::disk('public')->assertMissing($order->payment_proof);
    }

    public function test_proof_must_be_an_image_under_2mb(): void
    {
        $order = $this->transferCheckout($this->customer());

        $this->post(route('payment.proof.upload', $order), [
            'payment_proof' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('payment_proof');

        $this->post(route('payment.proof.upload', $order), [
            'payment_proof' => UploadedFile::fake()->create('besar.jpg', 3000, 'image/jpeg'),
        ])->assertSessionHasErrors('payment_proof');

        $this->assertSame('unpaid', $order->fresh()->payment_status);
    }

    public function test_other_customer_cannot_see_payment_page_or_proof(): void
    {
        $order = $this->transferCheckout($this->customer());
        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()]);

        $this->actingAs($this->customer());
        $this->get(route('payment.show', $order))->assertNotFound();
        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()])->assertNotFound();
        $this->get(route('payment.proof.show', $order))->assertForbidden();
    }

    public function test_owner_of_order_and_staff_can_view_proof(): void
    {
        $customer = $this->customer();
        $order = $this->transferCheckout($customer);
        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()]);

        $this->actingAs($customer)->get(route('payment.proof.show', $order))->assertOk();
        $this->actingAs($this->cashier())->get(route('payment.proof.show', $order))->assertOk();
        $this->actingAs($this->owner())->get(route('payment.proof.show', $order))->assertOk();
    }

    public function test_cashier_can_confirm_verified_payment(): void
    {
        $order = $this->transferCheckout($this->customer());
        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()]);

        $this->actingAs($this->cashier())->post("/cashier/pesanan/{$order->id}/pay")->assertSessionHas('success');

        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_cashier_can_reject_proof_and_customer_can_reupload(): void
    {
        $customer = $this->customer();
        $order = $this->transferCheckout($customer);
        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()]);
        $oldProof = $order->fresh()->payment_proof;

        $this->actingAs($this->cashier())
            ->post("/cashier/pesanan/{$order->id}/tolak-bukti", ['payment_rejection_note' => 'Nominal kurang'])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame('Nominal kurang', $order->payment_rejection_note);
        $this->assertNull($order->payment_proof);
        Storage::disk('local')->assertMissing($oldProof);

        $this->actingAs($customer)->get('/riwayat')->assertSee('Bukti ditolak: Nominal kurang')->assertSee('Unggah Ulang Bukti');
        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()]);
        $this->assertSame('awaiting_verification', $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->payment_rejection_note);
    }

    public function test_reject_requires_reason(): void
    {
        $order = $this->transferCheckout($this->customer());
        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()]);

        $this->actingAs($this->cashier())
            ->post("/cashier/pesanan/{$order->id}/tolak-bukti", ['payment_rejection_note' => ''])
            ->assertSessionHasErrors('payment_rejection_note');

        $this->assertSame('awaiting_verification', $order->fresh()->payment_status);
    }

    public function test_unpaid_transfer_is_cancelled_after_deadline(): void
    {
        $customer = $this->customer();
        $order = $this->transferCheckout($customer);

        $this->travel(61)->minutes();
        $this->actingAs($customer)->get('/riwayat')->assertOk();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()])
            ->assertSessionHasErrors('payment_proof');
    }

    public function test_proof_uploaded_in_time_is_not_cancelled_after_deadline(): void
    {
        $customer = $this->customer();
        $order = $this->transferCheckout($customer);
        $this->post(route('payment.proof.upload', $order), ['payment_proof' => $this->proof()]);

        $this->travel(2)->hours();
        $this->actingAs($customer)->get('/riwayat');

        $this->assertNotSame('cancelled', $order->fresh()->status);
    }

    public function test_unpaid_transfer_is_not_promoted_to_preparing_until_paid(): void
    {
        $customer = $this->customer();
        $order = $this->transferCheckout($customer, '2026-11-26');

        $this->actingAs($customer)->get('/riwayat');
        $this->assertSame('pending', $order->fresh()->status);

        $order->update(['payment_status' => 'paid']);
        $this->get('/riwayat');
        $this->assertSame('preparing', $order->fresh()->status);
    }

    public function test_owner_can_update_payment_settings_and_upload_qris(): void
    {
        $this->actingAs($this->owner())->put('/owner/pengaturan-pembayaran', [
            'qris_image' => UploadedFile::fake()->create('qris.png', 50, 'image/png'),
            'bank_name' => 'BRI',
            'bank_account_number' => '0987654321',
            'bank_account_name' => 'Pojok Cafe',
            'payment_timeout_minutes' => 30,
        ])->assertSessionHas('success');

        $this->assertSame('BRI', Setting::get('bank_name'));
        $this->assertSame(30, Setting::paymentTimeoutMinutes());
        $qris = Setting::get('qris_image');
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $qris));

        $order = $this->transferCheckout($this->customer());
        $this->assertEquals(now()->addMinutes(30)->timestamp, $order->payment_due_at->timestamp);
    }

    public function test_only_owner_can_open_payment_settings(): void
    {
        $this->actingAs($this->cashier())->get('/owner/pengaturan-pembayaran')->assertForbidden();
        $this->actingAs($this->customer())->get('/owner/pengaturan-pembayaran')->assertForbidden();
        $this->actingAs($this->owner())->get('/owner/pengaturan-pembayaran')->assertOk()->assertSee('QRIS CONTOH');
    }
}
