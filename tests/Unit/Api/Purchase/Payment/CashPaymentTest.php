<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Api\Purchase\Payment;

use GlobyApp\ZettleApi\API\Purchase\Payment\CashPayment;
use Money\Money;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

#[\PHPUnit\Framework\Attributes\Small]
final class CashPaymentTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getAmounts')]
    public function changedAmount($shouldPay, $payed): void
    {
        $shouldReceiveChange = ($payed - $shouldPay);

        $payment = new CashPayment(Uuid::uuid1(), Money::EUR($shouldPay), Money::EUR($payed));

        $this->assertSame($shouldReceiveChange, (int) $payment->getChangeAmount()->getAmount());
    }

    public static function getAmounts(): array
    {
        return [
            'positive 1' => [200, 500],
            'positive 2' => [1000, 250],
            'negative 1' => [-100, 0],
            'negative 2' => [-1000, -1000],
        ];
    }
}
