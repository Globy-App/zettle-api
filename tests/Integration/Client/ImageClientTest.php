<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Integration\Client;

use GlobyApp\ZettleApi\API\Image;
use GlobyApp\ZettleApi\Client\Image\ImageUrlUpload;
use GlobyApp\ZettleApi\IzettleClientFactory;

#[\PHPUnit\Framework\Attributes\Medium]
final class ImageClientTest extends AbstractClientTestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function getPurchaseHistory(): void
    {
        $json = file_get_contents(__DIR__ . '/files/ImageClient/postImage.json');
        $data = json_decode($json, true);
        $iZettleClient = $this->getGuzzleIzettleClient(200, $json);
        $imageClient = IzettleClientFactory::getImageClient($iZettleClient);

        $image = $imageClient->postImage(new ImageUrlUpload(''));

        $this->assertInstanceOf(Image::class, $image);
    }
}
