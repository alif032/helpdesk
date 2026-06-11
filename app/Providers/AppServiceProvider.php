<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Eloquent\RoleRepository;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use App\Repositories\Eloquent\TicketRepository;
use App\Repositories\Interfaces\SlaRepositoryInterface;
use App\Repositories\Eloquent\SlaRepository;
use App\Repositories\Interfaces\SubcategoryRepositoryInterface;
use App\Repositories\Eloquent\SubcategoryRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(TicketRepositoryInterface::class, TicketRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(SlaRepositoryInterface::class, SlaRepository::class);
        $this->app->bind(SubcategoryRepositoryInterface::class, SubcategoryRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        // Panggil method authorization yang kita buat di bawah
        $this->configureAuthorization();
    }

    /**
     * Mengatur hak akses khusus (Super Admin bypass)
     */
    protected function configureAuthorization(): void
    {
        // Gate::before akan dijalankan sebelum pengecekan permission lainnya.
        // Jika user punya role Admin, maka dia otomatis diizinkan (return true).
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Admin') ? true : null;
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(
            fn(): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null
        );
    }
}
