<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Model\ValueObject;

use Cahuk\SitemapGenerator\Domain\Model\Enum\ChangeFrequencyEnum;

/**
 * Class ChangeFrequency
 *
 * @package Cahuk\SitemapGenerator\Domain\Model\ValueObject
 */
final class ChangeFrequency
{
    private readonly ChangeFrequencyEnum $frequency;

    /**
     * @param ChangeFrequencyEnum $frequency
     */
    public function __construct(
        ChangeFrequencyEnum $frequency,
    ) {
        $this->frequency = $frequency;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->frequency->value;
    }
}
