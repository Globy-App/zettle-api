<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Api\Product;

use GlobyApp\ZettleApi\API\ImageCollection;
use GlobyApp\ZettleApi\API\Product\Category;
use GlobyApp\ZettleApi\API\Product\CategoryCollection;
use GlobyApp\ZettleApi\API\Product\Product;
use GlobyApp\ZettleApi\API\Product\Variant;
use GlobyApp\ZettleApi\API\Product\VariantCollection;
use GlobyApp\ZettleApi\Client\Exception\CantCreateProductException;
use Money\Money;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

#[\PHPUnit\Framework\Attributes\Small]
final class ProductTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getDiscountData')]
    public function new(
        string $name,
        string $description,
        CategoryCollection $categories,
        ImageCollection $imageCollection,
        VariantCollection $variants,
        string $externalReference
    ): void {
        $product =  Product::new(
            $name,
            $description,
            $categories,
            $imageCollection,
            $variants,
            $externalReference
        );

        $createData = json_decode($product->getPostBodyData(), true);
        $this->assertTrue(Uuid::isValid($createData['uuid']));
        $this->assertSame($name, $createData['name']);
        $this->assertSame($description, $createData['description']);
        $this->assertSame($imageCollection->getCreateDataArray(), $createData['imageLookupKeys']);
        $this->assertSame($externalReference, $createData['externalReference']);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function cantCreateProductWithoutVariant(): void
    {
        $product =  Product::new(
            'name3',
            'description3',
            new CategoryCollection(),
            new ImageCollection(),
            new VariantCollection(),
            'externalReference3'
        );

        $this->expectException(CantCreateProductException::class);
        $product->getPostBodyData();
    }

    public static function getDiscountData(): array
    {
        return [
            [
                'name1',
                'description1',
                new CategoryCollection(),
                new ImageCollection(),
                new VariantCollection([
                    Variant::new(
                        null,
                        null,
                        null,
                        null,
                        1,
                        null,
                        Money::EUR(500),
                        null,
                        12
                    ),
                ]),
                'externalReference1',
            ],
            [
                'name2',
                'description2',
                new CategoryCollection([Category::new('')]),
                new ImageCollection(),
                new VariantCollection([
                    Variant::new(
                        null,
                        null,
                        null,
                        null,
                        1,
                        null,
                        Money::EUR(500),
                        Money::EUR(100),
                        12
                    ),
                ]),
                'externalReference2',
            ],
        ];
    }
}
