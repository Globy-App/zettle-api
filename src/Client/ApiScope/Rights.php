<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\ApiScope;

enum Rights: string
{
    case READ = 'READ';
    case WRITE = 'WRITE';
}
