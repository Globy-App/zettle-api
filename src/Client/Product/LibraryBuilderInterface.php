<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Product;

use GlobyApp\ZettleApi\API\Product\Library;

interface LibraryBuilderInterface
{
    public function buildFromJson(string $json): Library;
}
