<?php

declare(strict_types=1);

namespace Accelade\Panel\Http\Middleware;

use Accelade\Panel\PanelManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    public function __construct(
        protected PanelManager $panelManager
    ) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $panel = $this->panelManager->getCurrent();

        if ($panel === null) {
            abort(404, 'Panel not found');
        }

        $guard = $panel->getAuthGuard() ?? config('auth.defaults.guard');

        if (! Auth::guard($guard)->check()) {
            $loginRoute = $panel->getLoginRoute();

            if ($loginRoute !== null) {
                return redirect()->route($loginRoute);
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
