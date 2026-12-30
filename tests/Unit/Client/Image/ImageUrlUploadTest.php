<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client\Image;

use GlobyApp\ZettleApi\Client\Image\ImageUrlUpload;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class ImageUrlUploadTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function productImageUpload_withURL(): void
    {
        $imageUrl = 'https://example.com/image.png';

        $productImageUpload = new ImageUrlUpload($imageUrl);

        $this->assertInstanceOf(ImageUrlUpload::class, $productImageUpload);
        $this->assertSame(['imageUrl' => $imageUrl], json_decode($productImageUpload->getPostBodyData(), true));
    }
}
