<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client;

use DateTime;
use GlobyApp\ZettleApi\API\Finance\Enum\AccountTypeGroup;
use GlobyApp\ZettleApi\API\Finance\Enum\Periodicity;
use GlobyApp\ZettleApi\API\Finance\PayoutInfo;
use GlobyApp\ZettleApi\Client\Finance\AccountTransactionBuilderInterface;
use GlobyApp\ZettleApi\Client\Finance\PayoutInfoBuilderInterface;
use GlobyApp\ZettleApi\Client\FinanceClient;
use Mockery;
use Mockery\MockInterface;
use Money\Money;
use Ramsey\Uuid\Uuid;

#[\PHPUnit\Framework\Attributes\Small]
final class FinanceClientTest extends AbstractClientTestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function getAccountTransactions(): void
    {
        $accountTypeGroup =  AccountTypeGroup::LIQUID;
        $organizationUuid = Uuid::uuid1();
        $start = new DateTime('now');
        $end = new DateTime("+10 seconds");

        $url = sprintf(FinanceClient::GET_ACCOUNT_TRANSACTIONS, (string) $organizationUuid, $accountTypeGroup->value);
        $queryParams = [
            'start' => $start->format('Y-m-d'),
            'end' => $end->format('Y-m-d'),
            'limit' => null,
            'offset' => null,
        ];
        $data = ['getAccountTransactionsTest'];

        $izettleClientMock = $this->getIzettleGetMock($url, $data, $queryParams);

        [$accountTransactionBuilderMock, $payoutInfoBuilderMock] = $this->getDependencyMocks();
        $accountTransactionBuilderMock->shouldReceive('buildFromJson')->with(json_encode($data))->once()->andReturn([]);

        $financeClient = new FinanceClient($izettleClientMock, $organizationUuid, $accountTransactionBuilderMock, $payoutInfoBuilderMock);
        $financeClient->getAccountTransactions($accountTypeGroup, $start, $end);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getBalanceInfo(): void
    {
        $accountTypeGroup =  AccountTypeGroup::LIQUID;
        $organizationUuid = Uuid::uuid1();

        $expectedBalance = Money::EUR(100);

        $url = sprintf(FinanceClient::GET_ACCOUNT_BALANCE, (string) $organizationUuid, $accountTypeGroup->value);
        $queryParams = ['at' => null];
        $data = [
            'data' => [
                'currencyId' => $expectedBalance->getCurrency()->getCode(),
                'totalBalance' => (int) $expectedBalance->getAmount(),
            ],
        ];

        $izettleClientMock = $this->getIzettleGetMock($url, $data, $queryParams);

        [$accountTransactionBuilderMock, $payoutInfoBuilderMock] = $this->getDependencyMocks();

        $financeClient = new FinanceClient($izettleClientMock, $organizationUuid, $accountTransactionBuilderMock, $payoutInfoBuilderMock);
        $balance = $financeClient->getBalanceInfo($accountTypeGroup);

        $this->assertEquals($expectedBalance, $balance);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function getPayoutInfo(): void
    {
        $organizationUuid = Uuid::uuid1();

        $url = sprintf(FinanceClient::GET_PAYOUT_INFO, (string) $organizationUuid);
        $queryParams = ['at' => null];
        $data = ['getPayoutInfoTest'];

        $izettleClientMock = $this->getIzettleGetMock($url, $data, $queryParams);

        [$accountTransactionBuilderMock, $payoutInfoBuilderMock] = $this->getDependencyMocks();
        $payoutInfoBuilderMock->shouldReceive('buildFromJson')->with(json_encode($data))->once()->andReturn($this->getPayoutInfoObject());

        $financeClient = new FinanceClient($izettleClientMock, $organizationUuid, $accountTransactionBuilderMock, $payoutInfoBuilderMock);
        $financeClient->getPayoutInfo();
    }

    /**
     * @return MockInterface[]
     */
    protected function getDependencyMocks(): array
    {
        return [
            Mockery::mock(AccountTransactionBuilderInterface::class),
            Mockery::mock(PayoutInfoBuilderInterface::class),
        ];
    }

    private function getPayoutInfoObject(): PayoutInfo
    {
        return new PayoutInfo(
            Money::EUR(0),
            Money::EUR(1),
            Money::EUR(2),
            Periodicity::DAILY
        );
    }
}
