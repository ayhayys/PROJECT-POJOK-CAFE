<?php

namespace Tests\Feature\Cafe;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

abstract class CafeTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(Carbon::parse('2026-11-25 18:00:00', 'UTC'));
    }

    protected function customer(): User
    {
        return User::factory()->role('customer')->create();
    }

    protected function cashier(): User
    {
        return User::factory()->role('cashier')->create();
    }

    protected function owner(): User
    {
        return User::factory()->role('owner')->create();
    }

    protected function category(string $name = 'Food'): Category
    {
        return Category::create(['name' => $name]);
    }

    protected function menu(array $attributes = []): Menu
    {
        return Menu::create(array_merge([
            'category_id' => $attributes['category_id'] ?? $this->category('Kategori ' . uniqid())->id,
            'name' => 'Nasi Goreng',
            'price' => 17700,
            'is_active' => true,
        ], $attributes));
    }

    protected function table(int $capacity = 2): Table
    {
        return Table::forceCreate(['table_number' => (string) random_int(1, 999), 'capacity' => $capacity]);
    }
}
