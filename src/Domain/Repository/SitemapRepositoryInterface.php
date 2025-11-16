<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Repository;

use Cahuk\SitemapGenerator\Domain\Model\Sitemap;

/**
 * Interface SitemapRepositoryInterface
 *
 * @package Cahuk\SitemapGenerator\Domain\Repository
 */
interface SitemapRepositoryInterface
{
    /**
     * @return string
     */
    public function getBasePath(): string;

    /**
     * @param Sitemap $sitemap
     * @param string  $path
     *
     * @return void
     */
    public function save(Sitemap $sitemap, string $path): void;

    /**
     * @param Sitemap $indexSitemap
     * @param string  $path
     *
     * @return void
     */
    public function saveIndex(Sitemap $indexSitemap, string $path): void;
}
