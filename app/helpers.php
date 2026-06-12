<?php

use App\Models\PageContent;
use Illuminate\Support\Facades\Cache;

if (!function_exists('content')) {
    /**
     * Retrieve a dynamic page content value by its key.
     *
     * @param string $key
     * @param string $default
     * @return string
     */
    function content($key, $default = '')
    {
        // Cache the entire table forever. Clear cache when a setting is updated.
        $contents = Cache::rememberForever('page_contents', function () {
            return PageContent::pluck('value', 'key')->toArray();
        });

        return sanitize_content_value((string) ($contents[$key] ?? $default));
    }
}

if (!function_exists('sanitize_content_value')) {
    function sanitize_content_value(string $value): string
    {
        if ($value === '' || !str_contains($value, '<')) {
            return $value;
        }

        $allowedTags = ['br', 'p', 'strong', 'b', 'em', 'i', 'span', 'ul', 'ol', 'li', 'a'];
        $allowedAttributes = [
            'a' => ['href', 'title', 'target', 'rel'],
            'span' => ['class'],
        ];

        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="UTF-8"><div>' . $value . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $cleanNode = function (DOMNode $node) use (&$cleanNode, $allowedTags, $allowedAttributes): void {
            if ($node instanceof DOMElement) {
                $tag = strtolower($node->tagName);

                if ($tag !== 'div' && !in_array($tag, $allowedTags, true)) {
                    $text = $node->ownerDocument->createTextNode($node->textContent ?? '');
                    $node->parentNode?->replaceChild($text, $node);
                    return;
                }

                for ($i = $node->attributes->length - 1; $i >= 0; $i--) {
                    $attribute = $node->attributes->item($i);
                    $name = strtolower($attribute->name);
                    $value = $attribute->value;
                    $allowedForTag = $allowedAttributes[$tag] ?? [];

                    if (!in_array($name, $allowedForTag, true) || str_starts_with($name, 'on')) {
                        $node->removeAttribute($name);
                        continue;
                    }

                    if ($name === 'href' && !preg_match('/^(https?:|mailto:|tel:|#|\/)/i', $value)) {
                        $node->removeAttribute($name);
                    }

                    if ($name === 'target' && $value === '_blank') {
                        $node->setAttribute('rel', 'noopener noreferrer');
                    }
                }
            }

            foreach (iterator_to_array($node->childNodes) as $child) {
                $cleanNode($child);
            }
        };

        $cleanNode($dom->documentElement);

        $html = '';
        foreach ($dom->documentElement->childNodes as $child) {
            $html .= $dom->saveHTML($child);
        }

        return $html;
    }
}

if (!function_exists('service_icon_svg')) {
    function service_icon_svg(?string $icon = null): string
    {
        $icons = [
            'structural-engineering' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 10h.01M15 10h.01"/></svg>',
            'heavy-civil-works' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 17h16M6 17l2-8h8l2 8M9 9V5h6v4M8 21h.01M16 21h.01"/></svg>',
            'design-build' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3h6l2 4-5 14L7 7l2-4ZM4 7h16M9 14h6"/></svg>',
            'equipment' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16h7l6-8h3M6 16a2 2 0 104 0 2 2 0 00-4 0Zm9 0a2 2 0 104 0 2 2 0 00-4 0ZM3 12h5"/></svg>',
            'safety' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3Zm-3 9 2 2 4-5"/></svg>',
            'planning' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>',
        ];

        return $icons[$icon] ?? '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>';
    }
}

if (!function_exists('media_url')) {
    function media_url(?string $path, string $fallback = ''): string
    {
        if (!$path) {
            return asset($fallback);
        }

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, 'assets/')) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }
}
