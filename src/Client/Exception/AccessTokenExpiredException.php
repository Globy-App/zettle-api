<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Exception;

use Exception;
use GlobyApp\ZettleApi\Exception\IzettleApiException;

final class AccessTokenExpiredException extends Exception implements IzettleApiException
{
}
