<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\API\Finance\Enum;

enum Periodicity: string
{
    case DAILY = 'DAILY';
    case WEEKLY = 'WEEKLY';
    case MONTHLY = 'MONTHLY';
}
