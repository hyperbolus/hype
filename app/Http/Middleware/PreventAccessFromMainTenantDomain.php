<?php

namespace App\Http\Middleware;

use App\Hype;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventAccessFromMainTenantDomain
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->getHost() === Hype::getTenantMainDomain()->domain, 404);

        return $next($request);
    }
}
