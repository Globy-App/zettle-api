<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit;

use Mockery;

trait MockeryAssertionTrait
{
    #[\PHPUnit\Framework\Attributes\Before]
    public function setupMockeryContainer(): void
    {
        Mockery::resetContainer();
    }

    #[\PHPUnit\Framework\Attributes\After]
    public function tearDownMockeryContainer(): void
    {
        if ($container = Mockery::getContainer()) {
            $this->addToAssertionCount($container->mockery_getExpectationCount());
        }
        Mockery::close();
    }

    abstract public function addToAssertionCount(int $count): void;
}
