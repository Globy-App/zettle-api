<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\API\Purchase\Exception;

use Exception;
use GlobyApp\ZettleApi\Exception\IzettleApiException;

final class InvalidLongitudeException extends Exception implements IzettleApiException
{
}
