<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Product;

use GlobyApp\ZettleApi\API\Product\ProductCollection;

interface ProductBuilderInterface
{
    public function buildFromJson(string $json): array;

    public function buildFromArray(array $products): ProductCollection;
}
