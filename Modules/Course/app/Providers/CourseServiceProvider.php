<?php

namespace Modules\Course\Providers;

use Nwidart\Modules\Support\ModuleServiceProvider;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Gate;
use Modules\Course\Models\{Course, Chapter, CourseSession, Enrollment};
use Modules\Course\Policies\{CoursePolicy, ChapterPolicy, CourseSessionPolicy, EnrollmentPolicy};



class CourseServiceProvider extends ModuleServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Course::class, CoursePolicy::class);
        Gate::policy(Chapter::class, ChapterPolicy::class);
        Gate::policy(CourseSession::class, CourseSessionPolicy::class);
        Gate::policy(Enrollment::class, EnrollmentPolicy::class);
    }
    /**
     * The name of the module.
     */
    protected string $name = 'Course';

    /**
     * The lowercase version of the module name.
     */
    protected string $nameLower = 'course';

    /**
     * Command classes to register.
     *
     * @var string[]
     */
    // protected array $commands = [];

    /**
     * Provider classes to register.
     *
     * @var string[]
     */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    /**
     * Define module schedules.
     * 
     * @param $schedule
     */
    // protected function configureSchedules(Schedule $schedule): void
    // {
    //     $schedule->command('inspire')->hourly();
    // }
}
