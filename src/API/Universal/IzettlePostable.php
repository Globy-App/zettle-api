<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\API\Universal;

interface IzettlePostable
{
    public function getPostBodyData(): string;
}
