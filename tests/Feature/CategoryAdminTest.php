<?php

namespace Tests\Feature;

use App\Models\KidsRegistration;
use App\Models\Registration;
use App\Models\WomenRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_women_and_kids_admin_show_the_registration_date_in_india_time(): void
    {
        $entry = [
            'full_name' => 'Test Player', 'is_player' => true, 'house_number' => '101', 'wing' => 'A',
            'contact_number' => '9999999999', 'email' => 'player@example.com', 'player_roles' => 'Batsman',
            'tshirt_size' => 'M', 'jersey_number' => '7', 'jersey_name' => 'TEST', 'agreement' => true,
            'additional_jerseys' => [], 'additional_jersey_quantity' => 0, 'food_coupon_quantity' => 1,
            'registration_fee' => 600, 'total_amount' => 600, 'payment_method' => 'cash', 'payment' => 'Pending',
        ];
        $women = WomenRegistration::create($entry + ['customer_code' => 'VSW0001', 'is_owner' => false, 'is_sponsor' => false]);
        $kid = KidsRegistration::create($entry + ['customer_code' => 'VSK0001', 'age' => 9, 'gender' => 'Boy', 'guardian_name' => 'Parent']);

        foreach (['women' => $women, 'kids' => $kid] as $category => $registration) {
            $registration->forceFill(['created_at' => '2026-12-19 20:00:00'])->save(); // UTC: already 20 Dec in India

            $html = $this->get("/vshpl/admin/{$category}")->assertOk()->assertSee('Registered On')->getContent();
            $this->assertMatchesRegularExpression('/data-order="1797710400">\s*20 Dec 2026<\/td>/', $html);
            $this->assertStringContainsString('20 Dec 2026, 01:30 AM', html_entity_decode($html)); // details popup
            $this->assertCsvDate("/vshpl/admin/{$category}/export");
        }
    }

    public function test_men_export_has_the_registration_date_in_india_time(): void
    {
        $player = Registration::create([
            'customer_code' => 'VSH0001', 'full_name' => 'Test Player', 'house_number' => '101', 'wing' => 'A',
            'contact_number' => '9999999999', 'email' => 'player@example.com', 'team_category' => 'Men',
            'player_roles' => 'Batsman', 'tshirt_size' => 'M', 'agreement' => 1, 'payment' => 'Pending', 'payment_method' => 'cash',
        ]);
        $player->forceFill(['created_at' => '2026-12-19 20:00:00'])->save();

        $this->assertCsvDate('/vshpl/admin/export');
    }

    private function assertCsvDate(string $url): void
    {
        $lines = explode("\n", trim($this->get($url)->assertOk()->streamedContent()));
        $row = array_combine(str_getcsv($lines[0]), str_getcsv($lines[1])); // fails if a column is missing
        $this->assertSame('20 Dec 2026', $row['Registered On']);
    }
}
