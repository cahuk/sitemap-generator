<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Infrastructure\EntryProvider;

use Override;
use Exception;
use DateTimeImmutable;
use Cahuk\SitemapGenerator\Domain\Model\UrlEntry;
use Cahuk\SitemapGenerator\Domain\Model\ValueObject\Url;
use Cahuk\SitemapGenerator\Domain\Model\ValueObject\Priority;
use Cahuk\SitemapGenerator\Domain\Model\Enum\ChangeFrequencyEnum;
use Cahuk\SitemapGenerator\Domain\Model\ValueObject\ChangeFrequency;
use Cahuk\SitemapGenerator\Domain\EntryProvider\UrlEntryProviderInterface;

/**
 * Class ArrayUrlEntryProvider
 *
 * @package Cahuk\SitemapGenerator\Infrastructure\EntryProvider
 */
final class ArrayUrlEntryProvider implements UrlEntryProviderInterface
{
    /** @var string */
    private string $name;

    /** @var array<string, array{lastModified?: string, changeFreq?: string, priority?: float}> */
    private array                $urlEntryData;
    private ?float               $defPriority;
    private ?DateTimeImmutable   $defLastModified;
    private ?ChangeFrequencyEnum $defChangeFreq;

    /**
     * $items example:
     * [
     *   'https://example.com/' => ['lastModified' => '2025-01-01', 'priority' => 0.8, 'changeFreq' => 'daily'],
     *   'https://example.com/about' => []
     * ]
     *
     * @param string                   $name
     * @param array                    $urlEntryData
     * @param float|null               $defPriority     default priority
     * @param DateTimeImmutable|null   $defLastModified default last modified
     * @param ChangeFrequencyEnum|null $defChangeFreq   default change frequency
     */
    public function __construct(
        string $name,
        array $urlEntryData,
        ?float $defPriority = null,
        ?DateTimeImmutable $defLastModified = null,
        ?ChangeFrequencyEnum $defChangeFreq = null,

    ) {
        $this->name            = $name;
        $this->urlEntryData    = $urlEntryData;
        $this->defPriority     = $defPriority;
        $this->defLastModified = $defLastModified;
        $this->defChangeFreq   = $defChangeFreq;
    }

    /**
     * @return string
     */
    #[Override]
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return iterable<UrlEntry>
     * @throws Exception
     */
    #[Override]
    public function getUrlEntry(): iterable
    {
        foreach ($this->urlEntryData as $url => $meta) {
            $urlVo = new Url($url);

            $priority = isset($meta['priority']) ? new Priority(
                (float)$meta['priority']
            ) : ($this->defPriority ? new Priority($this->defPriority) : null);

            $last = isset($meta['lastModified']) ? new DateTimeImmutable(
                $meta['lastModified']
            ) : $this->defLastModified;

            $changeFreq = isset($meta['changeFreq']) ? new ChangeFrequency(
                ChangeFrequencyEnum::from($meta['changeFreq'])
            ) : ($this->defChangeFreq ? new ChangeFrequency($this->defChangeFreq) : null);

            yield new UrlEntry(
                url         : $urlVo,
                lastModified: $last,
                priority    : $priority,
                changeFreq  : $changeFreq,
            );
        }
    }
}
