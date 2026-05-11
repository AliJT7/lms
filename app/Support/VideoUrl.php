<?php

namespace App\Support;

final class VideoUrl
{
    /**
     * Convert common YouTube URL formats into an embeddable URL.
     * Returns the original URL if it can't be converted.
     */
    public static function toEmbeddable(?string $url): ?string
    {
        if (!$url) {
            return $url;
        }

        $url = trim($url);
        $parts = parse_url($url);
        if (!$parts || empty($parts['host'])) {
            return $url;
        }

        $host = strtolower($parts['host']);
        $path = $parts['path'] ?? '';
        $query = $parts['query'] ?? '';

        // youtu.be/<id>
        if ($host === 'youtu.be') {
            $id = ltrim($path, '/');
            return $id ? "https://www.youtube.com/embed/{$id}" : $url;
        }

        // youtube.com/watch?v=<id>
        if (str_ends_with($host, 'youtube.com')) {
            if (str_starts_with($path, '/embed/')) {
                return $url;
            }

            if ($path === '/watch') {
                parse_str($query, $params);
                $id = $params['v'] ?? null;
                return $id ? "https://www.youtube.com/embed/{$id}" : $url;
            }

            // youtube.com/shorts/<id>
            if (str_starts_with($path, '/shorts/')) {
                $id = trim(substr($path, strlen('/shorts/')), '/');
                return $id ? "https://www.youtube.com/embed/{$id}" : $url;
            }
        }

        return $url;
    }
}

