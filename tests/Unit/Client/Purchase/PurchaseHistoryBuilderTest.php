<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client\Purchase;

use GlobyApp\ZettleApi\API\Purchase\PurchaseHistory;
use GlobyApp\ZettleApi\Client\Purchase\PurchaseBuilderInterface;
use GlobyApp\ZettleApi\Client\Purchase\PurchaseHistoryBuilder;
use Mockery;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class PurchaseHistoryBuilderTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function createFromResponse(): void
    {
        $data = [
            'firstPurchaseHash' => $firstPurchaseHash = 'hash1',
            'lastPurchaseHash' => $lastPurchaseHash = 'hash2',
            'purchases' => ['createFromResponseTest'],
        ];

        $purchaseBuilderMock = Mockery::mock(PurchaseBuilderInterface::class);
        $purchaseBuilderMock->shouldReceive('buildFromArray')->once()->with($data['purchases'])->andReturn([]);

        $builder = new PurchaseHistoryBuilder($purchaseBuilderMock);
        $purchaseHistory = $builder->buildFromJson(json_encode($data));

        $this->assertInstanceOf(PurchaseHistory::class, $purchaseHistory);
        $this->assertSame($firstPurchaseHash, $purchaseHistory->getFirstPurchaseHash());
        $this->assertSame($lastPurchaseHash, $purchaseHistory->getLastPurchaseHash());
    }
}
