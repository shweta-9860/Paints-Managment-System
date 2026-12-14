
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use App\Http\Middleware\EnsureBranchAccess;
use App\Http\Middleware\EnsureActiveUser;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Http\Middleware\EnsureUserModulePermission;
use App\Http\Middleware\CheckSubscriptionExpiry;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up'
    )

    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([
            'branchaccess' => EnsureBranchAccess::class,
            'superadmin' => EnsureSuperAdmin::class,
            'module.permission' => EnsureUserModulePermission::class,
        ]);

        $middleware->web(append: [
            EnsureActiveUser::class,
            EnsureUserModulePermission::class,
            CheckSubscriptionExpiry::class,
        ]);

    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })

    ->create();