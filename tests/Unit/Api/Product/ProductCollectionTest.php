<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Api\Product;

use GlobyApp\ZettleApi\API\ImageCollection;
use GlobyApp\ZettleApi\API\Product\CategoryCollection;
use GlobyApp\ZettleApi\API\Product\Product;
use GlobyApp\ZettleApi\API\Product\ProductCollection;
use GlobyApp\ZettleApi\API\Product\VariantCollection;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class ProductCollectionTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function productCollection(): void
    {
        $product1 = $this->getProductWithUuid();
        $product2 = $this->getProductWithUuid();
        $product3 = $this->getProductWithUuid();

        $productCollection = new ProductCollection([$product1, $product2, $product3]);
        $productCollection->add($product3);// add product 3 again it should only end up once in the collection

        //-- Check if collection contains all 3 products
        $collection = $productCollection->getAll();
        $this->assertEquals(3, count($collection));
        $this->assertEquals($product1, $collection[(string) $product1->getUuid()]);
        $this->assertEquals($product2, $collection[(string) $product2->getUuid()]);
        $this->assertEquals($product3, $collection[(string) $product3->getUuid()]);

        $productCollection->remove($product2);

        //-- Check if collection does not contains product 2 but does contain the others
        $collection = $productCollection->getAll();
        $this->assertEquals(2, count($collection));
        $this->assertEquals($product1, $collection[(string) $product1->getUuid()]);
        $this->assertEquals($product3, $productCollection->get($product3->getUuid()));
        $this->assertFalse(array_key_exists((string) $product2->getUuid(), $collection));
    }

    private function getProductWithUuid(): Product
    {
        return Product::new(
            'name',
            'description',
            new CategoryCollection(),
            new ImageCollection(),
            new VariantCollection()
        );
    }
}
