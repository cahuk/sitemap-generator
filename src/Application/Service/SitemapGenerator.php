<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Application\Service;

use DateTimeImmutable;
use Cahuk\SitemapGenerator\Domain\Model\UrlEntry;
use Cahuk\SitemapGenerator\Domain\Model\ValueObject\Url;
use Cahuk\SitemapGenerator\Domain\Factory\SitemapFactory;
use Cahuk\SitemapGenerator\Application\Dto\SitemapGenerationResultDto;
use Cahuk\SitemapGenerator\Application\Dto\SitemapGeneratorSettingDto;
use Cahuk\SitemapGenerator\Domain\Repository\SitemapRepositoryInterface;

/**
 * Class SitemapGenerator
 *
 * @package Cahuk\SitemapGenerator\Application\Service
 */
final class SitemapGenerator
{
    /**
     * @param SitemapRepositoryInterface  $repository
     * @param SitemapGeneratorSettingDto  $generatorSetting
     * @param SitemapPartitionerInterface $partitioner
     */
    public function __construct(
        public readonly SitemapRepositoryInterface $repository,
        public readonly SitemapGeneratorSettingDto $generatorSetting,
        public readonly SitemapPartitionerInterface $partitioner,
    ) {
    }

    /**
     * @return SitemapGenerationResultDtoInterface
     */
    public function generateSitemap(): SitemapGenerationResultDtoInterface
    {
        $start       = microtime(true);
        $startMemory = memory_get_usage(true);

        /** @var UrlEntry[] $generated */
        $generated = [];
        $fileNames = [];
        $urlCount  = 0;

        $i = 0;
        foreach ($this->partitioner->partition() as $sitemap) {
            $sourceName ??= $sitemap->getName();
            // reset counter for new sitemap provider
            if ($sourceName !== $sitemap->getName()) {
                $i          = 0;
                $sourceName = $sitemap->getName();
            }
            $urlCount += $sitemap->count();

            $pattern  = $this->generatorSetting->getFileNamePattern($i);
            $filename = sprintf(
                $pattern,
                $sourceName,
                0 === $i ? '' : "-{$i}",
                $this->generatorSetting->fileExt(),
            );
            $this->repository->save($sitemap, $filename);
            $generated[] = new UrlEntry(
                url         : new Url(sprintf('%s/%s', $this->generatorSetting->getHost(), $filename)),
                lastModified: new DateTimeImmutable(),
            );

            $i++;
            $fileNames[] = $filename;
        }

        if (count($generated) > 1) {
            $indexFilename = sprintf(
                $this->generatorSetting->getFileNameIndexPattern(),
                $this->generatorSetting->getRootSitemapIndexName(),
                $this->generatorSetting->fileExt()
            );
            $indexSitemap  = SitemapFactory::createSitemap($indexFilename, ...$generated);
            $this->repository->saveIndex($indexSitemap, $indexFilename);
        }

        $end = microtime(true);

        return new SitemapGenerationResultDto(
            path                : $this->repository->getBasePath(),
            urlCount            : $urlCount,
            duration            : $end - $start,
            fileNames           : $fileNames,
            memoryPeakUsageBytes: memory_get_peak_usage(true),
            memoryUsedBytes     : memory_get_usage(true) - $startMemory,
        );
    }
}
