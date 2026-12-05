<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',

        then: function () {
            Route::middleware('web')
                ->prefix('admin')
                ->group(base_path('routes/admin.php'));

            Route::middleware('web')
                ->prefix('superadmin')
                ->group(base_path('routes/superadmin.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Core middleware mappings are handled automatically by Laravel.
        $middleware->alias([
            'admin.active' => \App\Http\Middleware\EnsureAdminIsActive::class,
            'user.active'  => \App\Http\Middleware\EnsureUserIsActive::class,
        ]);

        // Register Maintenance Mode Check & Active User Check on all web routes
        $middleware->web(append: [
            \App\Http\Middleware\CheckMaintenanceMode::class,
            \App\Http\Middleware\EnsureUserIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            if ($request->is('superadmin*')) {
                return redirect()->route('superadmin.login')
                    ->with('error', 'Your session or security token expired. Please log in again.');
            }
            if ($request->is('admin*')) {
                return redirect()->route('admin.login')
                    ->with('error', 'Your session or security token expired. Please log in again.');
            }

            return redirect()->back()
                ->withInput($request->except('_token', 'password', 'mail_password'))
                ->with('error', 'Your session or security token expired. Please try submitting the form again.');
        });

        // Custom exception handler: render clean error pages for public requests
        $exceptions->render(function (\Throwable $e, $request) {
            $isMaintenance = \App\Models\Setting::get('maintenance_mode', '0') === '1';

            if (!$isMaintenance && !$request->is('superadmin*') && !$request->is('admin*')) {
                if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
                    || $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                    return response()->view('errors.404', [], 404);
                }

                if ($e instanceof \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException) {
                    return response()->view('errors.403', [], 403);
                }

                if (!config('app.debug') && !$e instanceof \Illuminate\Validation\ValidationException && !$e instanceof \Illuminate\Auth\AuthenticationException) {
                    return response()->view('errors.500', [], 500);
                }
            }
        });
    })->create();
