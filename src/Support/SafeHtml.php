<?php

declare(strict_types=1);

namespace Osfermedrano\CmsBlocks\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Limpia HTML de editores (Quill) con una lista blanca de etiquetas y atributos.
 */
final class SafeHtml
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li', 'h2', 'h3', 'h4',
        'blockquote', 'a', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'span',
    ];

    private const ALLOWED_ATTRIBUTES = ['href', 'colspan', 'rowspan'];

    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $doc = new DOMDocument;
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div>'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $doc->getElementsByTagName('div')->item(0);
        if ($root === null) {
            return '';
        }

        self::sanitizeChildren($root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }

        return $out;
    }

    private static function sanitizeChildren(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed'], true)) {
                    $node->removeChild($child);

                    continue;
                }

                self::sanitizeChildren($child);

                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);

                    continue;
                }

                foreach (iterator_to_array($child->attributes ?? []) as $attr) {
                    $name = strtolower($attr->name);
                    if (! in_array($name, self::ALLOWED_ATTRIBUTES, true)
                        || ($name === 'href' && ! preg_match('#^(https?://|mailto:|/|\#)#i', trim($attr->value)))) {
                        $child->removeAttribute($attr->name);
                    }
                }

                if ($tag === 'a' && $child->hasAttribute('href') && preg_match('#^https?://#i', $child->getAttribute('href'))) {
                    $child->setAttribute('rel', 'noopener noreferrer');
                    $child->setAttribute('target', '_blank');
                }
            } elseif ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);
            }
        }
    }
}
