<?php

namespace Tests\Feature\Cafe;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Storage;

class OwnerMenuTest extends CafeTestCase
{
    private function orderMenu(Menu $menu): void
    {
        $order = Order::create([
            'order_number' => 'ORD-' . uniqid(), 'user_id' => $this->customer()->id,
            'serve_date' => '2026-11-27', 'subtotal' => $menu->price, 'tax' => 0, 'total' => $menu->price,
            'status' => 'pending', 'payment_status' => 'unpaid', 'payment_method' => 'cash',
        ]);
        OrderItem::create(['order_id' => $order->id, 'menu_id' => $menu->id, 'quantity' => 1, 'price' => $menu->price]);
    }

    public function test_owner_cannot_delete_menu_that_was_ordered(): void
    {
        $menu = $this->menu();
        $this->orderMenu($menu);
        $this->actingAs($this->owner());

        $this->delete("/owner/menu/{$menu->id}")->assertSessionHasErrors('menu');

        $this->assertModelExists($menu);
    }

    public function test_owner_can_delete_menu_that_was_never_ordered(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->owner());

        $this->delete("/owner/menu/{$menu->id}")->assertSessionHas('success');

        $this->assertModelMissing($menu);
    }

    public function test_owner_cannot_delete_category_containing_ordered_menu(): void
    {
        $category = $this->category();
        $menu = $this->menu(['category_id' => $category->id]);
        $this->orderMenu($menu);
        $this->actingAs($this->owner());

        $this->delete("/owner/category/{$category->id}")->assertSessionHasErrors('category');

        $this->assertModelExists($category);
        $this->assertModelExists($menu);
    }

    public function test_deleting_category_also_removes_its_menu_images(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('menu/foto.png', 'isi-gambar');

        $category = $this->category();
        $this->menu(['category_id' => $category->id, 'image' => '/storage/menu/foto.png']);
        $this->actingAs($this->owner());

        $this->delete("/owner/category/{$category->id}")->assertSessionHas('success');

        $this->assertModelMissing($category);
        $this->assertSame(0, Menu::count());
        Storage::disk('public')->assertMissing('menu/foto.png');
    }

    public function test_owner_can_deactivate_and_reactivate_menu(): void
    {
        $menu = $this->menu(['name' => 'Menu Rahasia']);
        $this->actingAs($this->owner());

        $shownToCustomer = fn () => $this->get('/menu')->viewData('menus')->contains('id', $menu->id);

        $this->patch("/owner/menu/{$menu->id}/toggle")->assertSessionHas('success');
        $this->assertFalse((bool) $menu->fresh()->is_active);
        $this->assertFalse($shownToCustomer());

        $this->patch("/owner/menu/{$menu->id}/toggle");
        $this->assertTrue((bool) $menu->fresh()->is_active);
        $this->assertTrue($shownToCustomer());
    }

    public function test_duplicate_category_name_shows_validation_error(): void
    {
        $this->category('Coffee');
        $this->actingAs($this->owner());

        $this->post('/owner/category', ['name' => 'Coffee'])->assertSessionHasErrors('name');

        $this->assertSame(1, Category::count());
    }
}
