<?php
namespace App\Http\Middleware;
use Closure;
use Carbon\Carbon;
use App\Models\Subscription;

class CheckSubscription {
    public function handle($request, Closure $next) {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login');
        }

        if ($user->hasRole('super_admin')) {
            return $next($request);
        }

        if (!$user->company_id) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Create or assign a company before using subscription-protected features.'], 403);
            }

            return redirect('/companies')->withErrors(['subscription' => 'Create or assign a company before using subscription-protected features.']);
        }

        $sub = Subscription::where('company_id', $user->company_id)
            ->where('status', 'active')
            ->where('end_date','>=',Carbon::today())->first();

        if(!$sub) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Company subscription is missing or expired.'], 402);
            }

            return redirect('/expired');
        }

        return $next($request);
    }
}
