<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Purchase;

use GlobyApp\ZettleApi\API\Purchase\PurchaseHistory;

interface PurchaseHistoryBuilderInterface
{
    public function buildFromJson(string $jsonData): PurchaseHistory;
}
