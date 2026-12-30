<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Purchase\Exception;

use Exception;
use GlobyApp\ZettleApi\Exception\IzettleApiException;

final class PaymentTypeNotConfiguredException extends Exception implements IzettleApiException
{
}
