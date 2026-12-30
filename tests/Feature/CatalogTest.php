<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Rental;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_show_equipment_with_valid_photo_fallbacks(): void
    {
        Storage::fake('public');
        $item = Item::factory()->create(['name' => 'Tenda Rinjani', 'image' => 'missing.jpg']);

        $this->get(route('home'))->assertOk()->assertSee('Sewa gampang,')->assertSee('Tenda Rinjani');
        $this->get(route('catalog.show', $item))->assertOk()
            ->assertSee('Tenda Rinjani')
            ->assertSee('images/item-placeholder.jpg')
            ->assertSee('Ketersediaan per tanggal');
    }

    public function test_catalog_uses_product_photo_when_no_uploaded_photo_exists(): void
    {
        Storage::fake('public');
        $item = Item::factory()->create(['name' => 'Bantal Tiup', 'image' => 'missing.jpg']);

        $this->get(route('catalog.index'))->assertOk()
            ->assertSee('images/products/bantal-tiup.jpg');
        $this->get(route('catalog.show', $item))->assertOk()
            ->assertDontSee('Foto ilustrasi');
    }

    public function test_item_detail_shows_only_available_specifications(): void
    {
        $item = Item::factory()->create([
            'capacity' => '2 orang',
            'weight' => '1,8 kg',
            'dimensions' => null,
        ]);

        $this->get(route('catalog.show', $item))->assertOk()
            ->assertSee('Kapasitas')->assertSee('2 orang')
            ->assertSee('Berat')->assertSee('1,8 kg')
            ->assertDontSee('Dimensi');
    }

    public function test_catalog_reviews_are_paginated_and_can_be_sorted_by_rating(): void
    {
        $item = Item::factory()->create();
        $user = User::factory()->create();

        foreach (range(1, 12) as $index) {
            $rental = Rental::factory()->for($user)->create(['status' => 'returned']);
            $rental->items()->attach($item, ['qty' => 1, 'price_per_day' => 25000, 'subtotal' => 25000]);
            $rental->reviews()->create([
                'item_id' => $item->id,
                'rating' => $index === 1 ? 1 : 5,
                'comment' => 'Review '.$index.':',
            ]);
        }

        $this->get(route('catalog.show', $item))->assertOk()
            ->assertSee('Review 12:')
            ->assertDontSee('Review 1:')
            ->assertSee('reviews_page=2', false);

        $this->get(route('catalog.show', [$item, 'review_sort' => 'rating_low']))->assertOk()
            ->assertSee('Review 1:')
            ->assertSee('review_sort=rating_low', false);
    }

    public function test_catalog_cards_do_not_show_the_illustration_badge(): void
    {
        Item::factory()->create(['name' => 'Bantal Tiup']);

        $this->get(route('catalog.index'))->assertOk()
            ->assertDontSee('Foto ilustrasi');
    }

    public function test_uploaded_photo_takes_precedence_over_product_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('bantal-tiup.jpg', 'photo');
        $item = Item::factory()->create(['name' => 'Bantal Tiup', 'image' => 'bantal-tiup.jpg']);

        $this->get(route('catalog.show', $item))->assertOk()
            ->assertSee('/storage/bantal-tiup.jpg');
    }

    public function test_search_and_category_filters_are_combined_and_retained_in_pagination(): void
    {
        $category = Category::factory()->create(['slug' => 'tenda']);
        Item::factory()->count(13)->for($category)->sequence(fn ($sequence) => ['name' => 'Tenda '.$sequence->index])->create();
        Item::factory()->create(['name' => 'Tenda kategori lain']);
        Item::factory()->for($category)->create(['name' => 'Matras']);

        $this->get(route('catalog.index', ['q' => 'Tenda', 'category' => 'tenda']))
            ->assertOk()->assertDontSee('Tenda kategori lain')->assertDontSee('Matras')
            ->assertViewHas('items', fn ($items): bool => $items->total() === 13 && $items->count() === 12)
            ->assertSee('category=tenda', false)->assertSee('page=2', false);
    }

    public function test_catalog_counts_only_current_reservations_in_available_stock(): void
    {
        $this->freezeTime();
        $item = Item::factory()->create(['stock' => 6]);
        $rental = Rental::factory()->create(['start_date' => today(), 'end_date' => today()->addDay(), 'status' => 'approved']);
        $rental->items()->attach($item, ['qty' => 2, 'price_per_day' => 25000, 'subtotal' => 100000]);
        $future = Rental::factory()->create(['start_date' => today()->addDays(10), 'end_date' => today()->addDays(12), 'status' => 'approved']);
        $future->items()->attach($item, ['qty' => 3, 'price_per_day' => 25000, 'subtotal' => 225000]);

        $this->get(route('catalog.index'))->assertOk()
            ->assertViewHas('items', fn ($items): bool => $items->first()->available_stock === 4);
    }

    public function test_public_availability_calendar_returns_daily_stock_for_the_requested_month(): void
    {
        $item = Item::factory()->create(['stock' => 5]);
        $approvedRental = Rental::factory()->create([
            'start_date' => '2026-05-02',
            'end_date' => '2026-05-04',
            'status' => 'approved',
        ]);
        $approvedRental->items()->attach($item, ['qty' => 2, 'price_per_day' => 25000, 'subtotal' => 150000]);
        $rentedRental = Rental::factory()->create([
            'start_date' => '2026-05-03',
            'end_date' => '2026-05-03',
            'status' => 'rented',
        ]);
        $rentedRental->items()->attach($item, ['qty' => 1, 'price_per_day' => 25000, 'subtotal' => 25000]);
        $pendingRental = Rental::factory()->create([
            'start_date' => '2026-05-04',
            'end_date' => '2026-05-05',
            'status' => 'pending',
        ]);
        $pendingRental->items()->attach($item, ['qty' => 1, 'price_per_day' => 25000, 'subtotal' => 50000]);
        $cancelledRental = Rental::factory()->create([
            'start_date' => '2026-05-02',
            'end_date' => '2026-05-03',
            'status' => 'cancelled',
        ]);
        $cancelledRental->items()->attach($item, ['qty' => 3, 'price_per_day' => 25000, 'subtotal' => 150000]);

        $this->getJson(route('catalog.availability', ['item' => $item, 'month' => '2026-05']))
            ->assertOk()
            ->assertJsonPath('month', '2026-05')
            ->assertJsonCount(31, 'days')
            ->assertJsonPath('days.0.date', '2026-05-01')
            ->assertJsonPath('days.0.available_stock', 5)
            ->assertJsonPath('days.1.date', '2026-05-02')
            ->assertJsonPath('days.1.available_stock', 3)
            ->assertJsonPath('days.2.available_stock', 2)
            ->assertJsonPath('days.3.available_stock', 2)
            ->assertJsonPath('days.4.available_stock', 4);
    }

    public function test_public_availability_calendar_rejects_invalid_months(): void
    {
        $item = Item::factory()->create();

        $this->getJson(route('catalog.availability', ['item' => $item, 'month' => '2026-13']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('month');
    }

    public function test_catalog_calculates_peak_availability_for_the_selected_date_range(): void
    {
        $this->freezeTime();
        $item = Item::factory()->create(['name' => 'Carrier rentang tanggal', 'stock' => 5]);
        $first = Rental::factory()->create([
            'start_date' => today()->addDay(),
            'end_date' => today()->addDays(2),
            'status' => 'approved',
        ]);
        $first->items()->attach($item, ['qty' => 2, 'price_per_day' => 25000, 'subtotal' => 100000]);
        $second = Rental::factory()->create([
            'start_date' => today()->addDays(3),
            'end_date' => today()->addDays(4),
            'status' => 'pending',
        ]);
        $second->items()->attach($item, ['qty' => 4, 'price_per_day' => 25000, 'subtotal' => 200000]);
        $cancelled = Rental::factory()->create([
            'start_date' => today()->addDay(),
            'end_date' => today()->addDays(4),
            'status' => 'cancelled',
        ]);
        $cancelled->items()->attach($item, ['qty' => 5, 'price_per_day' => 25000, 'subtotal' => 250000]);
        $reviewedRental = Rental::factory()->create(['status' => 'returned']);
        $reviewedRental->items()->attach($item, ['qty' => 1, 'price_per_day' => 25000, 'subtotal' => 25000]);
        $reviewedRental->reviews()->create([
            'item_id' => $item->id,
            'rating' => 5,
            'comment' => 'Ulasan tetap tampil untuk jadwal pilihan.',
        ]);

        $startDate = today()->addDay()->toDateString();
        $endDate = today()->addDays(4)->toDateString();

        $this->get(route('catalog.index', ['start_date' => $startDate, 'end_date' => $endDate]))
            ->assertOk()
            ->assertSee('1 unit tersedia pada tanggal pilihan')
            ->assertSee('★ 5.0')
            ->assertSee(route('catalog.show', array_merge([$item], ['start_date' => $startDate, 'end_date' => $endDate])))
            ->assertViewHas('items', fn ($items): bool => $items->first()->available_stock === 1);

        $this->seed(RoleSeeder::class);
        $renter = User::factory()->create();
        $renter->assignRole('penyewa');
        $detailUrl = route('catalog.show', [$item, 'start_date' => $startDate, 'end_date' => $endDate]);

        $this->actingAs($renter)->get($detailUrl)
            ->assertOk()
            ->assertSee('Sisa 1 unit untuk '.$startDate.' sampai '.$endDate)
            ->assertSee('Ulasan tetap tampil untuk jadwal pilihan.')
            ->assertSee('Ketersediaan per tanggal')
            ->assertSee(route('rentals.index', ['item' => $item->id, 'start_date' => $startDate, 'end_date' => $endDate]));

        $this->get(route('rentals.index', ['item' => $item->id, 'start_date' => $startDate, 'end_date' => $endDate]))
            ->assertOk()
            ->assertSee('value="'.$startDate.'"', false)
            ->assertSee('value="'.$endDate.'"', false);
    }

    public function test_catalog_requires_a_complete_valid_date_range_for_availability(): void
    {
        $this->freezeTime();

        $this->get(route('catalog.index', ['start_date' => today()->toDateString()]))
            ->assertSessionHasErrors('end_date');

        $this->get(route('catalog.index', [
            'start_date' => today()->addDays(2)->toDateString(),
            'end_date' => today()->addDay()->toDateString(),
        ]))->assertSessionHasErrors('end_date');
    }

    public function test_public_catalog_escapes_equipment_names(): void
    {
        Item::factory()->create(['name' => '<script>alert(1)</script>']);

        $this->get(route('catalog.index'))->assertOk()
            ->assertSee('<script>alert(1)</script>')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_each_role_dashboard_and_allowed_management_pages_render(): void
    {
        $this->seed(RoleSeeder::class);
        foreach (['superadmin' => ['users.index', 'categories.index', 'rentals.index', 'payments.index'], 'staf_gudang' => ['items.index', 'rentals.index'], 'kasir' => ['rentals.index', 'payments.index'], 'penyewa' => ['rentals.index', 'payments.index']] as $role => $routes) {
            $user = User::factory()->create();
            $user->assignRole($role);
            $this->actingAs($user)->get(route('dashboard.'.$role))->assertOk();
            foreach ($routes as $route) {
                $this->get(route($route))->assertOk();
            }
        }
    }
}
