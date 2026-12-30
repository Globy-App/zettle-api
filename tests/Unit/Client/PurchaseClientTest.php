<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client;

use DateTime;
use GlobyApp\ZettleApi\API\Purchase\Purchase;
use GlobyApp\ZettleApi\API\Purchase\PurchaseHistory;
use GlobyApp\ZettleApi\API\Purchase\User;
use GlobyApp\ZettleApi\Client\Purchase\PurchaseBuilderInterface;
use GlobyApp\ZettleApi\Client\Purchase\PurchaseHistoryBuilderInterface;
use GlobyApp\ZettleApi\Client\PurchaseClient;
use GlobyApp\ZettleApi\IzettleClientInterface;
use GlobyApp\ZettleApi\Tests\Unit\MockeryAssertionTrait;
use Mockery;
use Money\Money;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Ramsey\Uuid\Uuid;

#[\PHPUnit\Framework\Attributes\Small]
final class PurchaseClientTest extends AbstractClientTestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function getPurchaseHistory(): void
    {
        $data = ['getPurchaseHistoryTest'];
        $izettleClientMock = $this->getIzettleGetMock(PurchaseClient::GET_PURCHASES, $data);

        [$purchaseHistoryBuilder, $purchaseBuilder] = $this->getDependencyMocks();
        $purchaseHistoryBuilder->shouldReceive('buildFromJson')->with(json_encode($data))->once()->andReturn($this->getPurchaseHistoryObject());

        $purchaseClient = new PurchaseClient($izettleClientMock, $purchaseHistoryBuilder, $purchaseBuilder);
        $purchaseClient->getPurchaseHistory();
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getPurchase(): void
    {
        $purchaseUuid = Uuid::uuid1();
        $data = ['getPurchaseTest'];
        $url = sprintf(PurchaseClient::GET_PURCHASE, (string) $purchaseUuid);
        $izettleClientMock = $this->getIzettleGetMock($url, $data);

        [$purchaseHistoryBuilder, $purchaseBuilder] = $this->getDependencyMocks();
        $purchaseBuilder->shouldReceive('buildFromJson')->with(json_encode($data))->once()->andReturn($this->getPurchaseObject());

        $purchaseClient = new PurchaseClient($izettleClientMock, $purchaseHistoryBuilder, $purchaseBuilder);
        $purchaseClient->getPurchase($purchaseUuid);
    }

    private function getPurchaseHistoryObject(): PurchaseHistory
    {
        return new PurchaseHistory('', '', []);
    }

    private function getPurchaseObject(): Purchase
    {
        return new Purchase(
            '',
            Uuid::uuid1(),
            new DateTime(),
            null,
            '',
            new User(0, ''),
            0,
            0,
            Money::EUR(0),
            Money::EUR(0),
            [],
            [],
            [],
            false,
            null,
            false,
            false
        );
    }

    protected function getDependencyMocks(): array
    {
        return [
            Mockery::mock(PurchaseHistoryBuilderInterface::class),
            Mockery::mock(PurchaseBuilderInterface::class),
        ];
    }
}
