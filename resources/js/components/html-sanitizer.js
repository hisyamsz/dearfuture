const ALLOWED_TAGS = new Set([
    'p',
    'strong',
    'em',
    'blockquote',
    'ul',
    'ol',
    'li',
    'br',
]);

const TAG_NORMALIZATION = {
    b: 'strong',
    i: 'em',
    div: 'p',
};

const DROPPED_SUBTREE_TAGS = new Set([
    'script',
    'style',
    'iframe',
    'object',
    'embed',
    'svg',
    'math',
    'noscript',
]);

function escapeHtml(text) {
    return text
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
}

function serializeNode(node) {
    if (node.nodeType === Node.TEXT_NODE) {
        return escapeHtml(node.textContent || '');
    }

    if (node.nodeType !== Node.ELEMENT_NODE) {
        return '';
    }

    const rawTag = node.tagName.toLowerCase();

    if (DROPPED_SUBTREE_TAGS.has(rawTag)) {
        return '';
    }

    const normalizedTag = TAG_NORMALIZATION[rawTag] || rawTag;
    const childHtml = Array.from(node.childNodes).map(serializeNode).join('');

    if (!ALLOWED_TAGS.has(normalizedTag)) {
        return childHtml;
    }

    if (normalizedTag === 'br') {
        return '<br>';
    }

    return `<${normalizedTag}>${childHtml}</${normalizedTag}>`;
}

/**
 * Sanitizes letter prose HTML to the exact DearFuture allowlist:
 * p, strong, em, blockquote, ul, ol, li, br — with zero attributes permitted.
 */
export function sanitizeLetterHtml(dirtyHtml) {
    if (!dirtyHtml || !dirtyHtml.trim()) {
        return '';
    }

    const parser = new DOMParser();
    const doc = parser.parseFromString(`<div>${dirtyHtml}</div>`, 'text/html');
    const root = doc.body.firstElementChild;

    if (!root) {
        return escapeHtml(dirtyHtml);
    }

    return Array.from(root.childNodes).map(serializeNode).join('');
}
