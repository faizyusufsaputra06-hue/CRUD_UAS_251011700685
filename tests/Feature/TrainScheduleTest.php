<?php

namespace Tests\Feature;

use App\Models\TrainSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrainScheduleTest extends TestCase
{
    use RefreshDatabase;

    private function validSchedule(array $overrides = []): array
    {
        return array_merge([
            '_token' => 'feature-test-token',
            'train_name' => 'Ratangga Test',
            'image_path' => 'bundaran-hi.jpg',
            'origin_station' => 'Bundaran HI',
            'destination_station' => 'Dukuh Atas BNI',
            'departure_time' => '06:10',
            'arrival_time' => '06:15',
        ], $overrides);
    }

    public function test_public_home_and_detail_are_available_without_login(): void
    {
        $schedule = TrainSchedule::create($this->validSchedule());

        $this->get(route('home'))->assertOk()->assertSee('Ratangga Test')->assertSee('Rp3.000')->assertSee('Cek tarif antarstasiun')->assertDontSee('Masuk admin');
        $this->get(route('schedules.show', $schedule))->assertOk()->assertSee('Bundaran HI')->assertSee('Dukuh Atas BNI')->assertSee('Rp3.000');
    }

    public function test_admin_routes_require_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.schedules.create'))->assertRedirect(route('login'));
        $this->get(route('admin.reports.pdf'))->assertRedirect(route('login'));
    }

    public function test_admin_can_log_in_with_username_and_reach_dashboard(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin-test',
            'password' => 'Secret123!',
        ]);

        $this->withSession(['_token' => 'feature-test-token'])
            ->post(route('login.store'), ['_token' => 'feature-test-token', 'username' => 'admin-test', 'password' => 'Secret123!'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Panel pengelola');
    }

    public function test_admin_can_create_update_and_delete_schedule(): void
    {
        $this->actingAs(User::factory()->create());

        $this->withSession(['_token' => 'feature-test-token'])
            ->post(route('admin.schedules.store'), $this->validSchedule())
            ->assertRedirect(route('admin.dashboard'));
        $schedule = TrainSchedule::firstOrFail();
        $this->assertSame('Ratangga Test', $schedule->train_name);

        $this->withSession(['_token' => 'feature-test-token'])
            ->put(route('admin.schedules.update', $schedule), $this->validSchedule([
            'train_name' => 'Ratangga Update',
            'departure_time' => '06:20',
            'arrival_time' => '06:25',
        ]))->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('train_schedules', ['id' => $schedule->id, 'train_name' => 'Ratangga Update']);

        $this->withSession(['_token' => 'feature-test-token'])
            ->delete(route('admin.schedules.destroy', $schedule), ['_token' => 'feature-test-token'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('train_schedules', ['id' => $schedule->id]);
    }

    public function test_schedule_validation_rejects_same_origin_and_destination_or_invalid_times(): void
    {
        $this->actingAs(User::factory()->create());

        $this->withSession(['_token' => 'feature-test-token'])
            ->from(route('admin.schedules.create'))
            ->post(route('admin.schedules.store'), $this->validSchedule([
                'destination_station' => 'Bundaran HI',
                'arrival_time' => '06:00',
            ]))
            ->assertSessionHasErrors(['origin_station', 'arrival_time']);
    }

    public function test_authenticated_admin_can_download_pdf_report(): void
    {
        $this->actingAs(User::factory()->create());
        TrainSchedule::create($this->validSchedule());

        $this->get(route('admin.reports.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_can_log_in_with_email_and_reach_dashboard(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin-test',
            'email' => 'admin-test@example.com',
            'password' => 'Secret123!',
        ]);

        $this->withSession(['_token' => 'feature-test-token'])
            ->post(route('login.store'), ['_token' => 'feature-test-token', 'username' => 'admin-test@example.com', 'password' => 'Secret123!'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_dashboard_renders_cleanly_when_empty(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada jadwal tersimpan.');
    }

    public function test_admin_can_preserve_and_replace_uploaded_image_on_update(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $upload = UploadedFile::fake()->createWithContent('kereta.png', $pngBytes);

        $this->withSession(['_token' => 'feature-test-token'])
            ->post(route('admin.schedules.store'), $this->validSchedule([
                'image_upload' => $upload,
            ]))
            ->assertRedirect(route('admin.dashboard'));

        $schedule = TrainSchedule::firstOrFail();
        $uploadedPath = $schedule->image_path;
        $this->assertStringStartsWith('uploads/schedules/', $uploadedPath);
        Storage::disk('public')->assertExists($uploadedPath);

        $this->get('/storage/'.$uploadedPath)->assertOk();

        // Keeping uploaded image when updating other fields
        $this->withSession(['_token' => 'feature-test-token'])
            ->put(route('admin.schedules.update', $schedule), $this->validSchedule([
                'train_name' => 'Ratangga Edited',
                'image_path' => $uploadedPath,
            ]))
            ->assertRedirect(route('admin.dashboard'));

        $schedule->refresh();
        $this->assertSame($uploadedPath, $schedule->image_path);
        Storage::disk('public')->assertExists($uploadedPath);

        // Switching back to preset station image deletes old upload
        $this->withSession(['_token' => 'feature-test-token'])
            ->put(route('admin.schedules.update', $schedule), $this->validSchedule([
                'train_name' => 'Ratangga Preset',
                'image_path' => 'dukuh-atas.jpg',
            ]))
            ->assertRedirect(route('admin.dashboard'));

        $schedule->refresh();
        $this->assertSame('dukuh-atas.jpg', $schedule->image_path);
        Storage::disk('public')->assertMissing($uploadedPath);
    }

    public function test_fare_is_autofilled_from_official_matrix_and_can_be_customized(): void
    {
        $this->actingAs(User::factory()->create());

        // Blank fare auto-fills from official matrix (Bundaran HI -> Lebak Bulus = Rp14.000)
        $this->withSession(['_token' => 'feature-test-token'])
            ->post(route('admin.schedules.store'), $this->validSchedule([
                'origin_station' => 'Bundaran HI',
                'destination_station' => 'Lebak Bulus',
            ]))
            ->assertRedirect(route('admin.dashboard'));

        $schedule = TrainSchedule::firstOrFail();
        $this->assertSame(14000, $schedule->fare);
        $this->assertSame('Rp14.000', $schedule->formatted_fare);

        // Custom fare override & invalid fare rejection
        $this->withSession(['_token' => 'feature-test-token'])
            ->from(route('admin.schedules.edit', $schedule))
            ->put(route('admin.schedules.update', $schedule), $this->validSchedule([
                'fare' => -500,
            ]))
            ->assertSessionHasErrors(['fare']);

        $this->withSession(['_token' => 'feature-test-token'])
            ->put(route('admin.schedules.update', $schedule), $this->validSchedule([
                'fare' => 5000,
            ]))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertSame(5000, $schedule->fresh()->fare);
    }
}
