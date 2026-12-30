<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Purchase;

use GlobyApp\ZettleApi\API\Purchase\Purchase;

interface PurchaseBuilderInterface
{
    public function buildFromArray(array $purchases): array;
    public function buildFromJson(string $jsonData): Purchase;
}
