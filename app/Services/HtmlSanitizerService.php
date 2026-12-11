<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizerService
{
    /**
     * Exact HTML allowlist shared with the client-side sanitizer so letter prose
     * supports basic formatting without permitting scripts, links, or attributes.
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'p',
        'strong',
        'em',
        'blockquote',
        'ul',
        'ol',
        'li',
        'br',
    ];

    /**
     * @var array<string, string>
     */
    private const TAG_NORMALIZATION = [
        'b' => 'strong',
        'i' => 'em',
        'div' => 'p',
    ];

    /**
     * @var list<string>
     */
    private const DROPPED_SUBTREE_TAGS = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'svg',
        'math',
        'noscript',
    ];

    public function sanitizeLetterHtml(string $dirtyHtml): string
    {
        if (trim($dirtyHtml) === '') {
            return '';
        }

        $previousErrorSetting = libxml_use_internal_errors(true);

        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML(
            '<?xml encoding="utf-8" ?><div id="df-root">'.$dirtyHtml.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorSetting);

        $root = $document->getElementById('df-root');
        if (! $root instanceof DOMElement) {
            return e(strip_tags($dirtyHtml));
        }

        return $this->serializeChildren($root);
    }

    private function serializeChildren(DOMNode $parent): string
    {
        $output = '';

        foreach ($parent->childNodes as $child) {
            $output .= $this->serializeNode($child);
        }

        return $output;
    }

    private function serializeNode(DOMNode $node): string
    {
        if ($node->nodeType === XML_TEXT_NODE) {
            return htmlspecialchars($node->nodeValue ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        if (! $node instanceof DOMElement) {
            return '';
        }

        $rawTag = strtolower($node->tagName);

        if (in_array($rawTag, self::DROPPED_SUBTREE_TAGS, true)) {
            return '';
        }

        $normalizedTag = self::TAG_NORMALIZATION[$rawTag] ?? $rawTag;

        if (! in_array($normalizedTag, self::ALLOWED_TAGS, true)) {
            return $this->serializeChildren($node);
        }

        if ($normalizedTag === 'br') {
            return '<br>';
        }

        $innerHtml = $this->serializeChildren($node);

        return '<'.$normalizedTag.'>'.$innerHtml.'</'.$normalizedTag.'>';
    }
}
