<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Api\Purchase;

use GlobyApp\ZettleApi\API\Purchase\Coordinates;
use GlobyApp\ZettleApi\API\Purchase\Exception\InvalidLatitudeException;
use GlobyApp\ZettleApi\API\Purchase\Exception\InvalidLongitudeException;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class CoordinatesTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getCoordinates')]
    public function coordinate(float $latitude, float $longitude, float $accuracyMeters): void
    {
        $coordinate = new Coordinates($latitude, $longitude, $accuracyMeters);

        $this->assertSame($latitude, $coordinate->getLatitude());
        $this->assertSame($longitude, $coordinate->getLongitude());
        $this->assertSame($accuracyMeters, $coordinate->getAccuracyMeters());
    }

    public static function getCoordinates(): array
    {
        return [
            'Almere Poort, The Netherlands' => [52.3504547, 5.1511458, 10],
            'Amsterdam, The Netherlands' => [52.3702157, 4.8951679, 0],
            'Den Haag, The Netherlands' => [52.0704978, 4.3006999, -10.1],
        ];
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getInvalidLatitude')]
    public function invalidLatitude(float $latitude): void
    {
        $this->expectException(InvalidLatitudeException::class);

        new Coordinates($latitude, 5.1511458, 10.0);
    }

    public static function getInvalidLatitude(): array
    {
        return [
            [-90.0000001],
            [90.0000001],
        ];
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getInvalidLongitude')]
    public function invalidLongitude(float $longitude): void
    {
        $this->expectException(InvalidLongitudeException::class);

        new Coordinates(52.3504547, $longitude, 10.0);
    }

    public static function getInvalidLongitude(): array
    {
        return [
            [-180.0000001],
            [180.0000001],
        ];
    }
}
