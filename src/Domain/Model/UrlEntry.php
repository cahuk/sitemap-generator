<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Model;

use DateTimeImmutable;
use Cahuk\SitemapGenerator\Domain\Model\ValueObject\Url;
use Cahuk\SitemapGenerator\Domain\Model\ValueObject\Priority;
use Cahuk\SitemapGenerator\Domain\Model\ValueObject\ChangeFrequency;

/**
 * Class UrlEntry
 *
 * @package Cahuk\SitemapGenerator\Domain\Model
 */
final class UrlEntry
{
    private readonly Url                $url;
    private readonly ?DateTimeImmutable $lastModified;
    private readonly ?Priority          $priority;
    private readonly ?ChangeFrequency   $changeFreq;

    /**
     * @param Url                    $url
     * @param DateTimeImmutable|null $lastModified
     * @param Priority|null          $priority
     * @param ChangeFrequency|null   $changeFreq
     */
    public function __construct(
        Url $url,
        ?DateTimeImmutable $lastModified = null,
        ?Priority $priority = null,
        ?ChangeFrequency $changeFreq = null,
    ) {
        $this->url          = $url;
        $this->lastModified = $lastModified;
        $this->priority     = $priority;
        $this->changeFreq   = $changeFreq;
    }

    /**
     * @return ChangeFrequency|null
     */
    public function getChangeFreq(): ?ChangeFrequency
    {
        return $this->changeFreq;
    }

    /**
     * @return DateTimeImmutable|null
     */
    public function getLastModified(): ?DateTimeImmutable
    {
        return $this->lastModified;
    }

    /**
     * @return Priority|null
     */
    public function getPriority(): ?Priority
    {
        return $this->priority;
    }

    /**
     * @return Url
     */
    public function getUrl(): Url
    {
        return $this->url;
    }
}
