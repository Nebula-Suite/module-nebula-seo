<?php
/**
 * Seeds what the e2e specs need on a sample install: a second store view with its own locale, one
 * sitemap per store view, the SEO switch on. Prints one JSON line with the page paths the specs use.
 *
 *   php dev/ci-seed.php <magento root> <base url>
 */
declare(strict_types=1);

use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Cms\Model\ResourceModel\Page\CollectionFactory as PageCollectionFactory;
use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\Config\Storage\WriterInterface;
use Magento\Framework\App\State;
use Magento\Sitemap\Model\SitemapFactory;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreFactory;
use Magento\Store\Model\StoreManagerInterface;

[, $root, $baseUrl] = $argv;
require $root . '/app/bootstrap.php';
$objectManager = Bootstrap::create($root, $_SERVER)->getObjectManager();
$objectManager->get(State::class)->setAreaCode('adminhtml');

/** @var WriterInterface $config */
$config = $objectManager->get(WriterInterface::class);
$stores = $objectManager->get(StoreManagerInterface::class);
$default = $stores->getDefaultStoreView();

$second = $objectManager->get(StoreFactory::class)->create()->load('nl', 'code');
if (!$second->getId()) {
    $second->setCode('nl')->setName('Nederlands')->setWebsiteId($default->getWebsiteId())
        ->setGroupId($default->getStoreGroupId())->setSortOrder(2)->setIsActive(1)->save();
}
$stores->reinitStores();

$config->save('web/url/use_store', '1', 'default', 0);
$config->save('web/unsecure/base_url', $baseUrl . '/', 'default', 0);
$config->save('web/secure/base_url', $baseUrl . '/', 'default', 0);
$config->save('general/locale/code', 'en_US', ScopeInterface::SCOPE_STORES, (int)$default->getId());
$config->save('general/locale/code', 'nl_NL', ScopeInterface::SCOPE_STORES, (int)$second->getId());
$config->save('nebula_sitemap_robots/general/enabled', '1', 'default', 0);

$sitemapIds = [];
foreach ([[(int)$default->getId(), 'sitemap.xml'], [(int)$second->getId(), 'sitemap_nl.xml']] as [$storeId, $file]) {
    $sitemap = $objectManager->get(SitemapFactory::class)->create()->load($file, 'sitemap_filename');
    $sitemap->setSitemapFilename($file)->setSitemapPath('/')->setStoreId($storeId)->save();
    $sitemapIds[] = (int)$sitemap->getId();
}

$product = $objectManager->get(ProductCollectionFactory::class)->create()
    ->addAttributeToSelect('url_key')->addAttributeToFilter('status', 1)->addAttributeToFilter('visibility', ['gt' => 1])
    ->setPageSize(1)->getFirstItem();
$category = $objectManager->get(CategoryCollectionFactory::class)->create()
    ->addAttributeToSelect('url_path')->addAttributeToFilter('level', ['gt' => 1])->addAttributeToFilter('is_active', 1)
    ->setPageSize(1)->getFirstItem();
$cms = $objectManager->get(PageCollectionFactory::class)->create()
    ->addFieldToFilter('is_active', 1)->addFieldToFilter('identifier', ['nin' => ['home', 'no-route', 'enable-cookies', 'privacy-policy-cookie-restriction-mode']])
    ->setPageSize(1)->getFirstItem();

echo json_encode([
    'sitemapIds' => $sitemapIds,
    'product' => $product->getUrlKey() . '.html',
    'category' => $category->getUrlPath() . '.html',
    'cms' => $cms->getIdentifier(),
]), "\n";
