<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi;

use GlobyApp\ZettleApi\Client\Finance\AccountTransactionBuilder;
use GlobyApp\ZettleApi\Client\Finance\PayoutInfoBuilder;
use GlobyApp\ZettleApi\Client\FinanceClient;
use GlobyApp\ZettleApi\Client\ImageClient;
use GlobyApp\ZettleApi\Client\Product\CategoryBuilder;
use GlobyApp\ZettleApi\Client\Product\DiscountBuilder;
use GlobyApp\ZettleApi\Client\Product\LibraryBuilder;
use GlobyApp\ZettleApi\Client\Product\ProductBuilder as ProductProductBuilder;
use GlobyApp\ZettleApi\Client\Product\VariantBuilder;
use GlobyApp\ZettleApi\Client\ProductClient;
use GlobyApp\ZettleApi\Client\Purchase\CoordinatesBuilder;
use GlobyApp\ZettleApi\Client\Purchase\PaymentBuilder;
use GlobyApp\ZettleApi\Client\Purchase\ProductBuilder as PurchaseProductBuilder;
use GlobyApp\ZettleApi\Client\Purchase\PurchaseBuilder;
use GlobyApp\ZettleApi\Client\Purchase\PurchaseHistoryBuilder;
use GlobyApp\ZettleApi\Client\Purchase\VatBuilder;
use GlobyApp\ZettleApi\Client\PurchaseClient;
use GlobyApp\ZettleApi\Client\Universal\ImageBuilder;
use Ramsey\Uuid\UuidInterface;

final class IzettleClientFactory
{
    public static function getProductClient(IzettleClientInterface $client, ?UuidInterface $organizationUuid = null): ProductClient
    {
        $categoryBuilder = new CategoryBuilder();
        $imageBuilder = new ImageBuilder();
        $variantBuilder = new VariantBuilder();
        $discountBuilder = new DiscountBuilder($imageBuilder);
        $productBuilder = new ProductProductBuilder($categoryBuilder, $imageBuilder, $variantBuilder);
        $libraryBuilder = new LibraryBuilder($productBuilder, $discountBuilder);

        return new ProductClient(
            $client,
            $organizationUuid,
            $categoryBuilder,
            $discountBuilder,
            $libraryBuilder,
            $productBuilder
        );
    }

    public static function getPurchaseClient(IzettleClientInterface $client): PurchaseClient
    {
        $coordinatesBuilder = new CoordinatesBuilder();
        $purchaseProductBuilder = new PurchaseProductBuilder();
        $paymentBuilder = new PaymentBuilder();
        $vatBuilder = new VatBuilder();
        $purchaseBuilder = new PurchaseBuilder($coordinatesBuilder, $purchaseProductBuilder, $paymentBuilder, $vatBuilder);
        $purchaseHistoryBuilder = new PurchaseHistoryBuilder($purchaseBuilder);

        return new PurchaseClient(
            $client,
            $purchaseHistoryBuilder,
            $purchaseBuilder
        );
    }

    public static function getFinanceClient(IzettleClientInterface $client, ?UuidInterface $organizationUuid = null): FinanceClient
    {
        return new FinanceClient(
            $client,
            $organizationUuid,
            new AccountTransactionBuilder(),
            new PayoutInfoBuilder()
        );
    }

    public static function getImageClient(IzettleClientInterface $client, ?UuidInterface $organizationUuid = null): ImageClient
    {
        return new ImageClient($client, $organizationUuid, new ImageBuilder());
    }
}
