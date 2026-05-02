<?php

namespace App\Providers;

use App\Models\Lesson;
use App\Queue\Failed\InsertOrIgnoreUuidFailedJobProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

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
        Relation::morphMap([
            'lesson' => Lesson::class,
        ]);

        // Ghi đè binding sau QueueServiceProvider (deferrable) để luôn dùng insertOrIgnore,
        // tránh trùng uuid khi race / duplicate failed log (extend() không đảm bảo chạy sau binding).
        $this->app->booted(function () {
            $config = $this->app['config']['queue.failed'];

            if (($config['driver'] ?? null) !== 'database-uuids') {
                return;
            }

            $this->app->forgetInstance('queue.failer');

            $this->app->singleton('queue.failer', function ($app) use ($config) {
                return new InsertOrIgnoreUuidFailedJobProvider(
                    $app['db'],
                    $config['database'],
                    $config['table']
                );
            });
        });
    }
}
