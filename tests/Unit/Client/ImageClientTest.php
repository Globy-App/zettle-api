<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client;

use GlobyApp\ZettleApi\API\Image;
use GlobyApp\ZettleApi\Client\Image\ImageFileUpload;
use GlobyApp\ZettleApi\Client\Image\ImageUrlUpload;
use GlobyApp\ZettleApi\Client\ImageClient;
use GlobyApp\ZettleApi\Client\Universal\ImageBuilderInterface;
use Mockery;
use Mockery\MockInterface;
use Ramsey\Uuid\Uuid;

#[\PHPUnit\Framework\Attributes\Small]
final class ImageClientTest extends AbstractClientTestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function postImage_WithImageUrlUpload(): void
    {
        $organizationUuid = Uuid::uuid1();
        $imageUploadRequest =  new ImageUrlUpload('url');

        $url = sprintf(ImageClient::POST_IMAGE, $organizationUuid->toString());
        $data = json_encode(['postImage']);

        $izettleClientMock = $this->getIzettlePostMock($url, $imageUploadRequest);
        $izettleClientMock->shouldReceive('getJson')->once()->andReturn($data);

        [$imageBuilderMock] = $this->getDependencyMocks();
        $imageBuilderMock->shouldReceive('buildFromJson')->with($data)->once()->andReturn(new Image('image'));

        $financeClient = new ImageClient($izettleClientMock, $organizationUuid, $imageBuilderMock);
        $financeClient->postImage($imageUploadRequest);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function postImage_WithImageFileUpload(): void
    {
        $organizationUuid = Uuid::uuid1();
        $file = __DIR__ . '/Image/files/50x50-good.png';
        $imageUploadRequest =  new ImageFileUpload($file);

        $url = sprintf(ImageClient::POST_IMAGE, $organizationUuid->toString());
        $data = json_encode(['postImage']);

        $izettleClientMock = $this->getIzettlePostMock($url, $imageUploadRequest);
        $izettleClientMock->shouldReceive('getJson')->once()->andReturn($data);

        [$imageBuilderMock] = $this->getDependencyMocks();
        $imageBuilderMock->shouldReceive('buildFromJson')->with($data)->once()->andReturn(new Image('image'));

        $financeClient = new ImageClient($izettleClientMock, $organizationUuid, $imageBuilderMock);
        $financeClient->postImage($imageUploadRequest);
    }

    /**
     * @return MockInterface[]
     */
    protected function getDependencyMocks(): array
    {
        return [
            Mockery::mock(ImageBuilderInterface::class),
        ];
    }
}
