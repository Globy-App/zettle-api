<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Universal;

use GlobyApp\ZettleApi\API\Image;
use GlobyApp\ZettleApi\API\ImageCollection;

interface ImageBuilderInterface extends BuilderInterface
{
    public function buildFromArray(array $images): ImageCollection;

    public function buildFromJson(string $json): Image;
}
