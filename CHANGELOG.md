# Changelog

## 1.0.0 (unreleased)

- One package, `nebula/module-seo`, with one module, `Nebula_Seo`, made from
  `nebula/module-rich-snippets` and `nebula/module-sitemap-robots` (#1). No change in what a shop
  prints. Code moved to `Nebula\Seo\RichSnippets` and `Nebula\Seo\SitemapRobots`, templates to
  `Nebula_Seo::`. The earlier changelogs stay in those repositories.
- `nebula/module-seo-reviews-bridge` (`Nebula_SeoReviewsBridge`) replaces
  `nebula/module-reviews-rich-snippets-bridge`.
- Deprecated `Nebula_SitemapRobots` shim keeps `Nebula\SitemapRobots\Api\HreflangAlternatesProviderInterface`
  for the Nebula Pro sitemap bridge.
- Search results pages are now NOINDEX,FOLLOW by default. Turn off under Nebula > SEO > Search
  results if you rely on indexed search pages (#4). One robots pool decides every page's robots
  value and the sitemap's NOINDEX exclusion, with a documented precedence; the CMS 404 page and
  `?filter=` URLs are NOINDEX too. Add a robots source through `Api\RobotsProviderInterface`.
