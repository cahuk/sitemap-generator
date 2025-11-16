<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Application\Service;

use Override;
use Exception;
use Cahuk\SitemapGenerator\Domain\Factory\SitemapFactory;
use Cahuk\SitemapGenerator\Domain\EntryProvider\UrlEntryProviderInterface;

/**
 * Class SitemapPartitioner
 *
 * @package Cahuk\SitemapGenerator\Application\Service
 */
final class SitemapPartitioner implements SitemapPartitionerInterface
{
    /** @var int */
    public readonly int $maxUrlsPerSitemap;
    /** @var UrlEntryProviderInterface[] */
    private array $entriesProviders;

    /**
     * @param int                       $maxUrlsPerSitemap
     * @param UrlEntryProviderInterface ...$entriesProviders
     */
    public function __construct(
        int $maxUrlsPerSitemap = 50000,
        UrlEntryProviderInterface ...$entriesProviders,
    ) {
        $this->maxUrlsPerSitemap = $maxUrlsPerSitemap;
        $this->entriesProviders  = $entriesProviders;
    }

    /**
     * @return iterable
     * @throws Exception
     */
    #[Override]
    public function partition(): iterable
    {
        foreach ($this->entriesProviders as $entryProvider) {
            $sitemap = SitemapFactory::createSitemap(name: $entryProvider->getName());
            foreach ($entryProvider->getUrlEntry() as $urlEntry) {
                $sitemap->add($urlEntry);

                if ($sitemap->count() >= $this->maxUrlsPerSitemap) {
                    yield $sitemap;
                    $sitemap = SitemapFactory::createSitemap($entryProvider->getName());
                }
            }

            // if the sitemap is still not empty
            if ($sitemap->count() > 0) {
                yield $sitemap;
            }
        }
    }
}
