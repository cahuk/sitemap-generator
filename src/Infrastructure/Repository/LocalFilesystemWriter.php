<?php

declare(strict_types = 1);

namespace Cahuk\SitemapGenerator\Infrastructure\Repository;

use Override;
use RuntimeException;
use Cahuk\SitemapGenerator\Domain\Model\Sitemap;
use Cahuk\SitemapGenerator\Domain\Renderer\SitemapRendererInterface;
use Cahuk\SitemapGenerator\Domain\Repository\SitemapRepositoryInterface;
use Cahuk\SitemapGenerator\Domain\Renderer\SitemapIndexRendererInterface;

/**
 * Class LocalFilesystemWriter
 *
 * @package Cahuk\SitemapGenerator\Infrastructure\Repository
 */
final class LocalFilesystemWriter implements SitemapRepositoryInterface
{
    private string                         $basePath;
    private SitemapRendererInterface       $renderer;
    private ?SitemapIndexRendererInterface $indexRenderer;

    /**
     * @param string                             $basePath
     * @param SitemapRendererInterface           $renderer
     * @param SitemapIndexRendererInterface|null $indexRenderer
     */
    public function __construct(
        string $basePath,
        SitemapRendererInterface $renderer,
        ?SitemapIndexRendererInterface $indexRenderer = null,
    ) {
        $this->basePath      = rtrim($basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $this->renderer      = $renderer;
        $this->indexRenderer = $indexRenderer;
    }

    /**
     * @return string
     */
    #[\Override]
    public function getBasePath(): string
    {
        return $this->basePath;
    }

    /**
     * @param Sitemap $sitemap
     * @param string  $path
     *
     * @return void
     */
    #[Override]
    public function save(Sitemap $sitemap, string $path): void
    {
        $tmp   = $this->basePath . $path . '.tmp';
        $final = $this->basePath . $path;

        $content = $sitemap->count() === 0
            ? '<!-- empty sitemap -->'
            : $this->renderer->render($sitemap);

        file_put_contents($tmp, $content);
        rename($tmp, $final);
    }

    /**
     * @param Sitemap $indexSitemap
     * @param string  $path
     *
     * @return void
     */
    #[Override]
    public function saveIndex(Sitemap $indexSitemap, string $path): void
    {
        if ($this->indexRenderer === null) {
            throw new RuntimeException('SitemapIndexRendererInterface is required to save index.');
        }

        $tmp   = $this->basePath . $path . '.tmp';
        $final = $this->basePath . $path;

        $content = $indexSitemap->count() === 0
            ? '<!-- empty sitemap index -->'
            : $this->indexRenderer->renderIndex($indexSitemap);

        file_put_contents($tmp, $content);
        rename($tmp, $final);
    }
}
