<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Product;

use GlobyApp\ZettleApi\API\Product\Category;
use GlobyApp\ZettleApi\API\Product\CategoryCollection;
use GlobyApp\ZettleApi\Client\Universal\BuilderInterface;

interface CategoryBuilderInterface extends BuilderInterface
{
    /**
     * @return Category[]
     */
    public function buildFromJson(string $json): array;

    public function buildFromArray($categories): CategoryCollection;
}
