<?php

namespace Tests\Feature;

use App\Models\Plot;
use App\Models\User;
use Database\Seeders\PlotSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlotTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_dashboard_renders_with_plots_and_kpis(): void
    {
        $this->seed(PlotSeeder::class);

        $response = $this->actingAs($this->admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Master Site Layout Map');
        $response->assertSee('Total Plots');
        $response->assertSee('Available');
        $response->assertSee('Booked');
        $response->assertSee('Sold');
        $response->assertSee('/images/layout.jpeg');
    }

    public function test_plots_index_renders_with_search_and_filter(): void
    {
        $this->seed(PlotSeeder::class);

        $response = $this->actingAs($this->admin)->get('/plots');

        $response->assertStatus(200);
        $response->assertSee('Plots Directory');
        $response->assertSee('Plot #66');

        // Test search
        $searchResponse = $this->actingAs($this->admin)->get('/plots?search=66');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Plot #66');

        // Test filter by status
        $filterResponse = $this->actingAs($this->admin)->get('/plots?status=booked');
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Booked');
    }

    public function test_plot_detail_page_renders_with_correct_data(): void
    {
        $plot = Plot::create([
            'plot_no' => '66',
            'phase' => 'Phase-1',
            'area_sqft' => 1200.00,
            'price' => 2400000.00,
            'status' => 'available',
            'map_coords' => ['type' => 'polygon', 'points_str' => '10,10 20,20 30,30'],
        ]);

        $response = $this->actingAs($this->admin)->get('/plots/66');

        $response->assertStatus(200);
        $response->assertSee('Plot #66');
        $response->assertSee('Phase-1');
        $response->assertSee('1,200.00 sq.ft');
        $response->assertSee('133.33 sq.yd'); // 1200 / 9 = 133.33
        $response->assertSee('₹ 24,00,000'); // Indian formatting
        $response->assertSee('Available');
        $response->assertSee('Back to Layout');
        $response->assertSee('Edit Plot');
    }

    public function test_non_existent_plot_returns_404(): void
    {
        $response = $this->actingAs($this->admin)->get('/plots/NON_EXISTENT_9999');

        $response->assertStatus(404);
        $response->assertSee('Plot Not Found');
    }

    public function test_admin_can_update_plot_details(): void
    {
        $plot = Plot::create([
            'plot_no' => '42',
            'phase' => 'Phase-1',
            'area_sqft' => 1200.00,
            'price' => 2400000.00,
            'status' => 'available',
        ]);

        $response = $this->actingAs($this->admin)->put("/plots/{$plot->plot_no}", [
            'phase' => 'Phase-1',
            'area_sqft' => 1250.00,
            'price' => 2500000.00,
            'status' => 'booked',
            'buyer_name' => 'Kavita Mehta',
            'address' => '77 Lake View, Bhopal',
            'booking_date' => '2026-03-01',
            'notes' => 'Token advance ₹ 1,00,000 cleared.',
        ]);

        $response->assertRedirect("/plots/{$plot->plot_no}");

        $plot->refresh();
        $this->assertEquals('booked', $plot->status);
        $this->assertEquals('Kavita Mehta', $plot->buyer_name);
        $this->assertEquals(2500000.00, (float) $plot->price);
    }

    public function test_admin_can_quickly_update_status(): void
    {
        $plot = Plot::create([
            'plot_no' => '10',
            'phase' => 'Phase-3',
            'area_sqft' => 1000.00,
            'price' => 2000000.00,
            'status' => 'available',
        ]);

        $response = $this->actingAs($this->admin)->patch("/plots/{$plot->plot_no}/status", [
            'status' => 'booked',
        ]);

        $response->assertRedirect("/plots/{$plot->plot_no}");

        $plot->refresh();
        $this->assertEquals('booked', $plot->status);
        $this->assertNotNull($plot->booking_date);
    }
}

