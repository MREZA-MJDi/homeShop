<?php

namespace App\Support\Storefront;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'strong', 'b', 'em', 'i',
        'u', 'blockquote', 'a', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'hr',
        'img', 'figure', 'figcaption', 'sup', 'sub', 'span', 'div',
    ];

    public static function clean(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        if (!class_exists(DOMDocument::class)) {
            return e(strip_tags($html));
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?><div id="rezhome-safe-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('rezhome-safe-root');
        if (!$root) {
            return '';
        }

        self::sanitizeChildren($root);

        $result = '';
        foreach ($root->childNodes as $child) {
            $result .= $document->saveHTML($child);
        }

        return $result;
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof DOMText) {
                continue;
            }

            if (!$child instanceof DOMElement) {
                $parent->removeChild($child);
                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'video', 'audio', 'source', 'link', 'meta'], true)) {
                $parent->removeChild($child);
                continue;
            }

            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                self::sanitizeChildren($child);
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            $allowedAttributes = match ($tag) {
                'a' => ['href', 'target', 'title'],
                'img' => ['src', 'alt', 'title', 'width', 'height', 'loading'],
                'td', 'th' => ['colspan', 'rowspan'],
                default => [],
            };

            $attributes = [];
            foreach ($child->attributes as $attribute) {
                $attributes[] = $attribute->name;
            }

            foreach ($attributes as $attribute) {
                if (!in_array(strtolower($attribute), $allowedAttributes, true)) {
                    $child->removeAttribute($attribute);
                }
            }

            if ($tag === 'a') {
                $href = trim($child->getAttribute('href'));
                if (!self::safeUrl($href, false)) {
                    $child->removeAttribute('href');
                }
                if ($child->getAttribute('target') === '_blank') {
                    $child->setAttribute('rel', 'noopener noreferrer');
                } else {
                    $child->removeAttribute('target');
                }
            }

            if ($tag === 'img') {
                $src = trim($child->getAttribute('src'));
                if (!self::safeUrl($src, true)) {
                    $parent->removeChild($child);
                    continue;
                }
                $child->setAttribute('loading', 'lazy');
            }

            self::sanitizeChildren($child);
        }
    }

    private static function safeUrl(string $url, bool $image): bool
    {
        if ($url === '' || preg_match('/[\x00-\x20]/', $url)) {
            return false;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return !$image || str_starts_with($url, '/storage/');
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return $image
            ? in_array($scheme, ['http', 'https'], true)
            : in_array($scheme, ['http', 'https', 'mailto', 'tel'], true);
    }
}
