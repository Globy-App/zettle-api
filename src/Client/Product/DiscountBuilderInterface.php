<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Product;

use GlobyApp\ZettleApi\API\Product\DiscountCollection;
use GlobyApp\ZettleApi\Client\Universal\BuilderInterface;

interface DiscountBuilderInterface extends BuilderInterface
{
    public function buildFromJson(string $json): array;

    public function buildFromArray(array $discounts): DiscountCollection;
}
