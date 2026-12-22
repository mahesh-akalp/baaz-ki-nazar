<?php

namespace App\Support;

use DOMComment;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

class HtmlSanitizer
{
    // allowed tag => allowed attributes
    private const KEEP = [
        'p' => [], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [],
        'h2' => [], 'h3' => [], 'blockquote' => [], 'ul' => [], 'ol' => [], 'li' => [],
        'a' => ['href', 'title'], 'img' => ['src', 'alt', 'title'],
        'figure' => [], // only valid embed placeholders survive (handled separately)
    ];

    // removed together with everything inside them
    private const DROP = [
        'script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea',
        'select', 'svg', 'math', 'link', 'meta', 'noscript', 'template', 'head', 'title',
    ];

    private const BLOCKS = ['p', 'ul', 'ol', 'li', 'h2', 'h3', 'blockquote', 'div', 'table', 'figure'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="rte-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = (new DOMXPath($dom))->query('//div[@id="rte-root"]')->item(0);
        if (!$root) {
            return '';
        }

        self::walk($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    /** True when there is no visible text, no image and no embed. */
    public static function isEmpty(string $html): bool
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[\s\x{00A0}]+/u', '', $text);

        return $text === '' && !preg_match('/<(img|figure)\b/i', $html);
    }

    private static function walk(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof DOMComment) {
                $parent->removeChild($node);
                continue;
            }
            if (!$node instanceof DOMElement) {
                continue; // text nodes are fine
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::DROP, true)) {
                $parent->removeChild($node);
                continue;
            }

            if (!isset(self::KEEP[$tag])) {
                if ($tag === 'div' && !self::hasBlockChild($node)) {
                    $node = self::rename($node, 'p');
                    $tag = 'p';
                } else {
                    self::unwrap($node, $parent);
                    continue;
                }
            }

            // Embed placeholder: <figure class="embed" data-embed="youtube" data-url="...">
            if ($tag === 'figure') {
                if (!$node->hasAttribute('data-embed')) {
                    self::unwrap($node, $parent); // an ordinary figure: keep its content only
                    continue;
                }
                $provider = strtolower($node->getAttribute('data-embed'));
                $parsed = EmbedRenderer::parse($node->getAttribute('data-url'));
                if (!$parsed || $parsed['provider'] !== $provider) {
                    $parent->removeChild($node);
                    continue;
                }
                while ($node->firstChild) {
                    $node->removeChild($node->firstChild);
                }
                foreach (iterator_to_array($node->attributes) as $attr) {
                    $node->removeAttribute($attr->name);
                }
                $node->setAttribute('class', 'embed');
                $node->setAttribute('data-embed', $parsed['provider']);
                $node->setAttribute('data-url', $parsed['url']);
                continue;
            }

            foreach (iterator_to_array($node->attributes) as $attr) {
                if (!in_array(strtolower($attr->name), self::KEEP[$tag], true)) {
                    $node->removeAttribute($attr->name);
                }
            }

            if ($tag === 'a') {
                $href = trim($node->getAttribute('href'));
                if (!self::safeUrl($href, true)) {
                    self::unwrap($node, $parent);
                    continue;
                }
                if (preg_match('#^https?://#i', $href)) {
                    $node->setAttribute('target', '_blank');
                    $node->setAttribute('rel', 'noopener noreferrer');
                }
            }

            if ($tag === 'img') {
                if (!self::safeUrl(trim($node->getAttribute('src')), false)) {
                    $parent->removeChild($node);
                    continue;
                }
                $node->setAttribute('loading', 'lazy');
            }

            self::walk($node);
        }
    }

    private static function safeUrl(string $url, bool $allowContact): bool
    {
        if ($url === '' || preg_match('/[\x00-\x1F\x7F]/', $url)) {
            return false;
        }
        $pattern = $allowContact
            ? '#^(https?://|mailto:|tel:|/(?!/)|\#)#i'
            : '#^(https?://|/(?!/))#i';

        return (bool) preg_match($pattern, $url);
    }

    private static function hasBlockChild(DOMElement $el): bool
    {
        foreach ($el->childNodes as $child) {
            if ($child instanceof DOMElement && in_array(strtolower($child->tagName), self::BLOCKS, true)) {
                return true;
            }
        }
        return false;
    }

    private static function rename(DOMElement $node, string $name): DOMElement
    {
        $new = $node->ownerDocument->createElement($name);
        while ($node->firstChild) {
            $new->appendChild($node->firstChild);
        }
        $node->parentNode->replaceChild($new, $node);
        return $new;
    }

    private static function unwrap(DOMElement $node, DOMNode $parent): void
    {
        self::walk($node);
        while ($node->firstChild) {
            $parent->insertBefore($node->firstChild, $node);
        }
        $parent->removeChild($node);
    }
}