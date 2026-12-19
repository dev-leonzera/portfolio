<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Strict-Transport-Security', 'max-age=63072000; includeSubDomains; preload');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=()');
        $devSources = app()->isLocal()
            ? ' http://localhost:5173 http://127.0.0.1:5173 http://[::1]:5173'
            : '';
        $devConnect = app()->isLocal()
            ? ' http://localhost:5173 http://127.0.0.1:5173 http://[::1]:5173 ws://localhost:5173 ws://127.0.0.1:5173 ws://[::1]:5173'
            : '';

        // CSP ajustado para Vite, fontes, Prism.js, CKEditor e imagens do storage
        $csp = "default-src 'self'; " .
               "script-src 'self' 'unsafe-inline' 'unsafe-eval'{$devSources} https://cdnjs.cloudflare.com https://cdn.ckeditor.com; " .
               "style-src 'self' 'unsafe-inline'{$devSources} https://fonts.googleapis.com https://fonts.bunny.net https://cdnjs.cloudflare.com; " .
               "font-src 'self' https://fonts.gstatic.com https://fonts.bunny.net data:; " .
               "img-src 'self' data: blob: https://via.placeholder.com https://images.unsplash.com https://avatars.githubusercontent.com https://cdn.simpleicons.org; " .
               "connect-src 'self'{$devConnect};";
        
        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
} 