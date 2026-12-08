<?php
namespace App\Http\Middleware;
use Closure;
class AdminOnly {
    public function handle($request, Closure $next) {
        if (!auth()->check() || !auth()->user()->isAdmin()) abort(403, 'Khusus admin');
        return $next($request);
    }
}
