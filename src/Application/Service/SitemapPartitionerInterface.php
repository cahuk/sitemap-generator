<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Application\Service;

use Cahuk\SitemapGenerator\Domain\Model\Sitemap;

/**
 * Interface SitemapPartitionerInterface
 *
 * @package Cahuk\SitemapGenerator\Application\Service
 */
interface SitemapPartitionerInterface
{
    /**
     * @return iterable<Sitemap>
     */
    public function partition(): iterable;
}
