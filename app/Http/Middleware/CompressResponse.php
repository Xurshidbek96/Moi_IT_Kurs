<?php

namespace App\Http\Middleware;

use Closure;

class CompressResponse
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // Only compress if the client accepts gzip encoding
        if ($this->shouldCompress($request, $response)) {
            $this->compressResponse($response);
        }

        return $response;
    }

    /**
     * Determine if the response should be compressed
     */
    private function shouldCompress($request, $response): bool
    {
        // Check if client accepts gzip
        $acceptEncoding = $request->header('Accept-Encoding', '');
        if (!str_contains($acceptEncoding, 'gzip')) {
            return false;
        }

        // Don't compress if already compressed
        if ($response->headers->has('Content-Encoding')) {
            return false;
        }

        // Only compress text-based content
        $contentType = $response->headers->get('Content-Type', '');
        $compressibleTypes = [
            'text/',
            'application/json',
            'application/javascript',
            'application/xml',
            'application/rss+xml',
            'application/atom+xml',
        ];

        foreach ($compressibleTypes as $type) {
            if (str_starts_with($contentType, $type)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Compress the response content
     */
    private function compressResponse($response): void
    {
        $content = $response->getContent();
        
        // Only compress if content is large enough
        if (strlen($content) < 1024) {
            return;
        }

        $compressed = gzencode($content, 6);
        
        if ($compressed !== false) {
            $response->setContent($compressed);
            $response->headers->set('Content-Encoding', 'gzip');
            $response->headers->set('Content-Length', strlen($compressed));
            $response->headers->set('Vary', 'Accept-Encoding');
        }
    }
}