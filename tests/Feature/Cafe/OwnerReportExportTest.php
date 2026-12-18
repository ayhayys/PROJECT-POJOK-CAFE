<?php

namespace Tests\Feature\Cafe;

use App\Models\Order;
use App\Models\Reservation;
use OpenSpout\Reader\XLSX\Reader;

class OwnerReportExportTest extends CafeTestCase
{
    private function paidOrder(int $total, string $status = 'completed'): Order
    {
        return Order::create([
            'order_number' => 'ORD-' . uniqid(), 'user_id' => $this->customer()->id,
            'serve_date' => '2026-11-27', 'subtotal' => $total, 'tax' => 0, 'total' => $total,
            'status' => $status, 'payment_status' => 'paid', 'payment_method' => 'cash',
        ]);
    }

    private function excelValues(string $content): array
    {
        $path = tempnam(sys_get_temp_dir(), 'test_xlsx_');
        file_put_contents($path, $content);

        $reader = new Reader();
        $reader->open($path);
        $values = [];
        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                array_push($values, ...$row->toArray());
            }
        }
        $reader->close();
        unlink($path);

        return $values;
    }

    public function test_orders_report_can_be_downloaded_as_pdf(): void
    {
        $this->paidOrder(15000);
        $this->actingAs($this->owner());

        $response = $this->get('/owner/laporan-pemesanan/export/pdf?period=today');

        $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('attachment; filename="laporan-pemesanan-today-', $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_orders_report_excel_contains_only_paid_and_not_cancelled_orders(): void
    {
        $kept = $this->paidOrder(15000);
        $cancelled = $this->paidOrder(99000, 'cancelled');
        $this->actingAs($this->owner());

        $response = $this->get('/owner/laporan-pemesanan/export/excel?period=today');

        $response->assertOk()->assertDownload();
        $values = $this->excelValues(file_get_contents($response->getFile()->getPathname()));

        $this->assertContains('LAPORAN PEMESANAN', $values);
        $this->assertContains('Periode: Hari Ini (26 Nov 2026)', $values);
        $this->assertContains($kept->order_number, $values);
        $this->assertNotContains($cancelled->order_number, $values);
    }

    public function test_reservations_report_can_be_downloaded_as_pdf_and_excel(): void
    {
        $customer = $this->customer();
        $reservation = Reservation::create([
            'booking_code' => 'RES-EXPORT', 'user_id' => $customer->id, 'table_id' => $this->table(4)->id,
            'date' => '2026-11-28', 'time' => '17:00', 'pax' => 3, 'status' => 'confirmed',
        ]);
        $this->actingAs($this->owner());

        $this->get('/owner/laporan-reservasi/export/pdf?period=month')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $excel = $this->get('/owner/laporan-reservasi/export/excel?period=month');
        $excel->assertOk()->assertDownload();
        $values = $this->excelValues(file_get_contents($excel->getFile()->getPathname()));

        $this->assertContains('LAPORAN RESERVASI', $values);
        $this->assertContains($reservation->booking_code, $values);
        $this->assertContains('Dikonfirmasi', $values);
        $this->assertContains($customer->phone, $values);
    }

    public function test_only_owner_can_export_reports(): void
    {
        $this->actingAs($this->cashier());
        $this->get('/owner/laporan-pemesanan/export/pdf')->assertForbidden();

        $this->actingAs($this->customer());
        $this->get('/owner/laporan-reservasi/export/excel')->assertForbidden();
    }

    public function test_unknown_export_format_is_not_found(): void
    {
        $this->actingAs($this->owner());

        $this->get('/owner/laporan-pemesanan/export/docx')->assertNotFound();
    }
}
