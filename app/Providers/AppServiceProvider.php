<?php

namespace App\Providers;

use App\Models\TrainSchedule;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\TrainScheduleSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Console\Output\NullOutput;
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
                try {
                    Artisan::call('migrate', ['--force' => true], new NullOutput());
                } catch (Throwable $exception) {
                    report($exception);
                }
            }

            if (Schema::hasTable('users') && filled(config('auth.admin.password'))) {
                Model::unguarded(static function (): void {
                    (new AdminUserSeeder())->run();
                });
            }

            if (
                Schema::hasTable('train_schedules')
                && Schema::hasColumn('train_schedules', 'fare')
                && TrainSchedule::query()->doesntExist()
            ) {
                Model::unguarded(static function (): void {
                    (new TrainScheduleSeeder())->run();
                });
            }

            if (
                Schema::hasTable('train_schedules')
                && Schema::hasColumn('train_schedules', 'fare')
                && Schema::hasTable('users')
                && User::query()->exists()
            ) {
                @file_put_contents($marker, (string) now()->toIso8601String());
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
