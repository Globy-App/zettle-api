<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client\Finance;

use GlobyApp\ZettleApi\Client\Finance\AccountTransactionBuilder;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class AccountTransactionBuilderTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function buildFromJson(): void
    {
        $json = file_get_contents(__DIR__ . '/json-files/account-transaction.json');
        $data = json_decode($json, true)['data'];

        $accountTransactionBuilder = new AccountTransactionBuilder();
        $accountTransactions = $accountTransactionBuilder->buildFromJson($json);

        foreach ($accountTransactions as $index => $accountTransaction) {
            $this->assertSame($data[$index]['originatingTransactionUuid'], (string) $accountTransaction->getOriginatingTransactionUuid());
            $this->assertSame($data[$index]['originatorTransactionType'], $accountTransaction->getOriginatorTransactionType()->value);
            $this->assertSame($data[$index]['timestamp'], $accountTransaction->getTimestamp()->format('Y-m-d H:i:s'));
            $this->assertSame($data[$index]['amount'], $accountTransaction->getAmount());
        }
    }
}
