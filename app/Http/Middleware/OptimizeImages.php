<?php

namespace App\Http\Middleware;

use Closure;

class OptimizeImages
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // Only optimize image responses
        if ($this->isImageResponse($response)) {
            $this->addImageOptimizationHeaders($response);
        }

        return $response;
    }

    /**
     * Check if the response is an image
     */
    private function isImageResponse($response): bool
    {
        $contentType = $response->headers->get('Content-Type', '');
        
        return strpos($contentType, 'image/') === 0;
    }

    /**
     * Add optimization headers for image responses
     */
    private function addImageOptimizationHeaders($response): void
    {
        // Add cache headers for images
        $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
        
        // Add ETag for better caching
        $etag = md5($response->getContent());
        $response->headers->set('ETag', '"' . $etag . '"');
        
        // Add compression hints
        $response->headers->set('Vary', 'Accept-Encoding');
        
        // Add security headers
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        
        // Suggest WebP format if supported
        if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'image/webp') !== false) {
            $response->headers->set('Content-Type', 'image/webp');
        }
    }
}