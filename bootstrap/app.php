<?php

use App\Http\Middleware\CheckLogin;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isLogin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'checkLogin' => CheckLogin::class,
            'checkRole' => CheckRole::class,
            'isAdmin' => isAdmin::class,
            'isLogin' => isLogin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Formulir yang dibuka terlalu lama: kembali dengan isian utuh, bukan halaman "419 Page Expired"
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            if ($response->getStatusCode() === 419 && ! $request->expectsJson()) {
                return back()
                    ->withInput($request->except('_token', 'password', 'password_confirmation', 'current_password'))
                    ->with('error', 'Halaman terlalu lama terbuka. Isian belum tersimpan, silakan kirim sekali lagi.');
            }

            return $response;
        });
    })->create();
