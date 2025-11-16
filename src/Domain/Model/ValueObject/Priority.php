<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Model\ValueObject;

/**
 * Class Priority
 *
 * @package Cahuk\SitemapGenerator\Domain\Model\ValueObject
 */
final class Priority
{
    private float $value;

    /**
     * @param float $value
     */
    public function __construct(
        float $value,
    ) {
        $this->value = $value;
        if ($value < 0.0 || $value > 1.0) {
            throw new \InvalidArgumentException('Priority must be between 0.0 and 1.0');
        }
        $this->value = $value;
    }

    /**
     * @return float
     */
    public function toFloat(): float
    {
        return $this->value;
    }
}
