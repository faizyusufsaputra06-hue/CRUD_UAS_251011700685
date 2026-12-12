<?php

namespace App\Providers;

use App\Models\TrainSchedule;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\TrainScheduleSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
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
            $hasUsers = Schema::hasTable('users');
            $hasSchedules = Schema::hasTable('train_schedules');
            $hasSessions = Schema::hasTable('sessions');
            $hasFare = $hasSchedules && Schema::hasColumn('train_schedules', 'fare');

            $adminMarker = storage_path('framework/admin_synced');
            if ($hasUsers && filled(config('auth.admin.password')) && (! is_file($adminMarker) || User::query()->doesntExist())) {
                Model::unguarded(static function (): void {
                    (new AdminUserSeeder())->run();
                });
                @file_put_contents($adminMarker, (string) time());
            }

            if ($hasSchedules && TrainSchedule::query()->doesntExist()) {
                Model::unguarded(static function (): void {
                    (new TrainScheduleSeeder())->run();
                });
            }

            $needsMigration = ! $hasSessions || ! $hasUsers || ! $hasSchedules || ! $hasFare;
            $retryMarker = storage_path('framework/migrate_retry_at');
            $canRetryMigrate = ! is_file($retryMarker) || (time() - (int) @filemtime($retryMarker)) >= 300;

            if ($needsMigration && $canRetryMigrate) {
                @file_put_contents($retryMarker, (string) time());
                try {
                    if (DB::getDriverName() === 'mysql') {
                        DB::statement('SET SESSION lock_wait_timeout = 3');
                    }

                    Artisan::call('migrate', ['--force' => true], new NullOutput());

                    $hasUsers = Schema::hasTable('users');
                    $hasSchedules = Schema::hasTable('train_schedules');
                    $hasSessions = Schema::hasTable('sessions');
                    $hasFare = $hasSchedules && Schema::hasColumn('train_schedules', 'fare');

                    if ($hasUsers && filled(config('auth.admin.password'))) {
                        Model::unguarded(static function (): void {
                            (new AdminUserSeeder())->run();
                        });
                    }

                    if ($hasSchedules && TrainSchedule::query()->doesntExist()) {
                        Model::unguarded(static function (): void {
                            (new TrainScheduleSeeder())->run();
                        });
                    } elseif ($hasFare) {
                        DB::table('train_schedules')
                            ->whereNull('fare')
                            ->select(['id', 'origin_station', 'destination_station'])
                            ->orderBy('id')
                            ->get()
                            ->each(function (object $row): void {
                                $fare = TrainSchedule::lookupOfficialFare((string) $row->origin_station, (string) $row->destination_station);
                                if ($fare !== null) {
                                    DB::table('train_schedules')->where('id', $row->id)->update(['fare' => $fare]);
                                }
                            });
                    }
                } catch (Throwable $exception) {
                    report($exception);
                }
            }

            if ($hasSessions && $hasUsers && $hasSchedules && $hasFare && User::query()->exists()) {
                @file_put_contents($marker, (string) now()->toIso8601String());
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
