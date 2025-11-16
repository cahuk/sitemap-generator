<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Infrastructure\Renderer;


use Override;
use DOMDocument;
use DOMException;
use Cahuk\SitemapGenerator\Domain\Model\Sitemap;
use Cahuk\SitemapGenerator\Domain\Model\UrlEntry;
use Cahuk\SitemapGenerator\Domain\Renderer\SitemapRendererInterface;
use Cahuk\SitemapGenerator\Domain\Renderer\SitemapIndexRendererInterface;

/**
 * Class XmlSitemapRenderer
 *
 * @package Cahuk\SitemapGenerator\Infrastructure\Render
 */
final class XmlSitemapRenderer implements SitemapRendererInterface, SitemapIndexRendererInterface
{
    /**
     * @param Sitemap $sitemap
     *
     * @return string
     * @throws DOMException
     */
    #[Override]
    public function render(Sitemap $sitemap): string
    {
        $dom               = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $urlset = $dom->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $dom->appendChild($urlset);

        foreach ($sitemap->getUrlEntries() as $entry) {
            /** @var UrlEntry $entry */
            $urlNode = $dom->createElement('url');

            $loc = $dom->createElement('loc', (string)$entry->getUrl());
            $urlNode->appendChild($loc);

            if ($lm = $entry->getLastModified()) {
                $lastmod = $dom->createElement('lastmod', $lm->format(DATE_W3C));
                $urlNode->appendChild($lastmod);
            }

            if ($entry->getChangeFreq()) {
                $cf = $dom->createElement('changefreq', (string)$entry->getChangeFreq());
                $urlNode->appendChild($cf);
            }

            if ($entry->getPriority()) {
                $p = $dom->createElement('priority', number_format($entry->getPriority()->toFloat(), 1, '.', ''));
                $urlNode->appendChild($p);
            }

            $urlset->appendChild($urlNode);
        }

        return $dom->saveXML();
    }

    /**
     * @param Sitemap $sitemapIndex
     *
     * @return string
     * @throws DOMException
     */
    #[Override]
    public function renderIndex(Sitemap $sitemapIndex): string
    {
        $dom               = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $root = $dom->createElement('sitemapindex');
        $root->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $dom->appendChild($root);

        foreach ($sitemapIndex->getUrlEntries() as $entry) {
            $node = $dom->createElement('sitemap');

            $loc = $dom->createElement('loc', htmlspecialchars((string)$entry->getUrl(), ENT_XML1));
            $node->appendChild($loc);

            if ($lm = $entry->getLastModified()) {
                $lastmod = $dom->createElement('lastmod', $lm->format(DATE_W3C));
                $node->appendChild($lastmod);
            }

            $root->appendChild($node);
        }

        return $dom->saveXML();
    }
}
