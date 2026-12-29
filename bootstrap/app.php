<?php

use App\Exceptions\DomainException;
use App\Support\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => App\Http\Middleware\EnsureRole::class,
            'api.token' => App\Http\Middleware\ApiToken::class,
        ]);
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReport(DomainException::class);

        // C4: semua galat API memakai satu format JSON + kode status yang sesuai.
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                // Halaman web: aturan bisnis yang dilanggar kembali sebagai pesan galat.
                return $e instanceof DomainException
                    ? back()->withInput()->withErrors(['rule' => $e->getMessage()])
                    : null;
            }

            return match (true) {
                $e instanceof ValidationException => ApiResponse::error('Data tidak valid.', 422, $e->errors()),
                $e instanceof DomainException => ApiResponse::error($e->getMessage(), $e->status),
                $e instanceof AuthenticationException => ApiResponse::error('Token tidak ada atau salah.', 401),
                $e instanceof ModelNotFoundException => ApiResponse::error('Data tidak ditemukan.', 404),
                $e instanceof HttpExceptionInterface => ApiResponse::error(match ($e->getStatusCode()) {
                    403 => 'Akses ditolak.',
                    404 => 'Data tidak ditemukan.',
                    405 => 'Metode HTTP tidak diizinkan.',
                    429 => 'Terlalu banyak permintaan. Coba lagi nanti.',
                    default => 'Permintaan gagal.',
                }, $e->getStatusCode()),
                default => ApiResponse::error('Terjadi kesalahan pada server.', 500),
            };
        });
    })->create();
