<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Renderer;

use Cahuk\SitemapGenerator\Domain\Model\Sitemap;

/**
 * Interface SitemapIndexRendererInterface
 *
 * @package Cahuk\SitemapGenerator\Domain\Renderer
 */
interface SitemapIndexRendererInterface
{
    /**
     * @param Sitemap $sitemapIndex
     *
     * @return string
     */
    public function renderIndex(Sitemap $sitemapIndex): string;
}
