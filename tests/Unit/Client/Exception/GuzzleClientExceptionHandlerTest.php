<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client\Exception;

use GlobyApp\ZettleApi\Client\Exception\ClientException;
use GlobyApp\ZettleApi\Client\Exception\GuzzleClientExceptionHandler;
use GlobyApp\ZettleApi\Client\Exception\InvalidClient\InvalidClientIdException;
use GlobyApp\ZettleApi\Client\Exception\InvalidClientException;
use GlobyApp\ZettleApi\Client\Exception\InvalidGrant\InvalidUsernameOrPasswordException;
use GlobyApp\ZettleApi\Client\Exception\InvalidGrant\TooManyFailedAttemptsException;
use GlobyApp\ZettleApi\Client\Exception\InvalidGrantException;
use GlobyApp\ZettleApi\Client\Exception\NotFoundException;
use GlobyApp\ZettleApi\Tests\Unit\MockeryAssertionTrait;
use GuzzleHttp\Exception\ClientException as GuzzleClientException;
use GuzzleHttp\Exception\ResponseException as GuzzleResponseException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

#[\PHPUnit\Framework\Attributes\Small]
final class GuzzleClientExceptionHandlerTest extends TestCase
{
    use MockeryAssertionTrait;

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getClientExceptions')]
    public function handleClientException(GuzzleClientException $exception, string $expectedException): void
    {
        $this->expectException($expectedException);
        GuzzleClientExceptionHandler::handleClientException($exception);
    }

    /**
     * @return GuzzleClientException[]
     */
    public static function getClientExceptions(): array
    {
        $guzzleException = new GuzzleClientException('', new Request('GET', 'https://example.com/'), new Response(503));

        return [
            'undefined' => [$guzzleException, ClientException::class],
            'INCORRECT_PASSWORD_OR_USERNAME' => [self::getClientException(400, 'invalid_grant', 'INCORRECT_PASSWORD_OR_USERNAME'), InvalidUsernameOrPasswordException::class],
            'TOO_MANY_FAILED_ATTEMPTS' => [self::getClientException(400, 'invalid_grant', 'TOO_MANY_FAILED_ATTEMPTS'), TooManyFailedAttemptsException::class],
            'InvalidGrantException' => [self::getClientException(400, 'invalid_grant', '[fallback]'), InvalidGrantException::class],
            'Invalid client_id' => [self::getClientException(400, 'invalid_client', 'Invalid client_id'), InvalidClientIdException::class],
            'Invalid client' => [self::getClientException(400, 'invalid_client', '[fallback]'), InvalidClientException::class],
            'unauthorized_client' => [self::getClientException(400, 'unauthorized_client', '[does not mather]'), InvalidClientException::class],
            'InvalidClientException' => [self::getClientException(400, 'fallback', '[does not mather]'), InvalidClientException::class],

        ];
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getRequestExceptions')]
    public function handleRequestException(GuzzleResponseException $exception, string $expectedException): void
    {
        $this->expectException($expectedException);
        GuzzleClientExceptionHandler::handleRequestException($exception);
    }

    /**
     * @return GuzzleResponseException[]
     */
    public static function getRequestExceptions(): array
    {
        return [
            'undefined' => [self::getRequestException(503, '[fallback]'), ClientException::class],
            'not found' => [self::getRequestException(404, 'not found'), NotFoundException::class],
        ];
    }

    private static function getClientException(int $code, string $error, string $errorDescription): GuzzleClientException
    {
        /** @var RequestInterface|MockInterface $request */
        $request = new Request('GET', 'https://example.com/');
        $response = new Response($code, [], json_encode([
            'error' => $error,
            'error_description' => $errorDescription,
        ]));

        return new GuzzleClientException('', $request, $response);
    }

    private static function getRequestException(int $code, string $developerMessage): GuzzleResponseException
    {
        /** @var RequestInterface|MockInterface $request */
        $request = Mockery::mock(RequestInterface::class);
        $response = self::getResponse($code, ['developerMessage' => $developerMessage]);

        return new GuzzleResponseException('', $request, $response);
    }

    private static function getResponse(int $code, array $returnData): ResponseInterface
    {
        return new Response($code, [], json_encode($returnData));
    }
}
