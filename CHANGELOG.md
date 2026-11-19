# Changelog

## 1.0.0 (unreleased)

- One package, `nebula/module-seo`, with one module, `Nebula_Seo`, made from
  `nebula/module-rich-snippets` and `nebula/module-sitemap-robots` (#1). No change in what a shop
  prints. Code moved to `Nebula\Seo\RichSnippets` and `Nebula\Seo\SitemapRobots`, templates to
  `Nebula_Seo::`. The earlier changelogs stay in those repositories.
- The AI crawlers robots.txt preset is split by purpose (#10). The AI crawlers preset now blocks
  training bots only. ChatGPT, Claude and Perplexity search can still read your shop. Use the per
  bot grid to block a search bot. Shops that had the old preset on are migrated to training blocked,
  search allowed. The bot list lives in `Model\RobotsTxt\AiCrawlers`; `anthropic-ai` is dropped.
- `nebula/module-seo-reviews-bridge` (`Nebula_SeoReviewsBridge`) replaces
  `nebula/module-reviews-rich-snippets-bridge`.
- Deprecated `Nebula_SitemapRobots` shim keeps `Nebula\SitemapRobots\Api\HreflangAlternatesProviderInterface`
  for the Nebula Pro sitemap bridge.
