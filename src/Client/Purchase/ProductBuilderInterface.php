<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Purchase;

use GlobyApp\ZettleApi\API\Purchase\Product;
use Money\Currency;

interface ProductBuilderInterface
{
    /**
     * @return Product[]
     */
    public function buildFromArray(array $products, Currency $currency): array;
}
