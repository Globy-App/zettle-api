<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Purchase;

use GlobyApp\ZettleApi\API\Purchase\AbstractPayment;
use Money\Currency;

interface PaymentBuilderInterface
{
    /**
     * @return AbstractPayment[]
     */
    public function buildFromArray(array $payments, Currency $currency): array;

    public function build(array $payment, Currency $currency): AbstractPayment;
}
