<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Order;
use App\Models\Reservation;
use Illuminate\Support\Facades\Storage;
use App\Support\ReportSpreadsheet;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public const RESERVATION_STATUS_LABELS = [
        'pending' => 'Menunggu',
        'confirmed' => 'Dikonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Batal',
    ];

    private const VALIDATION_MESSAGES = [
        'name.required' => 'Nama wajib diisi.',
        'name.unique' => 'Nama kategori ":input" sudah ada. Gunakan nama lain.',
        'name.max' => 'Nama maksimal 255 karakter.',
        'category_id.required' => 'Kategori wajib dipilih.',
        'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
        'price.required' => 'Harga wajib diisi.',
        'price.numeric' => 'Harga harus berupa angka.',
        'price.min' => 'Harga tidak boleh negatif.',
        'image.image' => 'File yang diunggah harus berupa gambar.',
        'image.mimes' => 'Gambar harus berformat JPG, JPEG, atau PNG.',
        'image.max' => 'Ukuran gambar maksimal 2 MB.',
        'image.uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
    ];

    public function menuIndex()
    {
        $categories = Category::withCount('menus')->get();
        $menus = Menu::with('category')->latest()->get();
        return view('owner.menu', compact('categories', 'menus'));
    }

    public function categoryStore(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:categories,name'], self::VALIDATION_MESSAGES);
        Category::create(['name' => $request->name]);
        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function categoryUpdate(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255|unique:categories,name,' . $id], self::VALIDATION_MESSAGES);
        $category = Category::findOrFail($id);
        $category->update(['name' => $request->name]);
        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    public function categoryDestroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->menus()->whereHas('orderItems')->exists()) {
            return back()->withErrors(['category' => 'Kategori "' . $category->name . '" tidak bisa dihapus karena berisi menu yang sudah pernah dipesan. Nonaktifkan menu-menu tersebut, atau pindahkan ke kategori lain lebih dulu.']);
        }

        $imagePaths = $category->menus()->get(['image', 'showcase_image'])
            ->flatMap(fn ($menu) => [$menu->image, $menu->showcase_image])
            ->all();

        $category->delete();

        foreach ($imagePaths as $image) {
            $this->deleteStoredImage($image);
        }
        return back()->with('success', 'Kategori berhasil dihapus permanen!');
    }

    public function menuStore(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], self::VALIDATION_MESSAGES);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        Menu::create($data);
        return back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function menuUpdate(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], self::VALIDATION_MESSAGES);

        $menu = Menu::findOrFail($id);
        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($menu->image);
            $imagePath = $request->file('image')->store('menu', 'public');
            $data['image'] = '/storage/' . $imagePath;

            $this->deleteStoredImage($menu->showcase_image);
            $menu->forceFill(['showcase_image' => null]);
        }

        $menu->update($data);
        return back()->with('success', 'Menu berhasil diperbarui!');
    }

    public function menuToggle($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update(['is_active' => !$menu->is_active]);

        $message = $menu->is_active
            ? 'Menu "' . $menu->name . '" diaktifkan dan kembali tampil untuk customer.'
            : 'Menu "' . $menu->name . '" dinonaktifkan dan disembunyikan dari customer.';

        return back()->with('success', $message);
    }

    public function menuTogglePopular($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->is_popular) {
            $menu->forceFill(['is_popular' => false])->save();

            return back()->with('success', 'Menu "' . $menu->name . '" dihapus dari Menu Populer.');
        }

        if (!$menu->is_active) {
            return back()->withErrors(['menu' => 'Menu "' . $menu->name . '" sedang nonaktif. Aktifkan dulu sebelum dijadikan Menu Populer.']);
        }

        if (Menu::where('is_popular', true)->count() >= Menu::MAX_POPULAR) {
            return back()->withErrors(['menu' => 'Menu Populer sudah berisi ' . Menu::MAX_POPULAR . ' menu (batas maksimal). Hapus salah satu dari Menu Populer lebih dulu.']);
        }

        $menu->forceFill(['is_popular' => true])->save();

        return back()->with('success', 'Menu "' . $menu->name . '" ditambahkan ke Menu Populer dan tampil di beranda.');
    }

    public function menuDestroy($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->orderItems()->exists()) {
            return back()->withErrors(['menu' => 'Menu "' . $menu->name . '" tidak bisa dihapus karena sudah pernah dipesan. Gunakan tombol "Nonaktifkan" untuk menyembunyikannya dari customer.']);
        }

        $this->deleteStoredImage($menu->image);
        $this->deleteStoredImage($menu->showcase_image);

        $menu->delete(); 
        return back()->with('success', 'Menu berhasil dihapus!');
    }

    public function reportOrders(Request $request)
    {
        $period = $request->get('period', 'today');

        $data = $this->ordersReportData($period);

        $chartStart = now(self::TIMEZONE)->subDays(6)->startOfDay();
        $chartEnd = now(self::TIMEZONE)->endOfDay();

        $dailyTotals = Order::where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$this->toStorageTime($chartStart), $this->toStorageTime($chartEnd)])
            ->get(['created_at', 'total'])
            ->groupBy(fn ($order) => $order->created_at->copy()->setTimezone(self::TIMEZONE)->toDateString())
            ->map(fn ($dayOrders) => $dayOrders->sum('total'));

        $chartData = [];
        for ($day = $chartStart->copy(); $day->lte($chartEnd); $day->addDay()) {
            $chartData[] = [
                'date' => $day->translatedFormat('d M'),
                'total' => (float) ($dailyTotals[$day->toDateString()] ?? 0),
            ];
        }

        return view('owner.reports.orders', $data + compact('chartData', 'period'));
    }

    public function exportOrders(Request $request, string $format)
    {
        $period = $request->get('period', 'today');
        $data = $this->ordersReportData($period);
        $periodLabel = $this->periodLabel($period);
        $printedAt = now(self::TIMEZONE);
        $filename = 'laporan-pemesanan-' . $period . '-' . $printedAt->format('Ymd-His');

        if ($format === 'pdf') {
            return $this->downloadPdf('owner.reports.pdf.orders', $data + compact('periodLabel', 'printedAt'), $filename);
        }

        $rows = $data['orders']->values()->map(fn ($order, $i) => [
            $i + 1,
            $order->order_number,
            $order->created_at->copy()->setTimezone(self::TIMEZONE)->format('d/m/Y H:i'),
            $order->user->name ?? 'Guest',
            Carbon::parse($order->serve_date)->format('d/m/Y'),
            $order->orderItems->map(fn ($item) => ($item->menu->name ?? 'Menu Dihapus') . ' x' . $item->quantity)->implode(', '),
            $order->payment_method === 'transfer' ? 'Transfer' : 'Cash',
            (float) $order->total,
        ])->all();

        return (new ReportSpreadsheet(
            title: 'LAPORAN PEMESANAN',
            periodLabel: $periodLabel,
            printedAt: $printedAt,
            summary: [
                ['Total Pendapatan', (float) $data['totalRevenue'], true],
                ['Jumlah Transaksi', $data['totalOrders'], false],
                ['Rata-rata Nilai Pesanan', round($data['avgOrderValue']), true],
            ],
            headers: ['No', 'No. Pesanan', 'Waktu Dibuat (WIB)', 'Customer', 'Tgl Dihidangkan', 'Rincian Item', 'Metode Bayar', 'Total (Rp)'],
            columnWidths: [6, 22, 20, 22, 16, 45, 14, 16],
            rows: $rows,
            moneyColumns: [7],
            totalRow: ['TOTAL PENDAPATAN', (float) $data['totalRevenue']],
            note: 'Hanya pesanan yang sudah Lunas dan tidak dibatalkan.',
        ))->download($filename . '.xlsx');
    }

    public function reportReservations(Request $request)
    {
        $period = $request->get('period', 'today');

        $data = $this->reservationsReportData($period);

        return view('owner.reports.reservations', $data + compact('period'));
    }

    public function exportReservations(Request $request, string $format)
    {
        $period = $request->get('period', 'today');
        $data = $this->reservationsReportData($period);
        $periodLabel = $this->periodLabel($period);
        $printedAt = now(self::TIMEZONE);
        $filename = 'laporan-reservasi-' . $period . '-' . $printedAt->format('Ymd-His');

        if ($format === 'pdf') {
            return $this->downloadPdf('owner.reports.pdf.reservations', $data + compact('periodLabel', 'printedAt'), $filename, 'landscape');
        }

        $rows = $data['reservations']->values()->map(fn ($res, $i) => [
            $i + 1,
            $res->booking_code,
            $res->user->name ?? 'Guest',
            $res->user->phone ?? '-',
            'Meja ' . ($res->table->table_number ?? '-'),
            Carbon::parse($res->date)->format('d/m/Y'),
            Carbon::parse($res->time)->format('H:i'),
            (int) $res->pax,
            self::RESERVATION_STATUS_LABELS[$res->status] ?? ucfirst($res->status),
            $res->notes ?? '-',
        ])->all();

        return (new ReportSpreadsheet(
            title: 'LAPORAN RESERVASI',
            periodLabel: $periodLabel,
            printedAt: $printedAt,
            summary: [
                ['Total Reservasi', $data['totalReservations'], false],
                ['Total Tamu (Orang)', (int) $data['totalPax'], false],
                ['Reservasi Selesai', $data['completedReservations'], false],
                ['Tingkat Batal', number_format($data['noShowRate'], 1, ',', '.') . '%', false],
            ],
            headers: ['No', 'Kode Booking', 'Customer', 'No. HP', 'Meja', 'Tanggal', 'Jam (WIB)', 'Jumlah Tamu', 'Status', 'Catatan'],
            columnWidths: [6, 22, 22, 16, 10, 13, 11, 13, 14, 35],
            rows: $rows,
            moneyColumns: [],
            totalRow: null,
            note: 'Berdasarkan tanggal kedatangan reservasi.',
        ))->download($filename . '.xlsx');
    }

    private function ordersReportData(string $period): array
    {
        $query = Order::with(['user', 'orderItems.menu'])
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled');

        if ($range = $this->periodRange($period)) {
            $query->whereBetween('created_at', [$this->toStorageTime($range[0]), $this->toStorageTime($range[1])]);
        }

        $orders = $query->latest()->get();

        $totalRevenue = $orders->sum('total');
        $totalOrders = $orders->count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        return compact('orders', 'totalRevenue', 'totalOrders', 'avgOrderValue');
    }

    private function reservationsReportData(string $period): array
    {
        $query = Reservation::query();

        if ($range = $this->periodRange($period)) {
            $query->whereBetween('date', [$range[0]->toDateString(), $range[1]->toDateString()]);
        }

        $reservations = $query->with('table', 'user')->latest('date')->get();

        $totalReservations = $reservations->count();
        $totalPax = $reservations->sum('pax');
        $completedReservations = $reservations->where('status', 'completed')->count();
        $noShowRate = $totalReservations > 0 ? ($reservations->where('status', 'cancelled')->count() / $totalReservations) * 100 : 0;

        return compact('reservations', 'totalReservations', 'totalPax', 'completedReservations', 'noShowRate');
    }

    private function periodLabel(string $period): string
    {
        $names = ['today' => 'Hari Ini', 'yesterday' => 'Kemarin', 'week' => 'Minggu Ini', 'month' => 'Bulan Ini'];
        $range = $this->periodRange($period);

        if (!$range) {
            return 'Semua Data';
        }

        $dates = $range[0]->isSameDay($range[1])
            ? $range[0]->format('d M Y')
            : $range[0]->format('d M Y') . ' - ' . $range[1]->format('d M Y');

        return $names[$period] . ' (' . $dates . ')';
    }

    private function downloadPdf(string $view, array $data, string $filename, string $orientation = 'portrait')
    {
        $pdf = Pdf::loadView($view, $data)
            ->setPaper('a4', $orientation)
            ->setOption('isFontSubsettingEnabled', true);

        $dompdf = $pdf->getDomPDF();
        $dompdf->render();
        $canvas = $dompdf->getCanvas();
        $metrics = $dompdf->getFontMetrics();
        $font = $metrics->getFont('DejaVu Sans');

        $text = 'Halaman {PAGE_NUM} dari {PAGE_COUNT}';
        $width = $metrics->getTextWidth('Halaman 9 dari 9', $font, 7.5);
        $canvas->page_text($canvas->get_width() - 39.7 - $width, $canvas->get_height() - 35, $text, $font, 7.5, [0.61, 0.64, 0.69]);

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.pdf"',
        ]);
    }

    private function periodRange(string $period): ?array
    {
        $now = now(self::TIMEZONE);

        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'yesterday' => [$now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay()],
            'week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            'month' => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            default => null,
        };
    }

    private function deleteStoredImage(?string $image): void
    {
        if ($image && str_starts_with($image, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $image));
        }
    }

    private function toStorageTime(Carbon $time): Carbon
    {
        return $time->copy()->setTimezone(config('app.timezone'));
    }
}