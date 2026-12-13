<?php

namespace App\Models;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'ul', 'ol', 'li',
        'a', 'h2', 'h3', 'h4', 'blockquote', 'pre', 'code',
    ];

    private const DROP_WITH_CONTENT_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'noscript', 'template', 'head', 'title',
    ];

    protected $fillable = [
        'title',
        'title_id',
        'slug',
        'content',
        'content_id',
        'category',
        'category_id',
        'is_published',
        'views_count',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'views_count' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if (empty($post->slug) || $post->isDirty('title')) {
                $post->slug = static::generateUniqueSlug($post->title, $post->getKey());
            }
        });
    }

    protected static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($title) ?: 'post', 240, '');
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = Str::limit($base, 255 - strlen((string) $suffix) - 1, '').'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function getExcerptAttribute(): string
    {
        return Str::limit(strip_tags((string) $this->content), 150);
    }

    public function getExcerptIdAttribute(): string
    {
        $source = trim((string) $this->content_id) !== '' ? (string) $this->content_id : (string) $this->content;

        return Str::limit(strip_tags($source), 150);
    }

    public function getSafeContentAttribute(): string
    {
        return $this->sanitizeHtml((string) $this->content);
    }

    public function getSafeContentIdAttribute(): string
    {
        $source = trim((string) $this->content_id) !== '' ? (string) $this->content_id : (string) $this->content;

        return $this->sanitizeHtml($source);
    }

    private function sanitizeHtml(string $content): string
    {
        $raw = trim($content);
        if ($raw === '') {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $wrapped = '<!DOCTYPE html><html><body><div id="__root">'.$raw.'</div></body></html>';
        $loaded = $dom->loadHTML('<?xml encoding="UTF-8">' . $wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return e(strip_tags($raw));
        }

        $root = $dom->getElementById('__root');
        if (! $root) {
            return e(strip_tags($raw));
        }

        $this->sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return $output;
    }

    private function sanitizeNode(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if ($node instanceof DOMElement) {
                $tag = strtolower($node->tagName);

                if (in_array($tag, self::DROP_WITH_CONTENT_TAGS, true)) {
                    $parent->removeChild($node);
                    continue;
                }

                $this->sanitizeNode($node);

                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    while ($node->firstChild) {
                        $parent->insertBefore($node->firstChild, $node);
                    }
                    $parent->removeChild($node);
                    continue;
                }

                $this->sanitizeAttributes($node, $tag);
            } elseif ($node->nodeType === XML_COMMENT_NODE || $node->nodeType === XML_PI_NODE) {
                $parent->removeChild($node);
            }
        }
    }

    private function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $attrNames = [];
        foreach ($element->attributes as $attr) {
            $attrNames[] = $attr->name;
        }

        $safeHref = null;
        if ($tag === 'a' && $element->hasAttribute('href')) {
            $candidate = trim($element->getAttribute('href'));
            $normalized = preg_replace('/[\x00-\x20\x7f]+/', '', $candidate) ?? '';
            $scheme = strtolower((string) parse_url($normalized, PHP_URL_SCHEME));

            if ($normalized !== '' && ($scheme === '' || in_array($scheme, ['http', 'https', 'mailto'], true)) && ! str_starts_with($normalized, '//')) {
                $safeHref = $candidate;
            }
        }

        foreach ($attrNames as $name) {
            $element->removeAttribute($name);
        }

        if ($safeHref !== null) {
            $element->setAttribute('href', $safeHref);
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }
}
