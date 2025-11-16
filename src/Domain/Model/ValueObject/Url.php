<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Model\ValueObject;

/**
 * Class Url
 *
 * @package Cahuk\SitemapGenerator\Domain\Model\ValueObject
 */
final class Url
{
    /**
     * @param string $value
     */
    public function __construct(
        private string $value,
    ) {
        $value       = trim($value);
        $this->value = $value;

        if (!filter_var($this->value, FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException(sprintf('Invalid URL: %s', $value));
        }
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->value;
    }
}
