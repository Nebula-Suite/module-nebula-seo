<?php
/**
 * Copyright © Siteation. All rights reserved.
 */
declare(strict_types=1);

namespace Nebula\Seo\Test\Unit\RichSnippets\Model\SocialMeta;

use Magento\Catalog\Model\Product;
use Nebula\Seo\RichSnippets\Model\SocialMeta\ListingImage;
use PHPUnit\Framework\TestCase;

/**
 * The first listed product that has a picture of its own supplies the category's og:image.
 */
class ListingImageTest extends TestCase
{
    private function product(mixed $image): Product
    {
        $product = $this->getMockBuilder(Product::class)->disableOriginalConstructor()->onlyMethods([])->getMock();
        $product->setData(['image' => $image]);

        return $product;
    }

    public function testTakesTheFirstProductInListingOrder(): void
    {
        $first = $this->product('/a/b.jpg');

        self::assertSame($first, ListingImage::firstWithImage([$first, $this->product('/c/d.jpg')]));
    }

    public function testSkipsProductsWithoutAPicture(): void
    {
        $withImage = $this->product('/c/d.jpg');
        $list = [$this->product(null), $this->product('no_selection'), $this->product(' '), $withImage];

        self::assertSame($withImage, ListingImage::firstWithImage($list));
    }

    public function testNoProductWithAPictureIsNoImage(): void
    {
        self::assertNull(ListingImage::firstWithImage([$this->product('no_selection')]));
        self::assertNull(ListingImage::firstWithImage([]));
    }
}
