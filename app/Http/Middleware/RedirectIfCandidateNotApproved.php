<?php

namespace App\Http\Middleware;

use Closure;

/**
 * Candidates register with is_active = 0. Until an admin activates them they can
 * only finish the registration form and see the "awaiting approval" page.
 */
class RedirectIfCandidateNotApproved
{
    public function handle($request, Closure $next)
    {
        $user = $request->user();
        if ($user && !$user->is_active) {
            return redirect()->route($user->industry_id ? 'register.pending' : 'register.profile');
        }
        return $next($request);
    }
}
