<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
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
        $this->configureActions();
        $this->configureViews();
        $this->configureRateLimiting();

        // LOGIN + VALIDASI CLOUDFLARE TURNSTILE
        Fortify::authenticateUsing(function (Request $request) {

            // JIKA SEDANG DI LOCALHOST / MODE DEVELOPMENT, BYPASS VALIDASI CAPTCHA
            if (app()->environment('local')) {
                $user = User::where('email', $request->email)->first();

                if ($user && Hash::check($request->password, $user->password)) {
                    return $user;
                }
                return null;
            }

            // AMBIL TOKEN CAPTCHA
            $captchaToken = $request->input('cf-turnstile-response');

            // JIKA CAPTCHA BELUM DICENTANG
            if (!$captchaToken) {
                throw ValidationException::withMessages([
                    'email' => [
                        'Kotak Captcha wajib dicentang atau tunggu hingga centang hijau muncul.'
                    ],
                ]);
            }

            // VERIFIKASI CAPTCHA KE SERVER CLOUDFLARE
            $response = Http::asForm()
                ->withoutVerifying() // PENTING UNTUK LARAGON / LOCALHOST
                ->post(
                    'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                    [
                        'secret'   => '0x4AAAAAADTgRGUY978Cbm0JiUm116D_zY4',
                        'response' => $captchaToken,
                        'remoteip' => $request->ip(),
                    ]
                );

            // AMBIL RESPONSE JSON
            $result = $response->json();

            // DEBUG SEMENTARA
            // dd($result);

            // JIKA CAPTCHA GAGAL
            if (!($result['success'] ?? false)) {

                // DEBUG OPTIONAL
                // dd($result);

                throw ValidationException::withMessages([
                    'email' => [
                        'Validasi Captcha gagal atau sudah kadaluarsa.'
                    ],
                ]);
            }

            // CARI USER
            $user = User::where('email', $request->email)->first();

            // CEK PASSWORD
            if ($user && Hash::check($request->password, $user->password)) {
                return $user;
            }

            return null;
        });

        // REDIRECT SETELAH LOGIN
        $this->app->singleton(LoginResponse::class, function () {

            return new class implements LoginResponse {

                public function toResponse($request)
                {
                    $user = $request->user();

                    if ($user->hasRole('Admin')) {
                        return redirect()->route('admin.dashboard');
                    }

                    if ($user->hasRole('Helpdesk')) {
                        return redirect()->route('helpdesk.dashboard');
                    }

                    if ($user->hasRole('Katim')) {
                        return redirect()->route('katim.dashboard');
                    }

                    if ($user->hasRole('Teknisi')) {
                        return redirect()->route('teknisi.dashboard');
                    }

                    return redirect()->route('client.dashboard');
                }
            };
        });

        // REDIRECT SETELAH LOGOUT
        $this->app->singleton(
            \Laravel\Fortify\Contracts\LogoutResponse::class,
            function () {

                return new class implements \Laravel\Fortify\Contracts\LogoutResponse {

                    public function toResponse($request)
                    {
                        return redirect()->route('home');
                    }
                };
            }
        );
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(
            ResetUserPassword::class
        );

        Fortify::createUsersUsing(
            CreateNewUser::class
        );
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(
            fn(Request $request) => Inertia::render(
                'auth/Login',
                [
                    'canResetPassword' => Features::enabled(
                        Features::resetPasswords()
                    ),

                    'canRegister' => Features::enabled(
                        Features::registration()
                    ),

                    'status' => $request->session()->get('status'),
                ]
            )
        );

        Fortify::resetPasswordView(
            fn(Request $request) => Inertia::render(
                'auth/ResetPassword',
                [
                    'email' => $request->email,
                    'token' => $request->route('token'),
                ]
            )
        );

        Fortify::requestPasswordResetLinkView(
            fn(Request $request) => Inertia::render(
                'auth/ForgotPassword',
                [
                    'status' => $request->session()->get('status'),
                ]
            )
        );

        Fortify::verifyEmailView(
            fn(Request $request) => Inertia::render(
                'auth/VerifyEmail',
                [
                    'status' => $request->session()->get('status'),
                ]
            )
        );

        Fortify::registerView(
            fn() => Inertia::render('auth/Register')
        );

        Fortify::twoFactorChallengeView(
            fn() => Inertia::render('auth/TwoFactorChallenge')
        );

        Fortify::confirmPasswordView(
            fn() => Inertia::render('auth/ConfirmPassword')
        );
    }

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {

            return Limit::perMinute(5)
                ->by($request->session()->get('login.id'));
        });

        RateLimiter::for('login', function (Request $request) {

            $throttleKey = Str::transliterate(
                Str::lower($request->input(Fortify::username()))
                . '|'
                . $request->ip()
            );

            return Limit::perMinute(5)
                ->by($throttleKey);
        });
    }
}