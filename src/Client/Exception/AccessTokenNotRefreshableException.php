<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Client\Exception;

use Exception;
use GlobyApp\ZettleApi\Exception\IzettleApiException;
use RuntimeException;

final class AccessTokenNotRefreshableException extends RuntimeException implements IzettleApiException
{
}
