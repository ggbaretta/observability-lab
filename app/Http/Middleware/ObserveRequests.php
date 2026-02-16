<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ObserveRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, $next) {
        $start = microtime(true);
        $response = $next($request);
        $duration = microtime(true) - $start;

        app(\Spatie\Prometheus\Prometheus::class)
            ->addGauge('api_response_time_seconds')
            ->help('Tempo de resposta da API em segundos')
            ->set($duration);

        return $response;
    }
