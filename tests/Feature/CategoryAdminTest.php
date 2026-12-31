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

    public function test_women_and_kids_admin_show_the_date_in_india_time_and_export_photos(): void
    {
        $photo = 'uploads/profile_images/test-export-category.webp';
        imagewebp(imagecreatetruecolor(400, 200), public_path($photo));
        $this->beforeApplicationDestroyed(fn () => @unlink(public_path($photo)));
        $entry = [
            'full_name' => 'Test Player', 'is_player' => true, 'house_number' => '101', 'wing' => 'A',
            'contact_number' => '9999999999', 'email' => 'player@example.com', 'player_roles' => 'Batsman',
            'tshirt_size' => 'M', 'jersey_number' => '7', 'jersey_name' => 'TEST', 'agreement' => true,
            'profile_image' => $photo, 'additional_jerseys' => [['jersey_name' => 'EXTRA', 'jersey_number' => '9', 'jersey_size' => 'S']], 'additional_jersey_quantity' => 1, 'food_coupon_quantity' => 1,
            'registration_fee' => 600, 'total_amount' => 600, 'payment_method' => 'cash', 'payment' => 'Pending',
        ];
        $women = WomenRegistration::create($entry + ['customer_code' => 'VSW0001', 'is_owner' => false, 'is_sponsor' => false]);
        $kid = KidsRegistration::create($entry + ['customer_code' => 'VSK0001', 'age' => 9, 'gender' => 'Boy', 'guardian_name' => 'Parent']);

        foreach (['women' => $women, 'kids' => $kid] as $category => $registration) {
            $registration->forceFill(['created_at' => '2026-12-19 20:00:00'])->save(); // UTC: already 20 Dec in India

            $html = $this->get("/vshpl/admin/{$category}")->assertOk()->assertSee('Registered On')->getContent();
            $this->assertMatchesRegularExpression('/data-order="1797710400">\s*20 Dec 2026<\/td>/', $html);
            $this->assertStringContainsString('20 Dec 2026, 01:30 AM', html_entity_decode($html)); // details popup
            $this->assertStringContainsString('Export Excel', $html);
            $this->assertCategoryExport($category, $photo);
        }
    }

    public function test_men_export_is_an_excel_file_with_photos(): void
    {
        $folder = 'uploads/profile_images/';
        $photo = $folder . 'test-export-photo.png';
        $broken = $folder . 'test-export-drawing.svg';
        imagepng(imagecreatetruecolor(400, 200), public_path($photo));
        file_put_contents(public_path($broken), '<svg xmlns="http://www.w3.org/2000/svg"/>');
        $entry = [
            'house_number' => '101', 'wing' => 'A', 'contact_number' => '9999999999', 'team_category' => 'Men',
            'player_roles' => 'Batsman', 'tshirt_size' => 'M', 'agreement' => 1, 'payment' => 'Pending', 'payment_method' => 'cash',
        ];
        try {
            foreach ([['A & <B>' . chr(7), $photo], ['Second', null], ['Third', $broken], ['Fourth', $folder . 'gone.png']] as $i => [$name, $image]) {
                Registration::create($entry + ['customer_code' => "VSH000$i", 'full_name' => $name, 'email' => "p$i@example.com", 'profile_image' => $image, 'payment_screenshot' => $i ? null : 'uploads/x.png'])
                    ->forceFill(['created_at' => '2026-12-19 20:00:00'])->save(); // UTC: already 20 Dec in India
            }
            $response = $this->get('/vshpl/admin/export')->assertOk()->assertDownload('registrations.xlsx');
            $zip = new \ZipArchive;
            $this->assertTrue($zip->open($response->getFile()->getPathname()));
            for ($i = 0; $i < $zip->numFiles; $i++) {
                if (! str_ends_with($zip->getNameIndex($i), '.jpg')) {
                    $this->assertNotFalse(simplexml_load_string($zip->getFromIndex($i)), $zip->getNameIndex($i));
                }
            }

            $rows = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'))->sheetData->row;
            $row = fn (int $n) => array_map(fn ($cell) => (string) ($cell->v ?? '') . ($cell->is->t ?? ''), iterator_to_array($rows[$n]->c, false));
            $first = array_combine($row(0), $row(1)); // fails if a column is missing
            $this->assertSame(['VSH0000', '', 'A & <B>', '9999999999', asset('uploads/x.png')], [$first['Reservation Code'], $first['Photo'], $first['Full Name'], $first['Contact No'], $first['Payment Proof']]);
            $this->assertSame('20 Dec 2026', gmdate('d M Y', ((int) $first['Registered On'] - 25569) * 86400));
            $this->assertSame(['No photo', asset($broken), 'Photo file missing'], [$row(2)[1], $row(3)[1], $row(4)[1]]);

            [$width, $height] = getimagesizefromstring($zip->getFromName('xl/media/photo1.jpg'));
            $this->assertSame([270, 135], [$width, $height]);
            $this->assertFalse($zip->getFromName('xl/media/photo2.jpg'));
            $this->assertStringContainsString(asset($photo), $zip->getFromName('xl/drawings/_rels/drawing1.xml.rels'));
            $zip->close();
            unlink($response->getFile()->getPathname());
        } finally {
            unlink(public_path($photo));
            unlink(public_path($broken));
        }
    }

    public function test_men_export_works_without_registrations(): void
    {
        $file = $this->get('/vshpl/admin/export')->assertOk()->getFile()->getPathname();
        $this->assertGreaterThan(500, filesize($file));
        unlink($file);
    }

    private function assertCategoryExport(string $category, string $photo): void
    {
        $response = $this->get("/vshpl/admin/{$category}/export")->assertOk()->assertDownload("{$category}-registrations.xlsx");
        $zip = new \ZipArchive;
        $this->assertTrue($zip->open($response->getFile()->getPathname()));
        $rows = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'))->sheetData->row;
        $row = fn (int $n) => array_map(fn ($cell) => (string) ($cell->v ?? '') . ($cell->is->t ?? ''), iterator_to_array($rows[$n]->c, false));
        $entry = array_combine($row(0), $row(1)); // fails if a column is missing
        $this->assertSame(['Player', 'Test Player', 'EXTRA #9 (S)', '600', '20 Dec 2026'], [
            $entry['Type'], $entry['Full Name'], $entry['Additional Jerseys'], $entry['Total Amount'], gmdate('d M Y', ((int) $entry['Registered On'] - 25569) * 86400),
        ]);
        $this->assertSame($category === 'kids' ? 'Parent' : null, $entry['Parent / Guardian'] ?? null);
        $this->assertSame([270, 135], array_slice(getimagesizefromstring($zip->getFromName('xl/media/photo1.jpg')), 0, 2));
        $this->assertStringContainsString(asset($photo), $zip->getFromName('xl/drawings/_rels/drawing1.xml.rels'));
        $zip->close();
        unlink($response->getFile()->getPathname());
    }
}
