<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Model;

/**
 * Class Sitemap
 *
 * @package Cahuk\SitemapGenerator\Domain\Model
 */
class Sitemap
{
    /** @var UrlEntry[] */
    private array  $urlEntries = [];
    private string $name;

    /**
     * @param UrlEntry ...$entries
     */
    public function __construct(string $name, UrlEntry ...$entries)
    {
        $this->name       = $name;
        $this->urlEntries = $entries;
    }

    /**
     * @param UrlEntry $urlEntry
     *
     * @return void
     */
    public function add(UrlEntry $urlEntry): void
    {
        $this->urlEntries[] = $urlEntry;
    }

    /**
     * @return int
     */
    public function count(): int
    {
        return count($this->urlEntries);
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /** @return UrlEntry[] */
    public function getUrlEntries(): array
    {
        return $this->urlEntries;
    }
}
