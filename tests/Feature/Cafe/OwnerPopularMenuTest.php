<?php

namespace Tests\Feature\Cafe;

use App\Models\Menu;

class OwnerPopularMenuTest extends CafeTestCase
{
    private function homeMenuIds(): array
    {
        return $this->get('/')->assertOk()->viewData('popularMenus')->pluck('id')->all();
    }

    public function test_owner_can_add_and_remove_menu_from_popular(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->owner());

        $this->patch("/owner/menu/{$menu->id}/popular")->assertSessionHas('success');
        $this->assertTrue($menu->fresh()->is_popular);

        $this->patch("/owner/menu/{$menu->id}/popular")->assertSessionHas('success');
        $this->assertFalse($menu->fresh()->is_popular);
    }

    public function test_home_shows_only_menus_chosen_as_popular(): void
    {
        $chosen = $this->menu(['name' => 'Pilihan']);
        $notChosen = $this->menu(['name' => 'Biasa']);
        $chosen->forceFill(['is_popular' => true])->save();

        $ids = $this->homeMenuIds();

        $this->assertSame([$chosen->id], $ids);
        $this->assertNotContains($notChosen->id, $ids);
    }

    public function test_home_falls_back_to_active_menus_when_none_is_popular(): void
    {
        $menus = collect(range(1, 5))->map(fn ($i) => $this->menu(['name' => "Menu $i"]));

        $this->assertSame($menus->take(Menu::MAX_POPULAR)->pluck('id')->all(), $this->homeMenuIds());
    }

    public function test_inactive_popular_menu_is_hidden_from_home(): void
    {
        $shown = $this->menu();
        $hidden = $this->menu(['is_active' => false]);
        $shown->forceFill(['is_popular' => true])->save();
        $hidden->forceFill(['is_popular' => true])->save();

        $this->assertSame([$shown->id], $this->homeMenuIds());
    }

    public function test_popular_menu_is_limited_to_maximum(): void
    {
        $category = $this->category();
        foreach (range(1, Menu::MAX_POPULAR) as $i) {
            $this->menu(['category_id' => $category->id, 'name' => "Populer $i"])->forceFill(['is_popular' => true])->save();
        }
        $extra = $this->menu(['category_id' => $category->id]);
        $this->actingAs($this->owner());

        $this->patch("/owner/menu/{$extra->id}/popular")->assertSessionHasErrors('menu');

        $this->assertFalse($extra->fresh()->is_popular);
    }

    public function test_inactive_menu_cannot_be_made_popular(): void
    {
        $menu = $this->menu(['is_active' => false]);
        $this->actingAs($this->owner());

        $this->patch("/owner/menu/{$menu->id}/popular")->assertSessionHasErrors('menu');

        $this->assertFalse($menu->fresh()->is_popular);
    }

    public function test_is_popular_cannot_be_set_through_menu_form(): void
    {
        $menu = $this->menu();
        $this->actingAs($this->owner());

        $this->put("/owner/menu/{$menu->id}", [
            'category_id' => $menu->category_id, 'name' => $menu->name, 'price' => 1000, 'is_popular' => 1,
        ]);

        $this->assertFalse($menu->fresh()->is_popular);
    }

    public function test_replacing_menu_photo_removes_old_showcase_image(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('menu/showcase/lama.png', 'png');
        $menu = $this->menu();
        $menu->forceFill(['showcase_image' => '/storage/menu/showcase/lama.png'])->save();
        $this->actingAs($this->owner());

        $this->put("/owner/menu/{$menu->id}", [
            'category_id' => $menu->category_id, 'name' => $menu->name, 'price' => 1000,
            'image' => \Illuminate\Http\UploadedFile::fake()->create('baru.jpg', 10, 'image/jpeg'),
        ])->assertSessionHasNoErrors();

        $this->assertNull($menu->fresh()->showcase_image);
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing('menu/showcase/lama.png');
    }

    public function test_only_owner_can_change_popular_menu(): void
    {
        $menu = $this->menu();

        $this->actingAs($this->cashier());
        $this->patch("/owner/menu/{$menu->id}/popular")->assertForbidden();

        $this->assertFalse($menu->fresh()->is_popular);
    }
}
