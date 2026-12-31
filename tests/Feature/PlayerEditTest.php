<?php

namespace Tests\Feature;

use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PlayerEditTest extends TestCase
{
    use RefreshDatabase;

    private function player(array $overrides = []): Registration
    {
        return Registration::create(array_merge([
            'customer_code' => 'VSH0001', 'full_name' => 'Test Player', 'house_number' => '101', 'wing' => 'A',
            'contact_number' => '9999999999', 'email' => 'Player@example.com', 'team_category' => 'Men',
            'player_roles' => 'Batsman', 'tshirt_size' => 'M', 'jersey_number' => '7', 'jersey_name' => 'TEST',
            'agreement' => 1, 'payment' => 'Done', 'payment_method' => 'qr', 'total_amount' => 1500,
            'food_coupon_quantity' => 1, 'additional_jersey_quantity' => 0,
            'women_details' => [['name' => 'Guest', 'jersey_size' => 'S', 'jersey_name' => 'GUEST', 'jersey_number' => '1']],
        ], $overrides));
    }

    private function details(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'New Name', 'contact_number' => '8888888888', 'wing' => 'B', 'house_number' => '202',
            'player_roles' => 'Bowler', 'tshirt_size' => 'XL', 'jersey_number' => '10', 'jersey_name' => 'newname',
            'women_details' => [['name' => 'Guest Two', 'jersey_size' => 'L', 'jersey_name' => 'two', 'jersey_number' => '2']],
        ], $overrides);
    }

    /** Enter an email or mobile number in the popup; returns the token of the form it opens. */
    private function open(string $contact): string
    {
        $this->postJson('/vshpl/edit/lookup', ['contact' => $contact])->assertOk();

        return session('vshpl_edit_open');
    }

    public function test_closed_page_asks_for_email_and_rejects_new_entries(): void
    {
        $this->get('/vshpl')->assertOk()->assertSee('emailModal')->assertDontSee('registrationForm');
        $this->postJson('/vshpl/register', [])->assertStatus(422)->assertJsonPath('success', false);
        $this->assertSame(0, Registration::count());
    }

    public function test_original_form_returns_when_registration_is_open(): void
    {
        config(['vshpl.registration_open' => true]);
        $this->get('/vshpl')->assertOk()->assertSee('registrationForm');
        $this->postJson('/vshpl/register', [])->assertStatus(422)->assertJsonPath('message', 'Validation failed');
    }

    public function test_unknown_email_is_refused(): void
    {
        $this->player();
        $this->postJson('/vshpl/edit/lookup', ['contact' => 'other@example.com'])->assertNotFound();
        $this->postJson('/vshpl/edit/save', $this->details())->assertForbidden();
    }

    public function test_mobile_number_opens_the_matching_player(): void
    {
        $this->player();
        $this->player(['customer_code' => 'VSH0002', 'email' => 'other@example.com', 'contact_number' => '9123456780']);

        foreach (['9123456780', ' 91234 56780 ', '+91 91234-56780', '919123456780', '09123456780'] as $mobile) {
            $this->open($mobile);
            $this->get('/vshpl')->assertSee('VSH0002')->assertDontSee('VSH0001');
        }
    }

    public function test_unknown_invalid_or_shared_mobile_number_is_refused(): void
    {
        $this->player();
        $this->player(['customer_code' => 'VSH0002', 'email' => 'other@example.com']);

        foreach (['9000000000' => 404, '99999' => 422, 'abc' => 422, '' => 422, '9999999999' => 409] as $contact => $status) {
            $this->postJson('/vshpl/edit/lookup', ['contact' => (string) $contact])->assertStatus($status);
        }
        $this->assertNull(session('vshpl_edit_open'));

        // The email still opens the right player when the mobile number is shared
        $this->open('other@example.com');
        $this->get('/vshpl')->assertSee('VSH0002');
    }

    public function test_player_edits_only_their_own_details(): void
    {
        $player = $this->player();
        $other = $this->player(['customer_code' => 'VSH0002', 'email' => 'other@example.com']);

        $token = $this->open('player@EXAMPLE.com');
        $this->get('/vshpl')->assertOk()->assertSee('VSH0001')->assertSee('name="tshirt_size"', false)->assertSee('name="payment_screenshot"', false)
            ->assertDontSee('name="jersey', false)->assertDontSee('name="full_name"', false)->assertDontSee('name="contact_number"', false)
            ->assertDontSee('name="wing"', false)->assertDontSee('name="house_number"', false)->assertDontSee('Test Player')->assertDontSee('9999999999')->assertDontSee('Batsman')->assertDontSee('GUEST')->assertDontSee('Player@example.com');
        $this->postJson('/vshpl/edit/save', $this->details(['edit_token' => $token, 
            'id' => $other->id, 'payment' => 'Pending', 'total_amount' => 1, 'email' => 'hack@example.com',
            'women_details' => [
                ['name' => 'Guest Two', 'jersey_size' => 'L', 'jersey_name' => 'two', 'jersey_number' => '2'],
                ['name' => 'Extra', 'jersey_size' => 'L', 'jersey_name' => 'extra', 'jersey_number' => '3'],
            ],
        ]))->assertOk();

        $player->refresh();
        $this->assertSame(['Test Player', '9999999999', 'A', '101'], [$player->full_name, $player->contact_number, $player->wing, $player->house_number]);
        // Locked: role, jersey name and number, guests, payment and email
        $this->assertSame(['Batsman', 'XL', '7', 'TEST'], [$player->player_roles, $player->tshirt_size, $player->jersey_number, $player->jersey_name]);
        $this->assertSame('GUEST', $player->women_details[0]['jersey_name']);
        $this->assertCount(1, $player->women_details);
        $this->assertSame(['Done', 'Player@example.com', 1500], [$player->payment, $player->email, (int) $player->total_amount]);
        $this->assertSame('Test Player', $other->refresh()->full_name);

        // Editing ends after saving
        $this->postJson('/vshpl/edit/save', $this->details(['edit_token' => $token]))->assertForbidden();
    }

    public function test_player_uploads_a_photo(): void
    {
        $public = sys_get_temp_dir() . '/vshpl-test-' . uniqid();
        $this->app->usePublicPath($public);
        try {
            $player = $this->player();
            $token = $this->open($player->email);

            foreach ([UploadedFile::fake()->create('notes.pdf', 10), UploadedFile::fake()->image('big.jpg')->size(3000)] as $bad) {
                $this->post('/vshpl/edit/save', $this->details(['edit_token' => $token, 'profile_image' => $bad]), ['Accept' => 'application/json'])
                    ->assertStatus(422)->assertJsonValidationErrors('profile_image');
            }

            $this->post('/vshpl/edit/save', $this->details(['edit_token' => $token, 'profile_image' => UploadedFile::fake()->image('me.jpg')]), ['Accept' => 'application/json'])
                ->assertOk();
            $this->assertFileExists($public . '/' . $player->refresh()->profile_image);
        } finally {
            File::deleteDirectory($public);
        }
    }

    public function test_player_uploads_a_payment_screenshot(): void
    {
        $public = sys_get_temp_dir() . '/vshpl-test-' . uniqid();
        $this->app->usePublicPath($public);
        try {
            $player = $this->player(['payment' => 'Pending', 'payment_method' => 'cash', 'profile_image' => 'uploads/profile_images/old.jpg']);
            $token = $this->open($player->email);

            foreach ([UploadedFile::fake()->create('proof.pdf', 10), UploadedFile::fake()->image('big.jpg')->size(6000)] as $bad) {
                $this->post('/vshpl/edit/save', $this->details(['edit_token' => $token, 'payment_screenshot' => $bad]), ['Accept' => 'application/json'])
                    ->assertStatus(422)->assertJsonValidationErrors('payment_screenshot');
            }

            $this->post('/vshpl/edit/save', $this->details(['edit_token' => $token, 'payment_screenshot' => UploadedFile::fake()->image('proof.png')]), ['Accept' => 'application/json'])
                ->assertOk();
            $proof = $player->refresh()->payment_screenshot;
            $this->assertStringStartsWith('uploads/payment_screenshots/', $proof);
            $this->assertFileExists($public . '/' . $proof);
            // The admin still verifies the payment, and the photo is untouched
            $this->assertSame(['Pending', 'cash', 'uploads/profile_images/old.jpg'], [$player->payment, $player->payment_method, $player->profile_image]);

            // Saving without a new screenshot keeps it, and the form does not reveal it
            $token = $this->open($player->email);
            $this->get('/vshpl')->assertSee('Screenshot already uploaded')->assertDontSee($proof);
            $this->postJson('/vshpl/edit/save', $this->details(['edit_token' => $token]))->assertOk();
            $this->assertSame($proof, $player->refresh()->payment_screenshot);
        } finally {
            File::deleteDirectory($public);
        }
    }

    public function test_old_edit_page_is_turned_off(): void
    {
        $player = $this->player();
        $this->get('/vshpl/edit-player-details')->assertRedirect('/vshpl');
        $this->post('/vshpl/edit-registration', ['wing' => 'A', 'house_number' => '101'])->assertRedirect('/vshpl');
        $this->put("/vshpl/update-user-registration/{$player->id}", ['full_name' => 'X', 'tshirt_size' => 'XL', 'wing' => 'A', 'house_number' => '101'])
            ->assertRedirect('/vshpl');
        $this->assertSame('M', $player->refresh()->tshirt_size);
    }

    public function test_refresh_returns_to_the_email_step(): void
    {
        $this->player();
        $this->open('player@example.com');
        $this->get('/vshpl')->assertSee('editForm')->assertDontSee('id="emailModal"', false);
        $this->get('/vshpl')->assertSee('id="emailModal"', false)->assertDontSee('VSH0001')->assertDontSee('Test Player');
    }

    public function test_two_open_forms_each_save_their_own_player(): void
    {
        $first = $this->player();
        $second = $this->player(['customer_code' => 'VSH0002', 'email' => 'other@example.com']);
        $firstToken = $this->open($first->email);
        $this->open($second->email);

        $this->postJson('/vshpl/edit/save', $this->details(['edit_token' => $firstToken]))->assertOk();
        $this->assertSame(['XL', 'M'], [$first->refresh()->tshirt_size, $second->refresh()->tshirt_size]);
    }

    public function test_admin_shows_the_registration_date_in_india_time(): void
    {
        $player = $this->player();
        $player->forceFill(['created_at' => '2026-12-19 20:00:00'])->save();
        $undated = $this->player(['customer_code' => 'VSH0002', 'email' => 'other@example.com']);
        Registration::whereKey($undated->id)->update(['created_at' => null]);

        $html = $this->get('/vshpl/admin')->assertOk()->assertSee('Registered On')->getContent();
        $this->assertMatchesRegularExpression('/data-order="1797710400">\s*20 Dec 2026<\/td>/', $html);
        $this->assertMatchesRegularExpression('/data-order="0">\s*-<\/td>/', $html);
    }

    public function test_admin_cannot_change_team_category(): void
    {
        $player = $this->player();
        $this->putJson("/vshpl/update-registration/{$player->id}", ['full_name' => 'Admin Edit', 'team_category' => 'Kids'])->assertOk();
        $player->refresh();
        $this->assertSame(['Admin Edit', 'Men'], [$player->full_name, $player->team_category]);
    }

    public function test_xxxl_can_be_chosen_by_the_player_and_kept_by_the_admin(): void
    {
        $player = $this->player();
        $token = $this->open($player->email);
        $this->get('/vshpl')->assertSee('value="XXXL"', false);
        $this->postJson('/vshpl/edit/save', $this->details(['edit_token' => $token, 'tshirt_size' => 'XXXL']))->assertOk();
        $this->putJson("/vshpl/update-registration/{$player->id}", ['full_name' => 'Admin Edit', 'tshirt_size' => 'XXXL'])->assertOk();
        $this->assertSame(['Admin Edit', 'XXXL'], [$player->refresh()->full_name, $player->tshirt_size]);
    }

    public function test_invalid_details_are_reported_and_not_saved(): void
    {
        $player = $this->player();
        $token = $this->open($player->email);
        $this->postJson('/vshpl/edit/save', $this->details(['edit_token' => $token, 'tshirt_size' => '4XL']))
            ->assertStatus(422)->assertJsonValidationErrors(['tshirt_size']);
        $this->assertSame('M', $player->refresh()->tshirt_size);
    }
}
