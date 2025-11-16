<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Application\Service;

use DateTimeImmutable;

/**
 * Interface SitemapGenerationResultDtoInterface
 *
 * @package Cahuk\SitemapGenerator\Application\Service
 */
interface SitemapGenerationResultDtoInterface
{
    /**
     * @return DateTimeImmutable
     */
    public function generatedAt(): DateTimeImmutable;

    /**
     * How long did the generation last
     *
     * @return float seconds
     */
    public function getDuration(): float;

    /**
     * @return string[]
     */
    public function getFileNames(): array;

    /**
     * @return int
     */
    public function getMemoryPeakUsageBytes(): int;

    /**
     * @return int
     */
    public function getMemoryUsedBytes(): int;

    /**
     * @return string
     */
    public function getPath(): string;

    /**
     * @return int
     */
    public function getUrlCount(): int;
}
