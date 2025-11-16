<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\EntryProvider;

use Cahuk\SitemapGenerator\Domain\Model\UrlEntry;

/**
 * Interface UrlEntryProviderInterface
 *
 * @package Cahuk\SitemapGenerator\Domain\EntryProvider
 */
interface UrlEntryProviderInterface
{
    /**
     * @return string
     */
    public function getName(): string;

    /**
     * @return iterable<UrlEntry> yields UrlEntry objects (streaming)
     */
    public function getUrlEntry(): iterable;
}
