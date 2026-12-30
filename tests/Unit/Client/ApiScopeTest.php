<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client;

use GlobyApp\ZettleApi\Client\ApiScope;
use GlobyApp\ZettleApi\Client\ApiScope\Rights;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class ApiScopeTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getRights')]
    public function setFinancesScope(Rights $rights): void
    {
        $apiScope = new ApiScope();
        $apiScope->setFinancesScope($rights);

        $this->assertStringContainsString($rights->value, $apiScope->getUrlParameters());
        $this->assertStringContainsString('FINANCE', $apiScope->getUrlParameters());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getRights')]
    public function setPurchaseScope(Rights $rights): void
    {
        $apiScope = new ApiScope();
        $apiScope->setPurchaseScope($rights);

        $this->assertStringContainsString($rights->value, $apiScope->getUrlParameters());
        $this->assertStringContainsString('PURCHASE', $apiScope->getUrlParameters());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getRights')]
    public function setProductScope(Rights $rights): void
    {
        $apiScope = new ApiScope();
        $apiScope->setProductScope($rights);

        $this->assertStringContainsString($rights->value, $apiScope->getUrlParameters());
        $this->assertStringContainsString('PRODUCT', $apiScope->getUrlParameters());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getRights')]
    public function setInventoryScope(Rights $rights): void
    {
        $apiScope = new ApiScope();
        $apiScope->setInventoryScope($rights);

        $this->assertStringContainsString($rights->value, $apiScope->getUrlParameters());
        $this->assertStringContainsString('INVENTORY', $apiScope->getUrlParameters());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('getRights')]
    public function setImageScope(Rights $rights): void
    {
        $apiScope = new ApiScope();
        $apiScope->setImageScope($rights);

        $this->assertStringContainsString($rights->value, $apiScope->getUrlParameters());
        $this->assertStringContainsString('IMAGE', $apiScope->getUrlParameters());
    }

    public static function getRights(): array
    {
        $rights = [];
        foreach (Rights::cases() as $right) {
            $rights[$right->value] = [$right];
        }

        return $rights;
    }
}
