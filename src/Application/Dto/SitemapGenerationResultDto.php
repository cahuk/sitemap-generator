<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Application\Dto;

use Override;
use DateTimeImmutable;
use Cahuk\SitemapGenerator\Application\Service\SitemapGenerationResultDtoInterface;

/**
 * Class SitemapGenerationResultDto
 *
 * @package Cahuk\SitemapGenerator\Application\Dto
 */
final class SitemapGenerationResultDto implements SitemapGenerationResultDtoInterface
{
    private int    $urlCount;
    private float  $duration;
    private array  $fileNames;
    private string $path;
    private int    $memoryPeakUsageBytes;
    private int    $memoryUsedBytes;

    /**
     * @param string $path
     * @param int    $urlCount
     * @param float  $duration
     * @param array  $fileNames
     * @param int    $memoryPeakUsageBytes
     * @param int    $memoryUsedBytes
     */
    public function __construct(
        string $path,
        int $urlCount = 0,
        float $duration = 0,
        array $fileNames = [],
        int $memoryPeakUsageBytes = 0,
        int $memoryUsedBytes = 0,
    ) {
        $this->path                 = $path;
        $this->urlCount             = $urlCount;
        $this->duration             = $duration;
        $this->fileNames            = $fileNames;
        $this->memoryPeakUsageBytes = $memoryPeakUsageBytes;
        $this->memoryUsedBytes      = $memoryUsedBytes;
    }

    /**
     * @return DateTimeImmutable
     */
    #[Override]
    public function generatedAt(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }

    /**
     * @return float
     */
    #[Override]
    public function getDuration(): float
    {
        return $this->duration;
    }

    /**
     * @return array
     */
    public function getFileNames(): array
    {
        return $this->fileNames;
    }

    /**
     * @return int
     */
    #[Override]
    public function getMemoryPeakUsageBytes(): int
    {
        return $this->memoryPeakUsageBytes;
    }

    /**
     * @return int
     */
    #[Override]
    public function getMemoryUsedBytes(): int
    {
        return $this->memoryUsedBytes;
    }

    /**
     * @return string
     */
    #[Override]
    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @return int
     */
    #[Override]
    public function getUrlCount(): int
    {
        return $this->urlCount;
    }
}
