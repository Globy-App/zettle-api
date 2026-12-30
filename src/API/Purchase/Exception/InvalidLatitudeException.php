<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\API\Purchase\Exception;

use Exception;
use GlobyApp\ZettleApi\Exception\IzettleApiException;

final class InvalidLatitudeException extends Exception implements IzettleApiException
{
}
