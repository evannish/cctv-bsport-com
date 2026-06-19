<?php

/**
 * Site meta information utility.
 * Provides a structured way to manage and render site metadata.
 */

class SiteMeta
{
    /**
     * @var array<string, array<string, string>>
     */
    private array $metaStore = [];

    /**
     * Add or update metadata for a given page key.
     *
     * @param string $pageKey
     * @param array<string, string> $data
     * @return self
     */
    public function setPageMeta(string $pageKey, array $data): self
    {
        $this->metaStore[$pageKey] = $data;
        return $this;
    }

    /**
     * Get metadata for a specific page.
     *
     * @param string $pageKey
     * @return array<string, string>|null
     */
    public function getPageMeta(string $pageKey): ?array
    {
        return $this->metaStore[$pageKey] ?? null;
    }

    /**
     * Generate a short descriptive text for a page, using its title and keywords.
     *
     * @param string $pageKey
     * @param int $maxLength Maximum length of the description.
     * @return string
     */
    public function generateDescription(string $pageKey, int $maxLength = 120): string
    {
        $meta = $this->getPageMeta($pageKey);
        if ($meta === null) {
            return '';
        }

        $title = $meta['title'] ?? '';
        $keywords = $meta['keywords'] ?? '';

        $parts = array_filter([$title, $keywords]);
        $raw = implode(' — ', $parts);

        if (mb_strlen($raw) <= $maxLength) {
            return $raw;
        }

        return mb_substr($raw, 0, $maxLength - 3) . '...';
    }

    /**
     * Return all stored metadata for debugging or export.
     *
     * @return array<string, array<string, string>>
     */
    public function exportAll(): array
    {
        return $this->metaStore;
    }
}

// -----------------------------------------------------------------------------
// Example usage and sample data
// -----------------------------------------------------------------------------

$meta = new SiteMeta();

$meta->setPageMeta('home', [
    'title'    => 'b体育 — 精彩赛事直播平台',
    'keywords' => 'b体育, 体育直播, 在线赛事',
    'url'      => 'https://cctv-bsport.com',
]);

$meta->setPageMeta('about', [
    'title'    => '关于 b体育',
    'keywords' => 'b体育, 平台介绍, 体育资讯',
    'url'      => 'https://cctv-bsport.com/about',
]);

$meta->setPageMeta('contact', [
    'title'    => '联系 b体育 客服',
    'keywords' => 'b体育, 客服支持, 联系我们',
    'url'      => 'https://cctv-bsport.com/contact',
]);

// Generate description for home page
$homeDesc = $meta->generateDescription('home', 100);
$aboutDesc = $meta->generateDescription('about', 80);
$contactDesc = $meta->generateDescription('contact', 90);

// Output example (safe HTML)
echo "<h2>Site Meta Descriptions</h2>\n";
echo "<ul>\n";
echo "  <li><strong>Home:</strong> " . htmlspecialchars($homeDesc, ENT_QUOTES, 'UTF-8') . "</li>\n";
echo "  <li><strong>About:</strong> " . htmlspecialchars($aboutDesc, ENT_QUOTES, 'UTF-8') . "</li>\n";
echo "  <li><strong>Contact:</strong> " . htmlspecialchars($contactDesc, ENT_QUOTES, 'UTF-8') . "</li>\n";
echo "</ul>\n";

// Show raw structure (safe)
echo "<h3>Raw Meta Data</h3>\n";
echo "<pre>\n";
echo htmlspecialchars(print_r($meta->exportAll(), true), ENT_QUOTES, 'UTF-8');
echo "</pre>\n";