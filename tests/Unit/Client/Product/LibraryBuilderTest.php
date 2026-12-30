<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client\Product;

use GlobyApp\ZettleApi\API\Product\DiscountCollection;
use GlobyApp\ZettleApi\API\Product\ProductCollection;
use GlobyApp\ZettleApi\Client\Product\DiscountBuilderInterface;
use GlobyApp\ZettleApi\Client\Product\LibraryBuilder;
use GlobyApp\ZettleApi\Client\Product\ProductBuilderInterface;
use Mockery;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

#[\PHPUnit\Framework\Attributes\Small]
final class LibraryBuilderTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function createFromResponse(): void
    {
        $json = file_get_contents(__DIR__ . '/json-files/library.json');
        $data = json_decode($json, true);

        $productBuilderMock =  Mockery::mock(ProductBuilderInterface::class);
        $productBuilderMock->shouldReceive('buildFromArray')->with($data['products'])
            ->once()->andReturn(new ProductCollection());
        $productBuilderMock->shouldReceive('buildFromArray')->with($data['deletedProducts'])
            ->once()->andReturn(new ProductCollection());

        $discountBuilderMock =  Mockery::mock(DiscountBuilderInterface::class);
        $discountBuilderMock->shouldReceive('buildFromArray')->with($data['discounts'])
            ->once()->andReturn(new DiscountCollection());
        $discountBuilderMock->shouldReceive('buildFromArray')->with($data['deletedDiscounts'])
            ->once()->andReturn(new DiscountCollection());

        $builder =  new LibraryBuilder($productBuilderMock, $discountBuilderMock);

        $library = $builder->buildFromJson($json);

        $this->assertInstanceOf(UuidInterface::class, $library->getFromEventLogUuid());
        $this->assertInstanceOf(UuidInterface::class, $library->getUntilEventLogUuid());

        $this->assertInstanceOf(ProductCollection::class, $library->getProducts());
        $this->assertInstanceOf(DiscountCollection::class, $library->getDiscounts());
        $this->assertInstanceOf(ProductCollection::class, $library->getDeletedProducts());
        $this->assertInstanceOf(DiscountCollection::class, $library->getDeletedDiscounts());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function createFromResponseWithNullfromEventLogUuid(): void
    {
        $json = file_get_contents(__DIR__ . '/json-files/library-null-fromEventLogUuid.json');
        $data = json_decode($json, true);

        $productBuilderMock =  Mockery::mock(ProductBuilderInterface::class);
        $productBuilderMock->shouldReceive('buildFromArray')->with($data['products'])
            ->once()->andReturn(new ProductCollection());
        $productBuilderMock->shouldReceive('buildFromArray')->with($data['deletedProducts'])
            ->once()->andReturn(new ProductCollection());

        $discountBuilderMock =  Mockery::mock(DiscountBuilderInterface::class);
        $discountBuilderMock->shouldReceive('buildFromArray')->with($data['discounts'])
            ->once()->andReturn(new DiscountCollection());
        $discountBuilderMock->shouldReceive('buildFromArray')->with($data['deletedDiscounts'])
            ->once()->andReturn(new DiscountCollection());

        $builder =  new LibraryBuilder($productBuilderMock, $discountBuilderMock);

        $library = $builder->buildFromJson($json);

        $this->assertNull($library->getFromEventLogUuid());
        $this->assertInstanceOf(UuidInterface::class, $library->getUntilEventLogUuid());

        $this->assertInstanceOf(ProductCollection::class, $library->getProducts());
        $this->assertInstanceOf(DiscountCollection::class, $library->getDiscounts());
        $this->assertInstanceOf(ProductCollection::class, $library->getDeletedProducts());
        $this->assertInstanceOf(DiscountCollection::class, $library->getDeletedDiscounts());
    }
}
