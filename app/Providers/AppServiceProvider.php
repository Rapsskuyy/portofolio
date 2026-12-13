<?php

namespace App\Providers;

use App\Models\Achievement;
use App\Models\CodingProject;
use App\Models\Education;
use App\Models\GuestBook;
use App\Models\Post;
use App\Models\Project;
use App\Models\ProjectDetail;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        RateLimiter::for('public-submissions', static function (Request $request): array {
            $ip = (string) $request->ip();
            $email = strtolower(trim((string) $request->input('email', '')));

            $limits = [
                Limit::perMinute(5)->by('min:'.$ip),
                Limit::perDay(30)->by('day-ip:'.$ip),
            ];

            if ($email !== '') {
                $limits[] = Limit::perDay(10)->by('day-email:'.$email);
            }

            return $limits;
        });

        \Illuminate\Support\Facades\Event::listen(\Illuminate\Database\Events\ConnectionEstablished::class, function ($event) {
            if ($event->connection->getDriverName() === 'pgsql') {
                $event->connection->getPdo()->setAttribute(\PDO::ATTR_EMULATE_PREPARES, false);
            }
        });

        $invalidatePortfolioCache = static function (): void {
            Cache::forget('portfolio.home.data');
        };

        foreach ([
            Achievement::class,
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

        $invalidateAdminSidebarCache = static function (): void {
            Cache::forget('admin.sidebar.counts');
        };

        foreach ([Testimonial::class, GuestBook::class] as $sidebarModelClass) {
            $sidebarModelClass::saved($invalidateAdminSidebarCache);
            $sidebarModelClass::deleted($invalidateAdminSidebarCache);
        }

        Paginator::useBootstrapFive();

        View::composer('admin.partials.sidebar', static function (\Illuminate\View\View $view): void {
            $counts = Cache::remember('admin.sidebar.counts', 300, static function (): array {
                $pendingTestimonials = 0;
                $unreadGuestbook = 0;

                try {
                    $pendingTestimonials = Testimonial::whereRaw('is_approved IS FALSE')->count();
                    $unreadGuestbook = GuestBook::whereNull('read_at')->count();
                } catch (QueryException $exception) {
                    // Keep sidebar resilient before migrations run, while surfacing unexpected query errors.
                    Log::debug('Sidebar counts unavailable.', ['error' => $exception->getMessage()]);
                }

                return [
                    'pendingTestimonialsCount' => $pendingTestimonials,
                    'unreadGuestbookCount' => $unreadGuestbook,
                ];
            });

            $view->with($counts);
        });
    }
}
