<?php

namespace App\Providers;

use App\Models\TrainSchedule;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\TrainScheduleSeeder;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        $this->ensureProductionDatabaseReady();
    }

    private function ensureProductionDatabaseReady(): void
    {
        if (! app()->environment('production') || app()->runningInConsole() || app()->runningUnitTests()) {
            return;
        }

        $marker = storage_path('framework/db_bootstrapped');
        if (is_file($marker)) {
            return;
        }

        try {
            $ready = Schema::hasTable('sessions')
                && Schema::hasTable('users')
                && Schema::hasTable('train_schedules')
                && Schema::hasColumn('train_schedules', 'fare');

            if (! $ready) {
                Artisan::call('migrate', ['--force' => true]);
            }

            if (Schema::hasTable('train_schedules') && TrainSchedule::query()->doesntExist()) {
                Artisan::call('db:seed', ['--class' => TrainScheduleSeeder::class, '--force' => true]);
            }

            if (Schema::hasTable('users') && User::query()->doesntExist() && filled(config('auth.admin.password'))) {
                Artisan::call('db:seed', ['--class' => AdminUserSeeder::class, '--force' => true]);
            }

            if (Schema::hasTable('users') && User::query()->exists()) {
                @file_put_contents($marker, (string) now()->toIso8601String());
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
