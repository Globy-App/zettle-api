<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client\Purchase;

use GlobyApp\ZettleApi\Client\Purchase\VatBuilder;
use Money\Currency;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class VatBuilderTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function parseArray(): void
    {
        $data = [
            6 => 1000,
            21 => 500,
        ];
        $builder = new VatBuilder();
        $vatAmount = $builder->buildFromArray($data, new Currency('EUR'));

        foreach ($vatAmount as $vat => $amount) {
            $this->assertTrue(array_key_exists($vat, $data));
            $this->assertSame($data[$vat], (int) $amount->getAmount());
        }
    }
}
