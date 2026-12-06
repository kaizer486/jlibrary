<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\InstitutionMiddleware;
use App\Http\Middleware\SuperAdminMiddleware;
use App\Http\Middleware\AuthorOrSeller; // Add this import
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
   ->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        // ─── Already registered ────────────────────────────────
        'admin'         => AdminMiddleware::class,
        'institution'   => InstitutionMiddleware::class,
        'superadmin'    => SuperAdminMiddleware::class,
        'author.seller' => AuthorOrSeller::class,

        // ─── Fix for "Target class [librarian] does not exist" ─
        'librarian' => \App\Http\Middleware\LibrarianMiddleware::class,

        // ─── Add these only if a route uses them & class exists ─
        // (uncomment one at a time and test)
        // 'institution.member' => \App\Http\Middleware\InstitutionMemberMiddleware::class,
        // 'institution.admin'  => \App\Http\Middleware\InstitutionAdminMiddleware::class,
        // 'media_team'         => \App\Http\Middleware\MediaTaeamMiddleware::class,
        // 'can.sell'           => \App\Http\Middleware\CanSellOnMarketplace::class,
        // 'subscription'       => \App\Http\Middleware\SubscriptionMiddleware::class,

        // ❌ 'library' — class does not exist, do NOT add

        // ─── Spatie ────────────────────────────────────────────
        'role'               => RoleMiddleware::class,
        'permission'         => PermissionMiddleware::class,
        'role_or_permission' => RoleOrPermissionMiddleware::class,
    ]);

        $middleware->appendToGroup('web', \App\Http\Middleware\ForcePasswordChange::class);
})
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();