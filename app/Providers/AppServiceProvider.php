<?php

namespace App\Providers;

use App\Models\CodingProject;
use App\Models\Education;
use App\Models\Post;
use App\Models\Project;
use App\Models\ProjectDetail;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;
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
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Database\Events\ConnectionEstablished::class, function ($event) {
            if ($event->connection->getDriverName() === 'pgsql') {
                $event->connection->getPdo()->setAttribute(\PDO::ATTR_EMULATE_PREPARES, false);
            }
        });

        $invalidatePortfolioCache = static function (): void {
            Cache::forget('portfolio.home.data');
        };

        foreach ([
            Education::class,
            Skill::class,
            Project::class,
            CodingProject::class,
            ProjectDetail::class,
            Post::class,
            Testimonial::class,
        ] as $modelClass) {
            $modelClass::saved($invalidatePortfolioCache);
            $modelClass::deleted($invalidatePortfolioCache);
        }
    }
}
