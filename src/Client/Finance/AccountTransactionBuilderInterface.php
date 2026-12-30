<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Finance;

use GlobyApp\ZettleApi\API\Finance\AccountTransaction;

interface AccountTransactionBuilderInterface
{
    /**
     * @return AccountTransaction[]
     */
    public function buildFromJson(string $json);
}
