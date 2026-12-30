<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Finance;

use GlobyApp\ZettleApi\API\Finance\PayoutInfo;

interface PayoutInfoBuilderInterface
{
    public function buildFromJson(string $json): PayoutInfo;
}
