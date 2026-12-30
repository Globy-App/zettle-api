<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client;

use DateTimeImmutable;
use GlobyApp\ZettleApi\Client\AccessToken;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class AccessTokenTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function isExpired(): void
    {
        $accessToken = new AccessToken('', new DateTimeImmutable(), '');

        $this->assertTrue($accessToken->isExpired());
    }
}
