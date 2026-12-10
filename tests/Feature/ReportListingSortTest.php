<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportListingSortTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_listing_can_sort_by_name_and_keeps_search_and_category_filters()
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Dokumen']);
        $location = Location::create(['name' => 'Perpustakaan']);

        $this->createApprovedReport($user, $category, $location, 'Dompet Zulu', 1);
        $this->createApprovedReport($user, $category, $location, 'Dompet Alfa', 3);

        $this->get(route('beranda', [
            'sort' => 'nama_az',
            'q' => 'Dompet',
            'kategori' => 'Dokumen',
        ]))
            ->assertOk()
            ->assertSeeInOrder(['Dompet Alfa', 'Dompet Zulu'])
            ->assertSee('name="q" value="Dompet"', false)
            ->assertSee('name="kategori" value="Dokumen"', false)
            ->assertSee('value="nama_az" selected', false);
    }

    public function test_home_listing_can_sort_oldest_reports_first()
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Dokumen']);
        $location = Location::create(['name' => 'Perpustakaan']);

        $this->createApprovedReport($user, $category, $location, 'Laporan terbaru', 1);
        $this->createApprovedReport($user, $category, $location, 'Laporan terlama', 4);

        $this->get(route('beranda', ['sort' => 'terlama']))
            ->assertOk()
            ->assertSeeInOrder(['Laporan terlama', 'Laporan terbaru'])
            ->assertSee('value="terlama" selected', false);
    }

    private function createApprovedReport(User $user, Category $category, Location $location, string $name, int $daysOld): void
    {
        $report = Report::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'location_id' => $location->id,
            'type' => 'found',
            'item_name' => $name,
            'description' => 'Deskripsi '.$name,
            'event_date' => now()->subDays($daysOld)->toDateString(),
            'status' => 'approved',
        ]);

        $report->created_at = now()->subDays($daysOld);
        $report->save();
    }
}
