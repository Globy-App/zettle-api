<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Product;

use GlobyApp\ZettleApi\API\Product\VariantCollection;

interface VariantBuilderInterface
{
    public function buildFromArray(array $data): VariantCollection;
}
