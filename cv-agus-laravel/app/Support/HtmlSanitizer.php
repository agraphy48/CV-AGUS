<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

/**
 * Minimal allowlist HTML sanitizer for content that did not pass through a trusted editor.
 *
 * Used on AI Writer/Editor output before it's stored on NewsArticle::content: that HTML is
 * produced by an LLM whose prompt embeds attacker-influenceable text (an RSS feed's title/summary -
 * see RssFeedService/ArticleWriterService). A poisoned feed could attempt prompt injection to make
 * the model emit <script>, event handler attributes, or javascript:/data: URLs, which the public
 * frontend then renders via dangerouslySetInnerHTML (src/pages/NewsDetailPage.tsx) - i.e. a stored
 * XSS path. This strips anything outside a small formatting allowlist rather than trying to blocklist
 * dangerous constructs.
 */
class HtmlSanitizer
{
    /** @var array<string, list<string>> tag => allowed attribute names */
    private const ALLOWED = [
        'p' => [],
        'br' => [],
        'strong' => [],
        'b' => [],
        'em' => [],
        'i' => [],
        'u' => [],
        'h2' => [],
        'h3' => [],
        'h4' => [],
        'ul' => [],
        'ol' => [],
        'li' => [],
        'blockquote' => [],
        'a' => ['href', 'title'],
        'img' => ['src', 'alt', 'title'],
        'figure' => [],
        'figcaption' => [],
        'table' => [],
        'thead' => [],
        'tbody' => [],
        'tr' => [],
        'td' => [],
        'th' => [],
        'span' => [],
    ];

    private const ALLOWED_URL_SCHEMES = ['http', 'https', 'mailto'];

    public static function sanitize(?string $html): string
    {
        $html = (string) $html;

        if (trim($html) === '') {
            return '';
        }

        $doc = new DOMDocument();
        libxml_use_internal_errors(true);
        // Wrap in a container so loadHTML doesn't invent <html>/<body> we'd have to strip back out,
        // and force UTF-8 interpretation. LIBXML_NONET blocks any network access during parsing
        // (defense in depth); no DTD/entity loading flags are set, so external entities are not
        // resolved (PHP/libxml already disables that substitution by default).
        $doc->loadHTML(
            '<?xml encoding="utf-8"?><div id="__root__">' . $html . '</div>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
        );
        libxml_clear_errors();

        $xpath = new DOMXPath($doc);
        $root = $xpath->query('//*[@id="__root__"]')->item(0);

        if (! $root) {
            return '';
        }

        self::cleanNode($doc, $root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }

    private static function cleanNode(DOMDocument $doc, DOMNode $node): void
    {
        // Snapshot children first - we mutate the tree (remove/replace) while iterating.
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (! array_key_exists($tag, self::ALLOWED)) {
                    // Disallowed tag (script, style, iframe, form, on*-bearing svg, etc.): drop the
                    // element entirely but keep rendering its text content in place, so legitimate
                    // copy isn't silently lost just because the model wrapped it oddly.
                    $text = $doc->createTextNode($child->textContent);
                    $node->replaceChild($text, $child);

                    continue;
                }

                self::stripDisallowedAttributes($child, self::ALLOWED[$tag]);
                self::cleanNode($doc, $child);
            }
            // Text/comment nodes: comments are dropped implicitly since saveHTML on the rebuilt
            // tree only walks nodes we kept; DOMDocument does not execute comment content anyway.
            elseif ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);
            }
        }
    }

    /**
     * @param list<string> $allowedAttrs
     */
    private static function stripDisallowedAttributes(DOMElement $el, array $allowedAttrs): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->nodeName);

            if (! in_array($name, $allowedAttrs, true)) {
                $el->removeAttribute($attr->nodeName);

                continue;
            }

            if (in_array($name, ['href', 'src'], true) && ! self::isSafeUrl($attr->nodeValue)) {
                $el->removeAttribute($attr->nodeName);
            }
        }

        // Force safe, non-tabnabbing behaviour on any surviving links rather than trusting the
        // model to have included/omitted rel itself.
        if (strtolower($el->tagName) === 'a' && $el->hasAttribute('href')) {
            $el->setAttribute('target', '_blank');
            $el->setAttribute('rel', 'noopener noreferrer nofollow');
        }
    }

    private static function isSafeUrl(string $url): bool
    {
        $url = trim($url);

        if ($url === '') {
            return false;
        }

        // Relative/root-relative URLs are fine (no scheme to abuse).
        if (! str_contains($url, ':') || str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, self::ALLOWED_URL_SCHEMES, true);
    }
}
