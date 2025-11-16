<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Domain\Model\Enum;

/**
 * Enum ChangeFrequencyEnum
 *
 * @package Cahuk\SitemapGenerator\Domain\Model\Enum
 */
enum ChangeFrequencyEnum: string
{
    case Always = 'always';
    case Hourly = 'hourly';
    case Daily = 'daily';
    case Weekly = 'weekly';
    case Monthly = 'monthly';
    case Yearly = 'yearly';
    case Never = 'never';
}
