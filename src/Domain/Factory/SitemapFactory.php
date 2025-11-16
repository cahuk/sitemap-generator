<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Factory;

use Cahuk\SitemapGenerator\Domain\Model\Sitemap;
use Cahuk\SitemapGenerator\Domain\Model\UrlEntry;

/**
 * Class SitemapFactory
 *
 * @package Cahuk\SitemapGenerator\Domain\Factory
 */
final class SitemapFactory
{
    /**
     * @param string   $name
     * @param UrlEntry ...$entries
     *
     * @return Sitemap
     */
    public static function createSitemap(string $name, UrlEntry ...$entries): Sitemap
    {
        return new Sitemap($name, ...$entries);
    }
}
