<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Integration;

use GlobyApp\ZettleApi\Client\Exception\InvalidGrant\InvalidUsernameOrPasswordException;
use GlobyApp\ZettleApi\GuzzleIzettleClient;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Medium]
final class GuzzleIzettleClientTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function getAccessTokenFromUserLogin_WrongCredentials(): void
    {
        $this->expectException(InvalidUsernameOrPasswordException::class);

        $mock = new MockHandler([
            new ClientException(
                "wrong credentials",
                new Request('POST', 'example.com'),
                new Response(
                    400,
                    [],
                    file_get_contents(__DIR__ . '/json-files/getAccessTokenFromUserLogin_WrongCredentials.json')
                )
            ),
        ]);
        $handler = HandlerStack::create($mock);

        $izettleClient = new GuzzleIzettleClient(new GuzzleClient(['handler' => $handler]), '', '');
        $izettleClient->getAccessTokenFromUserLogin('', '');
    }
}
