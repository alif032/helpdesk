<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class VerifyTurnstileCaptcha
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah ini proses pencetan tombol LOGIN (Request berupa POST ke /login)
        if ($request->is('login') && $request->isMethod('post')) {
            
            // 2. Validasi awal memastikan token captcha wajib dikirim dari Vue
            $request->validate([
                'captcha_token' => 'required|string',
            ], [
                'captcha_token.required' => 'Wajib menyelesaikan verifikasi captcha!',
            ]);

            // 3. Kirim pengecekan token ke API Cloudflare Turnstile
            $response = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => env('TURNSTILE_SECRET_KEY'),
                'response' => $request->captcha_token,
                'remoteip' => $request->ip(),
            ]);

            // 4. Jika Cloudflare merespon gagal (berarti token palsu atau robot)
            if (!$response->json()['success']) {
                throw ValidationException::withMessages([
                    'email' => 'Verifikasi Captcha Gagal atau Kadaluarsa. Silakan coba lagi.',
                ]);
            }
        }

        // Jika lolos atau bukan rute login, silakan lanjut ke proses berikutnya (Fortify Login)
        return $next($request);
    }
}