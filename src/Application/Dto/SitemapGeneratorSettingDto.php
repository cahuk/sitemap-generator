<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Application\Dto;

/**
 * Class SitemapGeneratorSettingDto
 *
 * @package Cahuk\SitemapGenerator\Application\Dto
 */
final class SitemapGeneratorSettingDto
{
    const string FILE_EXTENSION          = 'xml';
    const string FILE_NAME_INDEX_PATTERN = '%s.%s';
    const string FILE_NAME_PATTERN       = '%s%s.%s';
    const string ROOT_SITEMAP_INDEX_NAME = 'sitemap-index';
    private string $host;
    private string $fileNamePattern;
    private string $fileNameIndexPattern;
    private string $rootSitemapIndexName;

    /**
     * @param string $host https://example.com
     * @param string $rootSitemapIndexName
     * @param string $fileNamePattern
     * @param string $fileNameIndexPattern
     */
    public function __construct(
        string $host,
        string $rootSitemapIndexName = self::ROOT_SITEMAP_INDEX_NAME,
        string $fileNamePattern = self::FILE_NAME_PATTERN,
        string $fileNameIndexPattern = self::FILE_NAME_INDEX_PATTERN,
    ) {
        $this->setHost($host);
        $this->rootSitemapIndexName = $rootSitemapIndexName;
        $this->fileNamePattern      = $fileNamePattern;
        $this->fileNameIndexPattern = $fileNameIndexPattern;
    }

    /**
     * @return string
     */
    public function fileExt(): string
    {
        return self::FILE_EXTENSION;
    }

    /**
     * @return string
     */
    public function getFileNameIndexPattern(): string
    {
        return $this->fileNameIndexPattern;
    }

    /**
     * @param int $part
     *
     * @return string
     */
    public function getFileNamePattern(int $part = 0): string
    {
        return $this->fileNamePattern;
    }

    /**
     * @return string
     */
    public function getHost(): string
    {
        return $this->host;
    }

    /**
     * @return string
     */
    public function getRootSitemapIndexName(): string
    {
        return $this->rootSitemapIndexName;
    }

    /**
     * @param string $host
     *
     * @return void
     */
    private function setHost(string $host): void
    {
        $this->host = trim(trim($host, '/'));
    }
}
