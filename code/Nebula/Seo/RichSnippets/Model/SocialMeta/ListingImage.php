<?php

/**
 * Copyright © Siteation. All rights reserved.
 */

declare(strict_types=1);

namespace Nebula\Seo\RichSnippets\Model\SocialMeta;

use Magento\Catalog\Block\Product\ListProduct;
use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Framework\View\LayoutInterface;

/**
 * The image of the first product a category page lists, for the og:image of a category without its own.
 *
 * The head renders before the body, so the list block has not loaded its collection yet. A copy of it
 * gets the toolbar's sort order, page and page size (what ListProduct::_beforeToHtml applies later), so
 * the first product is the one the grid shows first. The copy is loaded, the block's own collection is not.
 */
class ListingImage
{
    private const LIST_BLOCK = 'category.products.list';

    /** Values the image attribute holds for a product without a picture. */
    private const NO_IMAGE = ['', 'no_selection'];

    public function __construct(
        private readonly LayoutInterface $layout,
        private readonly ImageHelper $imageHelper
    ) {
    }

    /**
     * @return string empty when the page lists no product with a picture
     */
    public function url(): string
    {
        try {
            $product = self::firstWithImage($this->products());
        } catch (\Throwable) {
            return '';
        }

        return $product === null ? '' : (string) $this->imageHelper->init($product, 'product_base_image')->getUrl();
    }

    /**
     * @param iterable<mixed> $products in listing order
     */
    public static function firstWithImage(iterable $products): ?Product
    {
        foreach ($products as $product) {
            if ($product instanceof Product && !in_array(trim((string) $product->getData('image')), self::NO_IMAGE, true)) {
                return $product;
            }
        }

        return null;
    }

    /**
     * @return iterable<mixed>
     */
    private function products(): iterable
    {
        $block = $this->layout->getBlock(self::LIST_BLOCK);
        if (!$block instanceof ListProduct) {
            return [];
        }
        $collection = $block->getLoadedProductCollection();
        if (!$collection instanceof Collection) {
            return [];
        }
        if ($collection->isLoaded()) {
            return $collection;
        }

        $copy = clone $collection;
        $toolbar = $block->getToolbarBlock();
        if ($block->getAvailableOrders()) {
            $toolbar->setAvailableOrders($block->getAvailableOrders());
        }
        if ($block->getSortBy()) {
            $toolbar->setDefaultOrder($block->getSortBy());
        }
        if ($block->getDefaultDirection()) {
            $toolbar->setDefaultDirection($block->getDefaultDirection());
        }
        if ($block->getModes()) {
            $toolbar->setModes($block->getModes());
        }
        $toolbar->setCollection($copy);

        return $copy;
    }
}
