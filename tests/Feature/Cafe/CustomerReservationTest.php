<?php

namespace Tests\Feature\Cafe;

use App\Models\Reservation;

class CustomerReservationTest extends CafeTestCase
{
    private function reserve(int $tableId, int $pax, string $date = '2026-11-28')
    {
        return $this->post('/reservasi', [
            'date' => $date,
            'time' => '17:00',
            'pax' => $pax,
            'table_id' => $tableId,
        ]);
    }

    public function test_customer_can_reserve_a_table(): void
    {
        $table = $this->table(4);
        $this->actingAs($this->customer());

        $this->reserve($table->id, 3)
            ->assertRedirect(route('history'))
            ->assertSessionHas('success');

        $this->assertSame('pending', Reservation::sole()->status);
    }

    public function test_reservation_rejects_pax_over_table_capacity(): void
    {
        $table = $this->table(1);
        $this->actingAs($this->customer());

        $this->reserve($table->id, 6)->assertSessionHasErrors('pax');

        $this->assertSame(0, Reservation::count());
    }

    public function test_reservation_rejects_table_already_booked_at_same_time(): void
    {
        $table = $this->table(4);

        $this->actingAs($this->customer());
        $this->reserve($table->id, 2);

        $this->actingAs($this->customer());
        $this->reserve($table->id, 2)->assertSessionHasErrors('table_id');

        $this->assertSame(1, Reservation::count());
    }

    public function test_reservation_must_be_at_least_tomorrow_in_wib(): void
    {
        $table = $this->table(4);
        $this->actingAs($this->customer());

        $this->reserve($table->id, 2, '2026-11-26')->assertSessionHasErrors('date');
        $this->reserve($table->id, 2, '2026-11-27')->assertSessionHasNoErrors();
    }
}
