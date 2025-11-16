<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Renderer;

use Cahuk\SitemapGenerator\Domain\Model\Sitemap;

/**
 * Interface SitemapRendererInterface
 *
 * @package Cahuk\SitemapGenerator\Domain\Renderer
 */
interface SitemapRendererInterface
{
    /**
     * @param Sitemap $sitemap
     *
     * @return string
     */
    public function render(Sitemap $sitemap): string;
}
