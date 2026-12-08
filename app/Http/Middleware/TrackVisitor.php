<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\VisitorMetric;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->runningUnitTests()) {
            return $next($request);
        }

        $pageName = $request->route() ? $request->route()->getName() : 'unknown';
        
        if ($pageName && $pageName !== 'unknown') {
            $record = VisitorMetric::firstOrCreate(
                ['page_name' => $pageName, 'date' => now()->toDateString()],
                ['views' => 0]
            );
            $record->increment('views');
        }

        return $next($request);
    }
}
